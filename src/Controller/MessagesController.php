<?php
declare(strict_types=1);

namespace App\Controller;

class MessagesController extends AppController
{
    use GameWebTrait;

    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId];
    }

    public function index()
    {
        if ($this->isLegacyApiRequest()) {
            $auth = $this->requireAuth();
            if (!$auth) {
                return;
            }
            $userId = $auth['userId'];
        } else {
            $auth = $this->gameAuth();
            if ($auth === false) {
                return $this->redirect('/');
            }
            $userId = $auth['userId'];
        }

        $friendsTable = $this->fetchTable('Friends');
        $rows = $friendsTable->find()
            ->where([
                'OR' => [
                    ['requester_user_id' => $userId],
                    ['second_user_id' => $userId],
                ],
                'Friends.state' => 1,
            ])
            ->contain([
                'RequesterUsers' => ['fields' => ['id', 'teamname', 'score']],
                'SecondUsers'    => ['fields' => ['id', 'teamname', 'score']],
            ])
            ->offset(1)
            ->limit(400)
            ->enableHydration(false)
            ->all()
            ->toList();

        $data = [];
        foreach ($rows as $row) {
            $data[] = [
                'Friendseconduser' => [
                    'requester_user_id' => $row['requester_user_id'],
                    'second_user_id'  => $row['second_user_id'],
                    'state'           => $row['state'],
                ],
                'Requesteruser' => $row['requester_user'] ?? [],
                'Seconduser'    => $row['second_user'] ?? [],
            ];
        }

        if ($this->isLegacyApiRequest()) {
            $this->jsonSuccess($data);
            return;
        }

        $this->deliverGamePage($data, '');
    }

    public function inbox()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $messagesTable = $this->fetchTable('Messages');
        $data = $messagesTable->inboxList(
            $auth['userId'],
            (int)$this->request->getData('start'),
            (int)$this->request->getData('length'),
            (int)$this->request->getData('type'),
            (int)$this->request->getData('startdate'),
            (int)$this->request->getData('enddate'),
            isset($_SERVER['HTTP_PROFCAGENT'])
        );

        $this->jsonSuccess($data);
    }

    public function outbox()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $data = $this->fetchTable('Messages')->outboxList(
            $auth['userId'],
            (int)$this->request->getData('start'),
            (int)$this->request->getData('length')
        );
        $this->jsonSuccess($data);
    }

    public function sendMessage()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $result = $this->fetchTable('Messages')->sendToTeam(
            $auth['userId'],
            (int)$this->request->getData('receiverTeamId'),
            trim((string)$this->request->getData('subject')),
            (string)$this->request->getData('content'),
            (int)$this->request->getData('replyMessageId')
        );

        if ($result['ok']) {
            $this->jsonSuccess($result['id']);
            return;
        }

        $this->jsonFail($result['message']);
    }

    public function changeStateMessage()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $this->fetchTable('Messages')->changeState(
            $auth['userId'],
            (string)$this->request->getData('messageIds'),
            (string)$this->request->getData('state')
        );

        $this->set('response', [
            'status'  => 'success',
            'message' => 'Done',
            'data'    => null,
        ]);
    }
}
