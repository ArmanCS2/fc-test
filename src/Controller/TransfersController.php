<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\TransferAuctionService;

class TransfersController extends AppController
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
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId];
    }

    public function userAuction()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        try {
            $service = new TransferAuctionService();
            $auctionInfo = $service->userAuction($auth['userId'], $auth['teamId']);
            $teamRow = $this->fetchTable('Teams')->getInfoSimple($auth['teamId']);

            $this->jsonSuccess([
                'auctionInfo'    => $auctionInfo,
                'seasonTransfer' => (int)($teamRow['player_transfers'] ?? 0),
                'endAuctionTime' => $service->endAuctionTime(),
            ]);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function transferInfo()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $transferId = (int)$this->request->getData('transferId');
        $service = new TransferAuctionService();
        $service->whoIsAuctionWinner($transferId);
        $detail = $service->transferDetail($transferId);
        $this->jsonSuccess($detail);
    }
}
