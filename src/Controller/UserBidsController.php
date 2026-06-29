<?php
declare(strict_types=1);

namespace App\Controller;

class UserBidsController extends AppController
{
    public function bid()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        $transferId = (int)$this->request->getData('transferId');

        $response = $this->fetchTable('UserBids')->bidTransfer($transferId, $userId, $teamId, false);
        $this->set('response', $response);
    }
}
