<?php
declare(strict_types=1);

namespace App\Controller;

class FriendsController extends AppController
{
    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        return [
            'userId'   => $userId,
            'teamId'   => (int)($userInfo['team_id'] ?? 0),
            'teamname' => (string)($userInfo['teamname'] ?? ''),
        ];
    }

    public function getFriends()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $data = $this->fetchTable('Friends')->getFriendList(
            $auth['userId'],
            (int)$this->request->getData('start'),
            (int)$this->request->getData('length')
        );
        $this->jsonSuccess($data);
    }

    public function sendFriendRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $secondUserId = (int)$this->request->getData('friendUserId');
        $requesterUserId = $auth['userId'];
        $friendsTable = $this->fetchTable('Friends');

        if ($secondUserId === $requesterUserId || $friendsTable->findBetweenUsers($requesterUserId, $secondUserId)) {
            $this->jsonFail('They are friends, or request sent before');
            return;
        }

        $friendsTable->save($friendsTable->newEntity([
            'requester_user_id' => $requesterUserId,
            'second_user_id'    => $secondUserId,
            'date'              => time(),
            'state'             => 0,
        ]));

        $this->fetchTable('UserNotifications')->saveNotification(
            $secondUserId,
            null,
            null,
            $auth['teamname'],
            'friend request'
        );

        $this->jsonSuccess(null);
    }

    public function acceptFriendRequest()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $requestId = (int)$this->request->getData('requestId');
        $userId = $auth['userId'];
        $friendsTable = $this->fetchTable('Friends');

        $requestInfo = $friendsTable->find()
            ->where(['id' => $requestId])
            ->enableHydration(false)
            ->first();

        if (!$requestInfo) {
            $this->jsonFail('They are friends');
            return;
        }

        $secondUserId = (int)$requestInfo['second_user_id'];
        if ($friendsTable->findAcceptedBetween($userId, $secondUserId)) {
            $this->jsonFail('They are friends');
            return;
        }

        if ($friendsTable->countForUser($userId) > 200) {
            $this->jsonFail('more than max friends');
            return;
        }

        $entity = $friendsTable->get($requestId);
        $entity->date = time();
        $entity->state = 1;
        $friendsTable->save($entity);
        $this->jsonSuccess(null);
    }

    public function deleteFriend()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $friendUserId = (int)$this->request->getData('friendUserId');
        $row = $this->fetchTable('Friends')->findBetweenUsers($auth['userId'], $friendUserId);

        if (!$row) {
            $this->jsonFail('They are not friends');
            return;
        }

        $this->fetchTable('Friends')->delete($this->fetchTable('Friends')->get((int)$row['id']));
        $this->jsonSuccess(null);
    }
}
