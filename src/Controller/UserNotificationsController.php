<?php
declare(strict_types=1);

namespace App\Controller;

class UserNotificationsController extends AppController
{
    private function requireUserId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        return (int)$identity->get('id');
    }

    public function getNotification()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $data = $this->fetchTable('UserNotifications')->getNotifications($userId);
        $this->jsonSuccess($data);
    }

    public function changeState()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $this->fetchTable('UserNotifications')->changeStateForUser(
            $userId,
            (string)$this->request->getData('id'),
            (int)$this->request->getData('state')
        );

        $this->set('response', ['status' => 'success', 'message' => 'Done']);
    }

    public function readAllNotifications()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $this->fetchTable('UserNotifications')->markAllDeleted($userId);
        $this->set('response', ['status' => 'success', 'message' => 'Done']);
    }

    public function notficationChannelIds()
    {
        $this->jsonEnvelopeDirect([
            ['id' => 'transfer', 'name' => 'transfer', 'desc' => 'transfer desc', 'importance' => 3],
            ['id' => 'playerCondition', 'name' => 'player condition', 'desc' => 'player condition desc', 'importance' => 3],
            ['id' => 'friendRequest', 'name' => 'friend request', 'desc' => 'friend request desc', 'importance' => 3],
            ['id' => 'manager', 'name' => 'manager', 'desc' => 'manager desc', 'importance' => 3],
            ['id' => 'matchInvite', 'name' => 'match invite', 'desc' => 'match invite desc', 'importance' => 3],
        ]);
    }
}
