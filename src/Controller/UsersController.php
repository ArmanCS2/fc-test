<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\RememberMeCookieService;
use App\Service\RecaptchaService;
use App\Service\AclInitService;
use App\Service\CrossPromotionService;
use App\Service\DynamicLoadingService;
use App\Service\HelpService;
use App\Service\LoadingModelsService;
use App\Service\LocaleService;
use App\Service\RegisterNewUserService;
use App\Service\StaticLoadingService;
use App\Service\StaffCatalogService;
use App\Service\UserProfileService;
use Cake\Event\EventInterface;
use Cake\Mailer\Mailer;

class UsersController extends AppController
{
    use GameWebTrait;
    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);

        $this->Authentication->allowUnauthenticated([
            'login',
            'register',
            'logoutMobile',
            'isAvailable',
            'forgetPassword',
            'dynamicLoadingModels',
            'staticLoadingModels',
            'staticModelVersion',
            'version',
            'getTime',
            'helpVersion',
            'tutorialVersion',
            'crossPromotionTracker',
            'crossPromotion',
            'adsAgency',
            'setNewPassword',
            'getNewPassword',
            'help',
            'emailActivator',
            'debugPromotionPreview',
            'acoSync',
            'resetRanking',
        ]);
    }

    private function requireUserId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        return (int)$identity->get('id');
    }

    private function resourceFail(string $resource, int $amount, string $message): void
    {
        $this->set('response', [
            'status'  => 'not enough resource',
            'message' => $message,
            'data'    => json_encode(['resource' => $resource, 'amount' => $amount]),
        ]);
    }

    private function tryCompleteTask(string $controller, string $action, int $userId): ?array
    {
        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask($controller, $action, null, $userId);
        if (!$task) {
            return null;
        }
        if ($tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            return $tasksTable->getActiveTaskOfUser($userId, 0, 1);
        }
        return null;
    }

    public function login()
    {
        if (!$this->request->is('post')) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('response not set');
            } else {
                return $this->redirect('/');
            }

            return;
        }

        $userData = $this->getUserRequestData();
        $language = $userData['language'] ?? null;
        if ($language !== null && $language !== '') {
            LocaleService::apply((string)$language);
        }
        $failMessage = __('Your username or password was incorrect.');

        if (!empty($userData['unique_id'])) {
            $uniqueId = (string)$userData['unique_id'];
            $user = $this->Users->findForLoginByUniqueId($uniqueId);
            if (!$user) {
                $service = new RegisterNewUserService();
                $service->registerFull(['unique_id' => $uniqueId, 'language' => $language]);
                $user = $this->Users->findForLoginByUniqueId($uniqueId);
            }

            if (!$user) {
                return $this->respondLegacyOrRedirect(false, __('Guest mode login failed'));
            }

            $userId = (int)$user->get('id');
            $this->Users->setLanguage($userId, $language);
            if ($language !== null && $language !== '') {
                $user->set('language', $language);
            }

            $this->Authentication->setIdentity($user);
            $this->addLoginExperience($userId);

            return $this->respondLegacyOrRedirect(true);
        }

        $username = (string)($userData['username'] ?? '');
        $password = (string)($userData['password'] ?? '');
        $user = $username !== '' ? $this->Users->findForLoginByUsername($username) : null;

        if (!$user || !$this->Users->checkPassword($user, $password)) {
            return $this->respondLegacyOrRedirect(false, $failMessage);
        }

        $userId = (int)$user->get('id');
        $this->Users->setLanguage($userId, $language);
        if ($language !== null && $language !== '') {
            $user->set('language', $language);
        }

        $this->Authentication->setIdentity($user);
        $this->addLoginExperience($userId);
        $this->maybeWriteRememberMeCookie($userData, $username, $password, $language);

        return $this->respondLegacyOrRedirect(true);
    }

    private function maybeWriteRememberMeCookie(array $userData, string $username, string $password, ?string $language): void
    {
        if ($this->isLegacyApiRequest() || $username === '' || !array_key_exists('remember_me', $userData)) {
            return;
        }

        RememberMeCookieService::attachWriteCookie($this, [
            'username' => $username,
            'password' => $this->Users->hashPassword($password),
            'language' => $language ?? 'fa',
        ]);
    }

    private function addLoginExperience(int $userId): void
    {
        $this->Users->addExperience($userId, 2);
    }

    public function register()
    {
        if (!$this->request->is('post')) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('response not set');
            } else {
                return $this->redirect('/');
            }

            return;
        }

        if (!$this->isLegacyApiRequest()) {
            $captcha = $this->request->getData('g-recaptcha-response');
            if (!(new RecaptchaService())->validateToken(is_string($captcha) ? $captcha : null)) {
                $this->Flash->error(__('Captcha validation failed'));

                return $this->redirect('/');
            }
        }

        $data = $this->getUserRequestData();
        $language = $data['language'] ?? null;
        if ($language !== null && $language !== '') {
            LocaleService::apply((string)$language);
        }

        $hasUsername = !empty($data['username']);
        $hasPassword = !empty($data['password']);
        $hasUniqueId = !empty($data['unique_id']);

        if ($hasUsername && $hasPassword && $hasUniqueId) {
            $this->registerMerge($data);
        } elseif ($hasUsername && $hasPassword) {
            $validationError = $this->validateRegisterCredentials($data);
            if ($validationError !== null) {
                if ($this->isLegacyApiRequest()) {
                    $this->jsonFail($validationError);
                } else {
                    $this->Flash->error($validationError);
                    return $this->redirect('/');
                }
                return;
            }
            $this->registerNormal($data);
        } elseif ($hasUniqueId) {
            $this->registerGuest($data);
        } else {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail(__('no user pass or unique_id'));
            } else {
                $this->Flash->error(__('no user pass or unique_id'));
                return $this->redirect('/');
            }

            return;
        }

        if (!$this->isLegacyApiRequest()) {
            $response = $this->viewBuilder()->getVar('response');
            if (is_array($response) && ($response['status'] ?? '') === 'success') {
                return $this->redirect($this->webLoginRedirectUrl());
            }
            $this->Flash->error((string)($response['message'] ?? __('Register failed')));

            return $this->redirect('/');
        }
    }

    private function registerMerge(array $data): void
    {
        $guestUser = $this->Users->find()
            ->where(['unique_id' => $data['unique_id']])
            ->first();

        if (!$guestUser) {
            $this->jsonFail(__('no user by this unique_id'));
            return;
        }

        $identity = $this->Authentication->getIdentity();
        $userId = $identity ? (int)$identity->get('id') : (int)$guestUser->get('id');

        $this->Users->updateAll(
            [
                'username' => $data['username'],
                'teamname' => $data['teamname'] ?? null,
                'password' => $this->Users->hashPassword((string)$data['password']),
            ],
            ['id' => $userId]
        );

        $this->jsonSuccess(null, 'Done');
    }

    private function registerNormal(array $data): void
    {
        $service = new RegisterNewUserService();
        $result = $service->registerFull($data);

        if ($result['status'] === 'success') {
            $newUser = $this->Users->find()
                ->where(['username' => $data['username']])
                ->contain(['Groups', 'Teams'])
                ->first();
            if ($newUser) {
                $this->Authentication->setIdentity($newUser);
            }
        }

        $this->setRegisterResponse($result);
    }

    private function registerGuest(array $data): void
    {
        $service = new RegisterNewUserService();
        $result = $service->registerFull($data);

        if ($result['status'] === 'success') {
            $newUser = $this->Users->find()
                ->where(['unique_id' => $data['unique_id']])
                ->contain(['Groups', 'Teams'])
                ->first();
            if ($newUser) {
                $this->Authentication->setIdentity($newUser);
            }
        }

        $this->setRegisterResponse($result);
    }

    /** Cake2 register: message via __() after locale is set. */
    private function setRegisterResponse(array $result): void
    {
        if (isset($result['message']) && is_string($result['message']) && $result['message'] !== '') {
            $result['message'] = (string)__($result['message']);
        }
        $this->set('response', $result);
    }

    public function logoutMobile()
    {
        $this->Authentication->logout();
        RememberMeCookieService::attachDeleteCookie($this);
        $this->jsonSuccess(null, 'Done');
    }

    public function isAvailable()
    {
        $username = $this->request->getQuery('data.User.username')
            ?? $this->request->getQuery('data')['User']['username']
            ?? null;

        if ($username === null || $username === '') {
            $this->jsonFail('username not sent');
            return;
        }

        if ($this->Users->exists(['username' => $username])) {
            // Unity EmailIsAvailableRequest checks HTTP 403, not JSON body (Cake2 parity).
            $this->response = $this->response->withStatus(403);
            $this->rawBody((string)json_encode([
                'status'  => 'fail',
                'message' => (string)__('this email used before'),
            ], JSON_UNESCAPED_UNICODE));

            return;
        }

        $this->rawBody((string)json_encode([
            'status'  => 'success',
            'message' => (string)__('Done'),
        ], JSON_UNESCAPED_UNICODE));
    }

    public function forgetPassword()
    {
        $input = (array)$this->request->getData();
        if (!$input) {
            $rawData = (string)$this->request->getBody();
            $input = (array)json_decode($rawData, true);
        }

        $username = $input['username'] ?? null;
        if ($username === null || $username === '') {
            $this->jsonFail('username not sent');
            return;
        }

        $user = $this->Users->find()
            ->select(['id'])
            ->where([
                'username' => $username,
                'state IN' => [0, 1, 2],
            ])
            ->first();

        if (!$user) {
            $this->jsonFail('no user with this email');
            return;
        }

        $cleanUsername = str_replace([
            '!', ' ', '#', '$', '%', '&', '(', ')', '*', '+', ',', '-', '.', '/',
            ':', ';', '<', '=', '>', '?', '@', '[', ']', '^', '_', '`', '{', '|', '}', '~',
        ], '', (string)$username);
        $code = md5($cleanUsername . $user->get('id') . rand(1, 100));

        $this->Users->updateAll(['resetpass' => $code], ['id' => $user->get('id')]);

        try {
            $domain = $_SERVER['HTTP_HOST'] ?? 'pro-fc.com';
            $mailer = new Mailer('default');
            $mailer->setTo((string)$username)
                ->setSubject('Reset password Pro FC')
                ->setEmailFormat('html')
                ->deliver(
                    '<p>To reset your password, click the link below:</p>'
                    . '<p><a href="https://' . $domain . '/users/getnewpassword/' . $code . '">'
                    . 'Reset Password</a></p>'
                    . '<p>Or use this code: ' . $code . '</p>'
                );

            $this->jsonSuccess(null, 'Email sent to you, please check inbox or spam folder.');
        } catch (\Exception $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function getTime()
    {
        $this->jsonEnvelopeDirect(['time' => time()]);
    }

    /**
     * App store version check (Unity loading — no login).
     * min = minimum client version; latest = newest published build.
     */
    public function version()
    {
        $time = time();
        $this->jsonEnvelopeDirect([
            'googleplay' => [
                'UpdateLink' => 'linkkkkkkk',
                'min'        => '1.0.0.0',
                'latest'     => '1.0.0.0',
                'time'       => $time,
            ],
            'cafebazaar' => [
                'updatelink' => 'http:/noagames.ir/CAFEBAZAAR_ProFC.apk',
                'min'        => '1.0.0.0',
                'latest'     => '1.0.0.3',
                'time'       => $time,
            ],
            'iranapps' => [
                'updatelink' => 'http://iranapps.ir/app/com.NoaGames.ProFc',
                'min'        => '1.0.0.0',
                'latest'     => '1.0.0.0',
                'time'       => $time,
            ],
            'myket' => [
                'updatelink' => 'http://myket.ir/Appdetail.aspx?id=com.NoaGames.ProFc',
                'min'        => '1.0.0.0',
                'latest'     => '1.0.0.0',
                'time'       => $time,
            ],
            'selfpublish' => [
                'updatelink' => 'http://www.noagames.co',
                'min'        => '1.0.0.0',
                'latest'     => '1.0.0.0',
                'time'       => $time,
            ],
            'serverversion' => [
                'min'    => '1.0.0.0',
                'latest' => '1.0.0.0',
                'time'   => $time,
            ],
        ]);
    }

    public function staticModelVersion()
    {
        $this->jsonEnvelopeDirect(1);
    }

    public function setLanguage()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login for set language');
            return;
        }
        $language = (string)($this->request->getData('language') ?? '');
        $this->Users->setLanguage((int)$identity->get('id'), $language);
        $this->jsonSuccess(null);
    }

    public function setDeviceInfo()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('not logged in');
            return;
        }
        $info      = (string)($this->request->getData('info') ?? '');
        $infoArray = json_decode($info, true) ?? [];
        $version   = (string)($infoArray['app_version'] ?? '');
        $this->Users->updateAll(['app_version' => $version], ['id' => (int)$identity->get('id')]);
        $this->jsonSuccess(null);
    }

    public function menuCount()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }
        $userId = (int)$identity->get('id');
        $this->jsonSuccess([
            'messageCount'      => $this->fetchTable('Messages')->unreadCount($userId),
            'notificationCount' => $this->fetchTable('UserNotifications')->unreadCount($userId),
        ]);
    }

    public function staticLoadingModels()
    {
        $this->jsonEnvelopeDirect((new StaticLoadingService())->load());
    }

    public function dynamicLoadingModels()
    {
        $identity = $this->Authentication->getIdentity();
        $userId = $identity ? (int)$identity->get('id') : 0;
        $teamId = 0;

        if ($userId > 0) {
            $userInfo = $this->Users->getUserInfo($userId);
            $teamId   = (int)($userInfo['team_id'] ?? 0);
        }

        $this->jsonSuccess((new DynamicLoadingService())->load($userId, $teamId));
    }

    public function loadingModels()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $userInfo = $this->Users->getUserInfo($userId);
        $teamId   = (int)($userInfo['team_id'] ?? 0);
        $this->jsonSuccess((new LoadingModelsService())->load($userId, $teamId));
    }

    public function map()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $conn = \Cake\Datasource\ConnectionManager::get('game');
        $this->jsonSuccess([
            'userBuilding' => (new DynamicLoadingService())->getUserBuildingForMap($conn, $userId),
            'servertime'   => time(),
        ]);
    }

    public function setUuid()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $uuid = (string)$this->request->getData('uuid');
        $this->Users->updateAll(['uuid' => $uuid], ['id' => $userId]);
        $this->jsonSuccess(null);
    }

    public function userHealer()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $userInfo      = $this->Users->getUserInfo($userId);
        $teamId        = (int)($userInfo['team_id'] ?? 0);
        $userplayerId  = (int)$this->request->getData('userplayerId');
        $healCal       = $this->fetchTable('UserPlayers')->healerCalculator($teamId, $userplayerId);

        $diamondCostHeal = 0;
        if (is_array($healCal) && isset($healCal['diamondCostHeal'])) {
            $diamondCostHeal = (int)$healCal['diamondCostHeal'];
        }

        $conn        = \Cake\Datasource\ConnectionManager::get('game');
        $dynamic     = new DynamicLoadingService();
        $fullBuilding = $dynamic->getUserBuilding($conn, $userId);
        $hospitalRow = $fullBuilding['Hospital'] ?? [];

        $staffRow = $conn->execute('SELECT * FROM user_staffs WHERE user_id = ?', [$userId])->fetch('assoc') ?: [];
        $doctorRow = null;
        if (!empty($staffRow['doctor_id'])) {
            $doctorRow = $conn->execute('SELECT * FROM doctors WHERE id = ?', [(int)$staffRow['doctor_id']])->fetch('assoc');
        }

        $hospital = [
            'Userbuilding' => $fullBuilding['Userbuilding'] ?? [],
            'Hospital'     => !empty($hospitalRow['id']) ? $hospitalRow : null,
        ];
        $doctor = [
            'Userstaff' => $staffRow,
            'Doctor'    => !empty($doctorRow['id'] ?? null) ? $doctorRow : null,
        ];

        $this->jsonSuccess([
            'hospital'        => $hospital,
            'doctor'          => $doctor,
            'diamondCostHeal' => $diamondCostHeal,
        ]);
    }

    public function userProfile(int $userId = 0)
    {
        $userId = (int)$userId;
        if ($userId <= 0) {
            $this->jsonFail('no user with this input');
            return;
        }

        $data = (new UserProfileService())->getProfile($userId);
        if (!$data) {
            if ($this->isLegacyApiRequest()) {
                $this->jsonFail('no user with this input');
                return;
            }
            throw new \Cake\Http\Exception\NotFoundException(__('no user with this input'));
        }

        if ($this->isLegacyApiRequest()) {
            $this->jsonSuccess($data);
            return;
        }

        $this->deliverGamePage($data, '');
    }

    public function finance()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $this->deliverGamePage('');
    }

    public function logout()
    {
        $this->Authentication->logout();
        RememberMeCookieService::attachDeleteCookie($this);
        if ($this->isLegacyApiRequest()) {
            $this->jsonSuccess(null, 'Done');
            return;
        }

        return $this->redirect('/');
    }

    public function setting(?int $id = null)
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }
        $userId = $auth['userId'];

        $result = [];
        if ($id) {
            $row = $this->fetchTable('TeamLogoDbs')->find()
                ->where(['id' => $id])
                ->enableHydration(false)
                ->first();
            if ($row) {
                $result['Teamlogodb'] = [
                    'id'   => $row['id'],
                    'data' => base64_decode((string)$row['data']),
                ];
            }
        } else {
            $teamLogo = $this->fetchTable('TeamLogos')->find()
                ->where(['user_id' => $userId])
                ->enableHydration(false)
                ->first();
            if ($teamLogo) {
                $result['Teamlogo'] = [
                    'data'     => base64_decode((string)$teamLogo['data']),
                    'ismobile' => (bool)$teamLogo['ismobile'],
                ];
            }
        }

        $info = $this->fetchTable('UserInfos')->getInfo($userId);
        $user = $this->Users->getUserInfo($userId);
        $result['userInfo'] = $info ?? null;
        if ($result['userInfo'] !== null) {
            $result['userInfo']['Language'] = $user['language'] ?? null;
        }

        if (!$this->isLegacyApiRequest()) {
            $this->set('tocken', (new \App\Service\CsrfTokenService())->createToken());
            $secretsPath = dirname(__DIR__, 3) . '/footballclub/fc/app/Config/client_secrets.json';
            $redirectUri = '';
            if (is_file($secretsPath)) {
                $secrets = json_decode((string)file_get_contents($secretsPath), true);
                $redirectUri = (string)($secrets['web']['redirect_uris'][0] ?? '');
            }
            $this->set('url', 'https://accounts.google.com/o/oauth2/auth');
            $this->set('redirect', $redirectUri);
        }

        $this->deliverGamePage($result, '');
    }

    public function training()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }
        $userId = $auth['userId'];

        $userInfo = $this->Users->getUserInfo($userId);
        $teamId = $auth['teamId'];

        $building = $this->fetchTable('UserBuildings')->find()
            ->where(['user_id' => $userId])
            ->contain(['TrainingGrounds'])
            ->enableHydration(false)
            ->first();

        $staff = $this->fetchTable('UserStaffs')->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        $trainer = null;
        if ($staff && !empty($staff['trainer_id'])) {
            $trainer = StaffCatalogService::formatRow(
                $this->fetchTable('Trainers')->find()
                    ->where(['id' => (int)$staff['trainer_id']])
                    ->enableHydration(false)
                    ->first(),
                'Trainer'
            );
        }

        $teamInfo = $this->fetchTable('Teams')->getInfoSimple($teamId);
        $players = $this->fetchTable('UserPlayers')->getAllUserplayerInfoFlat($teamId);

        $trainInfo = $this->fetchTable('UserPlayers')->trainTimeCalculator($userId);

        $trainingGround = $building['training_ground'] ?? $building['trainingground'] ?? null;

        $upTable = $this->fetchTable('UserPlayers');
        $teamSkill = [];
        foreach (['pacc', 'dexterity', 'stamina', 'balance', 'wfusage'] as $skill) {
            $teamSkill[$skill] = $upTable->teamAbilityAvg($skill, $teamId);
        }

        $pageData = [
            'teamName'        => $userInfo['teamname'] ?? '',
            'trainTimeData'   => [
                'remainBoughtTrainTime'      => $trainInfo['remain_bought_train_time'],
                'remainTotalTrainTime'         => $trainInfo['remainTotalTrainTime'],
                'remainStaffBuildingTrainTime' => $trainInfo['remain_staff_building_train_time'],
            ],
            'boughtTrainTime' => (int)($userInfo['bought_train_time'] ?? 0),
            'teamSkill'       => $teamSkill,
            'Team'            => $teamInfo,
            'Trainer'         => $trainer,
            'trainingGround'  => $trainingGround,
            'userPlayer'      => $players,
        ];

        $tasks = $this->tryCompleteTask('Users', 'training', $userId);

        if ($this->isLegacyApiRequest()) {
            $response = [
                'status'  => 'success',
                'message' => __('Done'),
                'data'    => $pageData,
            ];
            if ($tasks !== null) {
                $response['tasks'] = $tasks;
            }
            $this->set('response', $response);

            return;
        }

        $this->viewBuilder()->setLayout('default');
        $response = [
            'status'  => 'success',
            'message' => __('Done'),
            'data'    => $pageData,
        ];
        if ($tasks !== null) {
            $response['tasks'] = $tasks;
        }
        $this->set('response', $response);
    }

    public function buyExtraTrainingTime()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $extraTime = (int)$this->request->getData('extraTime');
        if ($extraTime <= 0 || $extraTime % 4 !== 0) {
            $this->jsonFail(__('invalid duration'));
            return;
        }

        $extraTimeCost = (int)($extraTime / 8);
        $userInfo = $this->Users->getUserInfo($userId);
        $userDiamond = (int)($userInfo['diamond'] ?? 0);

        if ($userDiamond - $extraTimeCost >= 0) {
            $this->Users->updateUserInfo([
                'user_id'           => $userId,
                'diamond'           => -$extraTimeCost,
                'bought_train_time' => $extraTime,
                'service'           => 'buy_extra_train_time',
                'description'       => $extraTime . ' mins extrat time bought',
            ]);
            $this->jsonSuccess($extraTime);
            return;
        }

        $this->resourceFail('diamond', $extraTimeCost - $userDiamond, 'not enough diamond');
    }

    public function convertCredit()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $diamond = (int)$this->request->getData('diamond');
        if ($diamond <= 0) {
            $this->resourceFail('diamond', 0, 'not enough diamond');
            return;
        }

        $userInfo = $this->Users->getUserInfo($userId);
        $userDiamond = (int)($userInfo['diamond'] ?? 0);
        if ($userDiamond >= $diamond) {
            $addCoin = $diamond * 6000;
            $this->Users->updateUserInfo([
                'user_id'     => $userId,
                'coin'        => $addCoin,
                'diamond'     => -$diamond,
                'service'     => 'convert_diamond',
                'description' => "$diamond diamonds converted to $addCoin coins",
            ]);
            $this->jsonSuccess(null);
            return;
        }

        $this->resourceFail('diamond', $diamond - $userDiamond, 'not enough diamond');
    }

    public function rankingList()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $length = (int)$this->request->getData('length');
        $start  = (int)$this->request->getData('start');
        $type   = preg_replace('/[^a-z_]/', '', (string)$this->request->getData('type'));

        $this->jsonSuccess($this->Users->ranking($userId, $length, $start, $type));
    }

    public function ranking()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $length = !empty($_SERVER['HTTP_PROFCAGENT']) ? 4 : 8;
        $this->jsonSuccess([
            'total'  => $this->Users->ranking($userId, $length, null, 'score'),
            'weekly' => $this->Users->ranking($userId, $length, null, 'weeklyscore'),
        ]);
    }

    public function awardRanking()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $this->jsonSuccess($this->Users->ranking($userId, 100, null, 'awardscore'));
    }

    public function searchUser()
    {
        $userIdentifier = (string)$this->request->getData('userIdentifier');
        $start  = (int)$this->request->getData('start');
        $length = (int)$this->request->getData('length');

        $userInfo = $this->Users->searchUser($start, $length, $userIdentifier);
        if ($userInfo) {
            $userInfo['countFirst'] = $start;
            $this->jsonSuccess($userInfo);
            return;
        }

        $this->jsonFail('no user with this input');
    }

    public function shopMobile()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $storename = (string)$this->request->getData('storename');
        $userInfo = $this->Users->getUserInfo($userId);
        $howmanyBoughtBefore = (int)($userInfo['bought_rnd_point'] ?? 0);
        $coinPrice = 100 + pow($howmanyBoughtBefore, 2) * 50;

        $items = $this->fetchTable('ShopItems')->find()
            ->where(['storename' => $storename])
            ->enableHydration(false)
            ->all()
            ->toList();

        $grouped = [];
        foreach ($items as $item) {
            $grouped[$item['itemtype']][] = $item;
        }

        $this->jsonSuccess([
            'coinPrice' => $coinPrice,
            'shopItem'  => $grouped,
        ]);
    }

    public function rndBuy()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $currency = (string)$this->request->getData('currency');
        $pack     = (string)$this->request->getData('pack');
        $userInfo = $this->Users->getUserInfo($userId);
        $userDiamond = (int)($userInfo['diamond'] ?? 0);

        if ($currency === 'diamond') {
            $need = $pack === 'pack1' ? 10 : 70;
            if (($pack === 'pack1' && $userDiamond >= 10) || ($pack === 'pack2' && $userDiamond >= 70)) {
                $rndPoint = $pack === 'pack1' ? 1 : 10;
                $this->Users->updateUserInfo([
                    'user_id'   => $userId,
                    'rndpoints' => $rndPoint,
                    'diamond'   => -$need,
                    'service'   => 'buy_rnd',
                    'description' => "buy $rndPoint rnd point",
                ]);
                $this->jsonSuccess(null);
                return;
            }
            $this->resourceFail('diamond', $need - $userDiamond, 'not enough diamond');
            return;
        }

        $howmanyBoughtBefore = (int)($userInfo['bought_rnd_point'] ?? 0);
        $coinPrice = 100 + pow($howmanyBoughtBefore, 2) * 50;
        if ((int)$userInfo['coin'] >= $coinPrice) {
            $this->Users->updateUserInfo([
                'user_id'          => $userId,
                'bought_rnd_point' => 1,
                'rndpoints'        => 1,
                'coin'             => -$coinPrice,
                'service'          => 'buy_rnd',
                'description'      => 'buy 1 rnd point',
            ]);
            $this->jsonSuccess(null);
            return;
        }

        $this->resourceFail('coin', $coinPrice - (int)$userInfo['coin'], 'not enough coin');
    }

    public function rndCoinPrice()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $userInfo = $this->Users->getUserInfo($userId);
        $howmanyBoughtBefore = (int)($userInfo['bought_rnd_point'] ?? 0);
        $this->jsonSuccess(['coinPrice' => 100 + pow($howmanyBoughtBefore, 2) * 50]);
    }

    public function setTutorialStep()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $step = $this->request->getData('step');
        $task = $this->request->getData('task');
        $substage = $this->request->getData('substage');

        $sets = ['tutorial_step' => $step];
        if ($task !== null) {
            $sets['tutorial_task'] = $task;
        }
        if ($substage !== null) {
            $sets['tutorial_substage'] = $substage;
        }

        $this->Users->updateAll($sets, ['id' => $userId, 'tutorial_step <=' => (int)$step]);
        $this->jsonSuccess(null);
    }

    public function finishTutorial()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $response = [
            'status'  => 'success',
            'message' => 'Done',
            'data'    => null,
        ];
        $tasks = $this->tryCompleteTask('Users', 'finishTutorial', $userId);
        if ($tasks !== null) {
            $response['tasks'] = $tasks;
        }
        $this->set('response', $response);
    }

    private function cleanInput(string $value): string
    {
        return strip_tags(trim($value));
    }

    private function resourceFailArray(string $resource, int $amount, string $message): void
    {
        $this->set('response', [
            'status'  => 'not enough resource',
            'message' => $message,
            'data'    => ['resource' => $resource, 'amount' => $amount],
        ]);
    }

    public function settingChangeUserPassword()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $currentPassword = $this->cleanInput((string)$this->request->getData('currentPassword'));
        $newPassword     = $this->cleanInput((string)$this->request->getData('newPassword'));

        if ($this->Users->changePassword($userId, $currentPassword, $newPassword)) {
            $this->jsonSuccess(null);
            return;
        }

        $this->jsonFail('current password is wrong');
    }

    public function settingChangeUserEmail()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $currentUsername = $this->cleanInput((string)$this->request->getData('currentusername'));
        $newUsername     = $this->cleanInput((string)$this->request->getData('newUsername'));
        $result          = $this->Users->changeEmail($userId, $currentUsername, $newUsername);

        if ($result['ok'] ?? false) {
            $this->jsonSuccess(null);
            return;
        }

        if (($result['reason'] ?? '') === 'not_enough') {
            $this->resourceFail('diamond', (int)($result['need'] ?? 0), 'not enough diamond');
            return;
        }
        if (($result['reason'] ?? '') === 'duplicate') {
            $this->jsonFail('this email used before');
            return;
        }
        if (($result['reason'] ?? '') === 'wrong_email') {
            $this->jsonFail('current email is wrong');
            return;
        }

        $this->jsonFail('this email used before');
    }

    public function settingChangeTeamname()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $teamName = $this->request->getData('teamName');
        if ($teamName === null || $teamName === '') {
            $this->jsonFail('not valid teamname');
            return;
        }

        $userInfo = $this->Users->getUserInfo($userId);
        $teamId   = (int)($userInfo['team_id'] ?? 0);
        $result   = $this->Users->changeTeamName(
            $userId,
            $teamId,
            $this->cleanInput((string)$teamName)
        );

        if ($result['ok'] ?? false) {
            $response = ['status' => 'success', 'message' => 'Done', 'data' => null];
            $tasks = $this->tryCompleteTask('Users', 'settingChangeTeamname', $userId);
            if ($tasks !== null) {
                $response['tasks'] = $tasks;
            }
            $this->set('response', $response);
            return;
        }

        if (($result['reason'] ?? '') === 'not_enough') {
            $this->resourceFailArray('diamond', (int)($result['need'] ?? 0), 'not enough diamond');
            return;
        }
        if (($result['reason'] ?? '') === 'invalid_name') {
            $this->jsonFail('not valid teamname');
            return;
        }

        $this->jsonFail('change team name failed');
    }

    public function getUserInfo()
    {
        if (!$this->requireSuperadmin()) {
            return;
        }

        $userIdentifier = (string)$this->request->getData('userIdentifier');
        $detail = $this->Users->getAdminUserDetail($userIdentifier);
        if ($detail) {
            $this->set('response', ['status' => 'success', 'data' => $detail]);
            return;
        }

        $this->jsonFail('no user with this input');
    }

    public function setPasswordGoogle()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $newPassword = $this->cleanInput((string)$this->request->getData('newPassword'));
        if ($this->Users->setPasswordIfEmpty($userId, $newPassword)) {
            $this->jsonSuccess(null);
            return;
        }

        $this->jsonFail('password set before');
    }

    public function unlinkGoogle()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $this->Users->unlinkGoogleAccount($userId);
        $this->set('response', [
            'status'  => 'success',
            'message' => 'Done',
            'data'    => 'data',
        ]);
    }

    public function emailActivator(?string $code = null)
    {
        if ($code === null || $code === '') {
            $this->set('response', ['status' => 'fail', 'data' => null]);
            return;
        }

        $user = $this->Users->activateEmail($code);
        if (!$user) {
            $this->set('response', ['status' => 'fail', 'data' => null]);
            return;
        }

        $this->Authentication->setIdentity($user);
        if ($this->isLegacyApiRequest()) {
            $this->set('response', ['status' => 'success', 'data' => null]);
            return;
        }

        return $this->redirect($this->webLoginRedirectUrl());
    }

    public function help()
    {
        $this->jsonEnvelopeDirect((new HelpService())->getHelp());
    }

    public function searchUserIndex()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $userIdentifier = (string)$this->request->getQuery('userIdentifier');
        $userInfo = $this->Users->searchUser(0, 8, $userIdentifier);

        if ($this->isLegacyApiRequest()) {
            if ($userInfo) {
                $this->jsonSuccess($userInfo);
                return;
            }
            $this->jsonFail('no user with this input');
            return;
        }

        $this->deliverGamePage($userInfo ?? ['list' => [], 'count' => 0], '');
    }

    public function editUserData()
    {
        if (!$this->requireSuperadmin()) {
            return;
        }

        $data = [
            'id'           => $this->request->getData('id'),
            'teamname'     => $this->request->getData('teamname'),
            'email'        => $this->request->getData('email'),
            'pwd'          => $this->request->getData('pwd'),
            'state'        => $this->request->getData('state'),
            'issueid'      => $this->request->getData('issueid'),
            'coin'         => $this->request->getData('newcoin'),
            'diamond'      => $this->request->getData('newdiamond'),
            'score'        => $this->request->getData('newscore'),
            'weeklyscore'  => $this->request->getData('newweeklyscore'),
            'rnd'          => $this->request->getData('newrndpoints'),
        ];

        if ($this->Users->editAdminUserData($data)) {
            $this->set('response', ['status' => 'success', 'message' => 'Done']);
            return;
        }

        $this->jsonFail('fail');
    }

    public function helpVersion()
    {
        $this->jsonEnvelopeDirect(1);
    }

    public function tutorialVersion()
    {
        $this->jsonEnvelopeDirect(1);
    }

    public function initAcosDB()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity || (int)$identity->get('group_id') !== 1) {
            $this->autoRender = false;
            $this->response = $this->response
                ->withType('text/plain')
                ->withStringBody('Access denied');
            return;
        }

        (new AclInitService())->applyDefaultRules();
        $this->autoRender = false;
        $this->response = $this->response
            ->withType('text/plain')
            ->withStringBody('all done');
    }

    public function acoSync()
    {
        $this->autoRender = false;
        try {
            (new AclInitService())->applyDefaultRules();
            $body = 'Synced';
        } catch (\Throwable $e) {
            $body = (string)$e;
        }
        $this->response = $this->response->withType('text/plain')->withStringBody($body);
    }

    public function resetRanking()
    {
        $this->autoRender = false;
    }

    public function crossPromotionTracker()
    {
        $this->jsonEnvelopeDirect(null);
    }

    public function crossPromotion()
    {
        $packageName = (string)$this->request->getData('packageName');
        $data        = (new CrossPromotionService())->pickForPackage($packageName);
        $this->jsonSuccess($data);
    }

    public function adsAgency()
    {
        $storename = (string)$this->request->getData('storename');
        $agency = $this->buildAdsAgency($storename);
        $this->autoRender = false;
        $this->response = $this->response
            ->withType('application/json')
            ->withStringBody((string)json_encode($agency));
    }

    public function setNewPassword()
    {
        $link = (string)$this->request->getData('link');
        $newPassword = (string)$this->request->getData('newPassword');
        $repeatNewPass = (string)$this->request->getData('repeatNewPass');

        if ($newPassword === '' || $repeatNewPass === '') {
            $this->jsonFail('passwordHint');
            return;
        }
        if ($newPassword !== $repeatNewPass) {
            $this->jsonFail('passwordRepeatSame.');
            return;
        }
        if (strlen($newPassword) < 4) {
            $this->jsonFail('password length is short');
            return;
        }
        if ($link === '') {
            $this->jsonFail('activation link is incorrect');
            return;
        }

        $user = $this->Users->find()
            ->select(['id'])
            ->where(['resetpass' => $link])
            ->first();

        if (!$user) {
            $this->jsonFail('activation link is incorrect');
            return;
        }

        $this->Users->updateAll(
            ['password' => $this->Users->hashPassword($newPassword), 'resetpass' => null],
            ['id' => (int)$user->get('id')]
        );
        $this->jsonSuccess(null);
    }

    public function getNewPassword(?string $code = null)
    {
        $this->viewBuilder()->setTemplate('getnewpassword');
        if (!$code) {
            $this->set('newPass', ['status' => 'fail']);
            return;
        }

        $exists = $this->Users->exists(['resetpass' => $code]);
        $this->set('newPass', [
            'status' => $exists ? 'success' : 'fail',
            'data'   => $exists ? $code : null,
        ]);
    }

    private function buildAdsAgency(string $storename): array
    {
        $bannerOff = [
            'selectTable' => 0, 'ranking' => 0, 'resign' => 0, 'clan' => 0, 'afterGame' => 0,
        ];
        $bannerOn = [
            'selectTable' => 1, 'ranking' => 1, 'resign' => 1, 'clan' => 1, 'afterGame' => 0,
        ];

        if ($storename === 'cafebazaar' || $storename === 'myket') {
            return ['ads' => [
                ['name' => 'Tapsell', 'priority' => 6, 'enable' => 1, 'banner' => $bannerOn],
                ['name' => 'UnityAds', 'priority' => 4, 'enable' => 0, 'banner' => $bannerOff],
                ['name' => 'Chartboost', 'priority' => 3, 'enable' => 0, 'banner' => $bannerOff],
                ['name' => 'Admob', 'priority' => 7, 'enable' => 1, 'banner' => $bannerOff],
                ['name' => 'CrossPromotion', 'priority' => 2, 'enable' => 1, 'banner' => $bannerOff],
                ['name' => 'Clever_Ads', 'priority' => 8, 'enable' => 1, 'banner' => $bannerOn],
            ]];
        }

        if ($storename === 'googleplay') {
            return ['ads' => [
                ['name' => 'UnityAds', 'priority' => 2, 'enable' => 0, 'banner' => $bannerOff],
                ['name' => 'Admob', 'priority' => 3, 'enable' => 1, 'banner' => $bannerOff],
                ['name' => 'Tapsell', 'priority' => 4, 'enable' => 1, 'banner' => $bannerOff],
                ['name' => 'Clever_Ads', 'priority' => 8, 'enable' => 1, 'banner' => $bannerOn],
            ]];
        }

        return ['ads' => [
            ['name' => 'UnityAds', 'priority' => 3, 'enable' => 0, 'banner' => $bannerOff],
            ['name' => 'Tapsell', 'priority' => 2, 'enable' => 1, 'banner' => $bannerOff],
            ['name' => 'Adivery', 'priority' => 1, 'enable' => 0, 'banner' => $bannerOff],
            ['name' => 'Clever_Ads', 'priority' => 8, 'enable' => 1, 'banner' => $bannerOn],
        ]];
    }

    private function getUserRequestData(): array
    {
        $data = $this->request->getData('data.User');
        if (is_array($data)) {
            return $data;
        }

        $data = $this->request->getData('User');
        if (is_array($data)) {
            return $data;
        }

        return [];
    }

    private function validateRegisterCredentials(array $data): ?string
    {
        $username = trim((string)($data['username'] ?? ''));
        $password = (string)($data['password'] ?? '');
        $teamname = (string)($data['teamname'] ?? '');

        if ($username === '' || $password === '') {
            return (string)__('no validate user');
        }
        if (!filter_var($username, FILTER_VALIDATE_EMAIL)) {
            return (string)__('no validate user');
        }
        if ($this->Users->exists(['username' => $username])) {
            return (string)__('no validate user');
        }
        if ($teamname !== '' && (strlen($teamname) < 3 || strlen($teamname) > 25)) {
            return (string)__('no validate user');
        }

        return null;
    }

    public function debugPromotionPreview()
    {
        $storeId = trim((string)$this->request->getData('storeid'));
        if ($storeId === '') {
            $this->set('response', [
                'status'  => 'fail',
                'data'    => null,
                'message' => 'storeid is required.',
            ]);
            return;
        }

        $conditions = [
            'itemtype' => 'PromotionPack',
            'storeid'  => $storeId,
        ];
        $storeName = trim((string)$this->request->getData('storename'));
        if ($storeName !== '') {
            $conditions['storename'] = $storeName;
        }

        $shopItem = $this->fetchTable('ShopItems')->find()
            ->where($conditions)
            ->enableHydration(false)
            ->first();

        if (!$shopItem) {
            $this->set('response', [
                'status'  => 'fail',
                'data'    => null,
                'message' => 'PromotionPack not found by this storeid.',
            ]);
            return;
        }

        $building = $this->buildDebugPromotionBuilding($shopItem);
        $promotion = [
            'building'           => $building,
            'diamond'            => (int)($shopItem['diamond'] ?? 0),
            'price'              => (int)($shopItem['price'] ?? 0),
            'priceAfterDiscount' => (int)($shopItem['priceafterdiscount'] ?? 0),
            'discount'           => (int)($shopItem['discount'] ?? 0),
            'itemstoreid'        => (string)($shopItem['storeid'] ?? ''),
            'expireTime'         => 0,
        ];

        $this->set('response', [
            'status'  => 'success',
            'data'    => [
                'promotion' => $promotion,
                'shopItem'  => $shopItem,
            ],
            'message' => 'Done',
        ]);
    }

    /**
     * @param array<string,mixed> $shopItem
     * @return array<string,string>
     */
    private function buildDebugPromotionBuilding(array $shopItem): array
    {
        $building = [
            'Stadium'          => 'B',
            'Trainingground'   => 'B',
            'Managebuilding'   => 'B',
        ];

        $buildingRaw = trim((string)($shopItem['building'] ?? ''));
        if ($buildingRaw === '') {
            return $building;
        }

        if (preg_match('/Stadium\s+([0-9A-Za-z_\-]+)/i', $buildingRaw, $match)) {
            $building['Stadium'] = $this->debugPromotionBuildingValueToLevel($match[1]);
        }
        if (preg_match('/Trainingground\s+([0-9A-Za-z_\-]+)/i', $buildingRaw, $match)) {
            $building['Trainingground'] = $this->debugPromotionBuildingValueToLevel($match[1]);
        }
        if (preg_match('/Managebuilding\s+([0-9A-Za-z_\-]+)/i', $buildingRaw, $match)) {
            $building['Managebuilding'] = $this->debugPromotionBuildingValueToLevel($match[1]);
        }

        return $building;
    }

    private function debugPromotionBuildingValueToLevel(string $value): string
    {
        $value = trim($value);
        if (preg_match('/^[A-Za-z]$/', $value)) {
            return strtoupper($value);
        }

        $levelMap = ['1' => 'A', '2' => 'B', '3' => 'C', '4' => 'D', '5' => 'E', '6' => 'F'];

        return $levelMap[$value] ?? 'B';
    }
}
