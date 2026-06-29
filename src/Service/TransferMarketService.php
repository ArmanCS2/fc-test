<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class TransferMarketService
{
    public function buyPage(int $userId, int $teamId): array
    {
        $transfersTable = TableRegistry::getTableLocator()->get('UserPlayerTransfers');
        $transferManager = $this->transferManagerForUser($userId, $teamId);

        $saleList = TableRegistry::getTableLocator()->get('UserPlayers')->find()
            ->where(['UserPlayers.state' => 2, 'UserPlayers.team_id <>' => $teamId])
            ->contain([
                'Teams' => [
                    'fields' => ['id', 'homekit'],
                    'Users'  => ['fields' => ['teamname']],
                ],
            ])
            ->limit(10)
            ->enableHydration(false)
            ->all()
            ->map(function ($row) {
                $team = $row['team'] ?? [];
                $user = $team['user'] ?? $team['users'] ?? [];
                unset($row['team']);
                return [
                    'Userplayer' => $row,
                    'Team'       => [
                        'id'      => $team['id'] ?? null,
                        'homekit' => $team['homekit'] ?? null,
                        'User'    => ['teamname' => $user['teamname'] ?? null],
                    ],
                ];
            })
            ->toList();

        return [
            'transfermanager'        => $transferManager,
            'userplayerTransferList' => $transfersTable->getUserplayerTransferredList(['buyer_team_id' => $teamId]),
            'userplayerSaleList'     => $saleList,
        ];
    }

    public function sellPage(int $userId, int $teamId): array
    {
        $transfersTable = TableRegistry::getTableLocator()->get('UserPlayerTransfers');
        $playersTable = TableRegistry::getTableLocator()->get('UserPlayers');
        $teamsTable = TableRegistry::getTableLocator()->get('Teams');

        $building = $this->transferBuildingInfo($userId);
        $transferManager = $this->transferManagerForUser($userId, $teamId);
        $players = $playersTable->getAllUserplayerInfo($teamId);
        $playerList = array_map(function ($row) {
            $player = $row['Userplayer'] ?? $row;
            unset($player['Userplayercard']);

            return $player;
        }, $players);
        $teamRow = $teamsTable->getInfoSimple($teamId);

        return [
            'transfermanager'            => $transferManager,
            'transferbuildingInfo'       => $building,
            'userplayerTransferListSell' => $transfersTable->getUserplayerTransferredList(['seller_team_id' => $teamId]),
            'userplayerTransferListBuy'  => $transfersTable->getUserplayerTransferredList(['buyer_team_id' => $teamId]),
            'userplayerList'             => $playerList,
            'Team'                       => $teamRow,
        ];
    }

    private function transferManagerForUser(int $userId, int $teamId): ?array
    {
        $manager = TableRegistry::getTableLocator()->get('UserStaffs')->getTransferManager($userId);
        if (!$manager) {
            return null;
        }
        $manager = StaffCatalogService::formatRow($manager, 'Transfermanager') ?? $manager;
        $manager['done_transfer'] = TableRegistry::getTableLocator()->get('UserPlayerTransfers')->countSeasonTransfers($teamId);

        return $manager;
    }

    private function transferBuildingInfo(int $userId): ?array
    {
        $ub = TableRegistry::getTableLocator()->get('UserBuildings')->find()
            ->select(['transferbuilding_id'])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$ub || empty($ub['transferbuilding_id'])) {
            return null;
        }

        return TableRegistry::getTableLocator()->get('TransferBuildings')->find()
            ->where(['id' => (int)$ub['transferbuilding_id']])
            ->enableHydration(false)
            ->first();
    }
}
