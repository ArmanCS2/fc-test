<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\LegacyJsonService;
use App\Service\LocaleService;
use App\Service\NotificationTextService;
use App\Service\RememberMeCookieService;
use Authorization\Exception\ForbiddenException;
use Cake\Controller\Controller;
use Cake\Event\EventInterface;
use Cake\Utility\Inflector;

class AppController extends Controller
{
    use LegacyApiTrait;

    protected ?array $tasksOfUser = null;

    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Authentication.Authentication', [
            'requireIdentity' => false,
        ]);
        $this->loadComponent('Authorization.Authorization', [
            'authorizationEvent' => false,
        ]);
        $this->loadComponent('Flash');
    }

    private function enforceAclRequest(?EventInterface $event = null): void
    {
        if (!$this->components()->has('Authorization')) {
            return;
        }

        try {
            $this->Authorization->authorize($this->getRequest(), 'access');
        } catch (ForbiddenException $e) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail(__('Access denied'));
            } else {
                $this->Flash->error(__('Access denied'));
                $this->response = $this->response->withStatus(403);
            }
            if ($event !== null) {
                $event->stopPropagation();
            }
        }
    }

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        if (!$this->Authentication->getIdentity()) {
            $rememberUser = (new RememberMeCookieService())->identityFromRequest(
                $this->request,
                $this->fetchTable('Users')
            );
            if ($rememberUser) {
                $this->Authentication->setIdentity($rememberUser);
            }
        }

        $identity = $this->Authentication->getIdentity();
        $userLanguage = null;
        if ($identity) {
            $userLanguage = (string)($identity->get('language') ?? '');
            if ($userLanguage === '') {
                $userLanguage = null;
            }
        }
        LocaleService::apply(LocaleService::resolveLanguage($userLanguage));

        $identity = $this->Authentication->getIdentity();
        if ($identity) {
            $groupId = (int)$identity->get('group_id');
            $this->set('adminRole', $this->fetchTable('Groups')->find()
                ->select(['name'])
                ->where(['id' => $groupId])
                ->enableHydration(false)
                ->first()['name'] ?? null);
        }

        if (!$identity) {
            $this->enforceAclRequest($event);

            return;
        }

        $userId = (int)$identity->get('id');
        $usersTable = $this->fetchTable('Users');
        $userRow = $usersTable->find()
            ->select(['lastlogindate', 'sequencelogin'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if ($userRow) {
            $usersTable->processSponsorLoginSequence(
                $userId,
                (int)($userRow['lastlogindate'] ?? 0),
                (int)($userRow['sequencelogin'] ?? 0)
            );
        }

        $this->tasksOfUser = $this->fetchTable('UserTasks')->getActiveTaskOfUser($userId);

        $this->enforceAclRequest($event);
    }

    protected function rawBody(string $body, string $type = 'application/json'): void
    {
        $this->set('rawBody', $body);
        $this->set('rawBodyType', $type);
    }

    protected function hasGameWebView(): bool
    {
        $controller = (string)$this->request->getParam('controller');
        $action = $this->request->getParam('action');
        if ($controller === '' || !is_string($action) || $action === '') {
            return false;
        }

        $template = Inflector::underscore($action);
        $path = ROOT . DS . 'templates' . DS . $controller . DS . $template . '.php';

        return is_file($path);
    }

    public function beforeRender(EventInterface $event): void
    {
        parent::beforeRender($event);

        $rawBody = $this->viewBuilder()->getVar('rawBody');
        if ($rawBody !== null) {
            $type = (string)($this->viewBuilder()->getVar('rawBodyType') ?? 'application/json');
            $this->response = $this->response->withType($type)->withStringBody($rawBody);
            $event->stopPropagation();

            return;
        }

        $response = $this->viewBuilder()->getVar('response');
        if ($response !== null && !$this->isLegacyApiRequest() && $this->hasGameWebView()) {
            $this->viewBuilder()->setLayout('default');
            if ($this->Authentication->getIdentity() && is_array($response)) {
                if (!isset($response['userInfo'])) {
                    $response['userInfo'] = $this->buildUserInfo();
                }
                if (!array_key_exists('tasks', $response)) {
                    $response['tasks'] = $this->tasksOfUser;
                }
                $this->set('response', $response);
            }

            return;
        }

        $layout = $this->viewBuilder()->getLayout();
        if (in_array($layout, ['admin', 'manager', 'default', 'home'], true)) {
            if ($this->hasGameWebView()) {
                if ($layout === 'default' && $this->Authentication->getIdentity()) {
                    $response = $this->viewBuilder()->getVar('response');
                    if (is_array($response)) {
                        if (!isset($response['userInfo'])) {
                            $response['userInfo'] = $this->buildUserInfo();
                        }
                        if (!array_key_exists('tasks', $response)) {
                            $response['tasks'] = $this->tasksOfUser;
                        }
                        $this->set('response', $response);
                    }
                }

                return;
            }
        }

        $response = $this->viewBuilder()->getVar('response');
        if ($response === null) {
            return;
        }

        $identity = $this->Authentication->getIdentity();
        if ($identity) {
            $response['userInfo'] = $this->buildUserInfo();

            if (!array_key_exists('tasks', $response)) {
                $response['tasks'] = $this->tasksOfUser;
            }
        }

        $this->response = $this->response
            ->withType('application/json')
            ->withStringBody(LegacyJsonService::encode($response));

        $event->stopPropagation();
    }

    protected function buildUserInfo(): array
    {
        $info = [
            'serverTime'   => time(),
            'dbName'       => $this->getDbName(),
            'notification' => null,
            'messages'     => 0,
            'issue'        => 0,
            'todayMatch'   => null,
            'ranking'      => null,
            'User'         => null,
        ];

        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return $info;
        }

        $userId = (int)$identity->get('id');
        $userData = $this->fetchTable('Users')->getUserInfo($userId);
        if (!$userData) {
            return $info;
        }

        $info['User'] = $userData;
        $teamId = (int)($userData['team_id'] ?? 0);

        $messagesTable = $this->fetchTable('Messages');
        $info['messages'] = $messagesTable->unreadCount($userId);
        $info['issue'] = $this->fetchTable('Issues')->unreadCount($userId);

        $notifications = [];
        foreach ($this->fetchTable('UserNotifications')->getRecentRows($userId) as $row) {
            $formatted = NotificationTextService::formatRow($row);
            if ($formatted !== null) {
                $notifications[] = $formatted;
            }
        }
        $info['notification'] = $notifications;

        // Today's match summary for this team
        if ($teamId > 0) {
            $todayMatchTime = time();
            $m = (int)date('n', $todayMatchTime);
            $d = (int)date('j', $todayMatchTime);
            $y = (int)date('Y', $todayMatchTime);
            $startOfDay = mktime(0, 0, 0, $m, $d, $y);
            $endOfDay   = mktime(0, 0, 0, $m, $d + 1, $y);

            $info['todayMatch'] = $this->fetchTable('Matches')->teamMatchSummary($teamId, $startOfDay, $endOfDay);
        }

        // Footer ranking: top 7 by total score + top 7 by weekly score
        $usersTable = $this->fetchTable('Users');
        $info['ranking'] = [
            'total'  => $usersTable->footerRanking(7, 1, 'score'),
            'weekly' => $usersTable->footerRanking(7, 1, 'weeklyscore'),
        ];

        return $info;
    }

    protected function getDbName(): string
    {
        $host = $_SERVER['HTTP_HOST'] ?? '';
        return strpos($host, 'pro-fc') !== false ? 'international' : 'persian';
    }

    protected function jsonSuccess(mixed $data = null, string $message = 'Done'): void
    {
        $this->set('response', [
            'status'  => 'success',
            'message' => $message === 'Done' ? __('Done') : $message,
            'data'    => $data,
        ]);
    }

    /**
     * Cake2 echo json_encode parity — envelope only (no userInfo/tasks).
     * Use for Unity pre-login / version checks (see postman/Requests/).
     */
    protected function jsonEnvelopeDirect(mixed $data = null, string $message = 'Done'): void
    {
        $this->rawBody((string)json_encode([
            'status'  => 'success',
            'data'    => $data,
            'message' => $message === 'Done' ? (string)__('Done') : $message,
        ], JSON_UNESCAPED_UNICODE));
    }

    protected function jsonFailDirect(string $message = ''): void
    {
        $this->rawBody((string)json_encode([
            'status'  => 'fail',
            'message' => $message,
            'data'    => null,
        ], JSON_UNESCAPED_UNICODE));
    }

    protected function jsonFail(string $message = ''): void
    {
        $this->set('response', [
            'status'  => 'fail',
            'message' => $message,
            'data'    => null,
        ]);
    }

    protected function requireSuperadmin(): bool
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity || (int)$identity->get('group_id') !== 1) {
            $this->jsonFail('Access denied');
            return false;
        }

        return true;
    }
}
