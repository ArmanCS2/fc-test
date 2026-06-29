<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\TransferMarketService;
use App\Service\TransferAuctionService;

class UserPlayerTransfersController extends AppController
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

    public function buy()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $service = new TransferMarketService();
        $this->deliverGamePage($service->buyPage($auth['userId'], $auth['teamId']));
    }

    public function sell()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $service = new TransferMarketService();
        $this->deliverGamePage($service->sellPage($auth['userId'], $auth['teamId']));
    }
}
