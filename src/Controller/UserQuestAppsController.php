<?php
declare(strict_types=1);

namespace App\Controller;

class UserQuestAppsController extends AppController
{
    public function giveReward()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $userId = (int)$identity->get('id');
        $questId = (int)$this->request->getData('questId');
        $result = $this->fetchTable('UserQuestApps')->giveReward($userId, $questId);

        $this->set('response', $result);
    }
}
