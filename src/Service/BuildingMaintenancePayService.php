<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

/** Building maintenance cron (ported from Cake2 Userbuilding::__payMaintenance). */
class BuildingMaintenancePayService
{
    private const BUILDING_TYPES = [
        ['userstadium', 'UserStadiums', 'Stadia', true],
        ['trainingground', 'TrainingGrounds', 'TrainingGrounds', false],
        ['hospital', 'Hospitals', 'Hospitals', false],
        ['transport', 'Transports', 'Transports', false],
        ['managebuilding', 'ManageBuildings', 'ManageBuildings', false],
        ['rnd', 'Rnds', 'Rnds', false],
        ['transferbuilding', 'TransferBuildings', 'TransferBuildings', false],
        ['youthacademy', 'YouthAcademies', 'YouthAcademies', false],
    ];

    public function runAll(): void
    {
        foreach (self::BUILDING_TYPES as [$prefix, $assoc, $catalog, $isStadium]) {
            $this->payType($prefix, $assoc, $catalog, $isStadium);
        }
    }

    private function payType(string $prefix, string $assoc, string $catalog, bool $isStadium): void
    {
        $mtimeCol = $prefix . '_maintenance_time';
        $idCol = $prefix . '_id';
        $now = time();
        $buildingsTable = TableRegistry::getTableLocator()->get('UserBuildings');
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $catalogTable = TableRegistry::getTableLocator()->get($catalog);

        $query = $buildingsTable->find()
            ->select(['id', 'user_id', $idCol])
            ->where([$mtimeCol . ' <' => $now])
            ->limit($isStadium ? 100 : 1000);

        if (!$isStadium) {
            $query->where([$idCol . ' !=' => 0]);
        }

        if ($isStadium) {
            $query->contain([
                'Users' => ['fields' => ['id', 'coin', 'diamond']],
                'UserStadiums' => ['Stadia'],
            ]);
        } else {
            $query->contain([
                'Users' => ['fields' => ['id', 'coin', 'diamond']],
                $assoc,
            ]);
        }

        $rows = $query->enableHydration(false)->all()->toList();
        if ($rows === []) {
            return;
        }

        $label = $isStadium ? 'Stadium' : $catalog;
        $minimumLevel = $this->minimumCatalogLevel($catalogTable);

        foreach ($rows as $row) {
            $buildingId = (int)$row['id'];
            $user = $row['user'] ?? $row['Users'] ?? [];
            $userId = (int)($user['id'] ?? $row['user_id'] ?? 0);
            if ($userId <= 0) {
                continue;
            }

            if ($isStadium) {
                $part = $row['user_stadium'] ?? $row['UserStadiums'] ?? [];
                $buildingInfo = $part['stadium'] ?? $part['Stadia'] ?? [];
            } else {
                $snake = strtolower(preg_replace('/(?<!^)[A-Z]/', '_$0', $assoc) ?? $assoc);
                $buildingInfo = $row[$snake] ?? $row[strtolower($assoc)] ?? [];
            }

            if ($buildingInfo === [] || empty($buildingInfo['id'])) {
                continue;
            }

            $conn = $buildingsTable->getConnection();
            $conn->begin();
            try {
                $coin = (int)($user['coin'] ?? 0);
                $diamond = (int)($user['diamond'] ?? 0);
                $maintCoin = (int)($buildingInfo['maintenance_coin'] ?? 0);
                $maintDiamond = (int)($buildingInfo['maintenance_diamond'] ?? 0);
                $level = (string)($buildingInfo['level'] ?? '');

                if (($coin >= $maintCoin && $maintCoin > 0) || ($diamond >= $maintDiamond && $maintDiamond > 0)) {
                    $buildingsTable->updateAll([$mtimeCol => $now + 7 * 86400], ['id' => $buildingId]);
                    $usersTable->updateUserInfo([
                        'user_id'     => $userId,
                        'coin'        => $maintCoin > 0 ? -$maintCoin : 0,
                        'diamond'     => $maintDiamond > 0 ? -$maintDiamond : 0,
                        'service'     => 'maintenance_building',
                        'description' => $label . ' ' . $level,
                    ]);
                } else {
                    $this->downgradeBuilding(
                        $buildingsTable,
                        $catalogTable,
                        $usersTable,
                        $prefix,
                        $buildingId,
                        $userId,
                        $level,
                        $coin,
                        $diamond,
                        $label,
                        $minimumLevel,
                        $now
                    );
                }
                $conn->commit();
            } catch (\Throwable $e) {
                $conn->rollback();
            }
        }
    }

    private function minimumCatalogLevel($catalogTable): string
    {
        $row = $catalogTable->find()
            ->select(['level'])
            ->orderBy(['level' => 'DESC'])
            ->enableHydration(false)
            ->first();

        return (string)($row['level'] ?? '');
    }

    private function downgradeBuilding(
        $buildingsTable,
        $catalogTable,
        $usersTable,
        string $prefix,
        int $buildingId,
        int $userId,
        string $level,
        int $userCoin,
        int $userDiamond,
        string $label,
        string $minimumLevel,
        int $now
    ): void {
        $idCol = $prefix . '_id';
        $mtimeCol = $prefix . '_maintenance_time';

        $candidates = $catalogTable->find()
            ->where(['level >=' => $level])
            ->orderBy(['level' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($candidates as $candidate) {
            $maintCoin = (int)($candidate['maintenance_coin'] ?? 0);
            $maintDiamond = (int)($candidate['maintenance_diamond'] ?? 0);
            $candidateLevel = (string)($candidate['level'] ?? '');

            if ($maintDiamond > 0 && $userDiamond >= $maintDiamond) {
                $buildingsTable->updateAll(
                    [$idCol => (int)$candidate['id'], $mtimeCol => $now + 7 * 86400],
                    ['id' => $buildingId]
                );
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'diamond'     => -$maintDiamond,
                    'service'     => 'maintenance_building',
                    'description' => $label . ' ' . $candidateLevel,
                ]);
                return;
            }

            if (($maintCoin > 0 && $userCoin >= $maintCoin) || $candidateLevel === $minimumLevel) {
                $buildingsTable->updateAll(
                    [$idCol => (int)$candidate['id'], $mtimeCol => $now + 7 * 86400],
                    ['id' => $buildingId]
                );
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'coin'        => $maintCoin > 0 ? -$maintCoin : 0,
                    'service'     => 'maintenance_building',
                    'description' => $label . ' ' . $candidateLevel,
                ]);
                return;
            }
        }
    }
}
