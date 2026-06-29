<?php
declare(strict_types=1);

namespace App\Controller;

class TeamStrategiesController extends AppController
{
    public function index()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);

        $strategy = $this->fetchTable('TeamStrategies')->find()
            ->where(['team_id' => $teamId])
            ->enableHydration(false)
            ->first();

        $this->jsonSuccess($strategy ?: null);
    }
}
