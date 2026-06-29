<?php
declare(strict_types=1);

namespace App\Controller;

class UserTrophiesController extends AppController
{
    public function getTrophies()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        $data = $this->fetchTable('UserTrophies')->userTrophySimple($userId, $teamId);

        $this->set('response', [
            'status'  => 'success',
            'data'    => $data,
            'message' => 'Done',
        ]);
    }
}
