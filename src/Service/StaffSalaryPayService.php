<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

/** Staff salary cron (ported from Cake2 Userstaff::__payUserstaffSalary). */
class StaffSalaryPayService
{

    private const STAFF_TYPES = [
        'trainer'             => ['table' => 'Trainers', 'freeAtG' => true],
        'assistantcoach'      => ['table' => 'AssistantCoaches', 'freeAtG' => true],
        'doctor'              => ['table' => 'Doctors', 'freeAtG' => false],
        'bodybuildingtrainer' => ['table' => 'BodybuildingTrainers', 'freeAtG' => false],
        'transfermanager'     => ['table' => 'TransferManagers', 'freeAtG' => false],
        'coachacademy'        => ['table' => 'CoachAcademies', 'freeAtG' => false],
    ];

    public function runAll(): void
    {
        foreach (array_keys(self::STAFF_TYPES) as $type) {
            $this->payType($type);
        }
    }

    private function payType(string $type): void
    {
        $cfg = self::STAFF_TYPES[$type];
        $idCol = $type . '_id';
        $timeCol = $type . '_salary_time';
        $now = time();
        $staffTable = TableRegistry::getTableLocator()->get('UserStaffs');
        $catalogTable = TableRegistry::getTableLocator()->get($cfg['table']);
        $usersTable = TableRegistry::getTableLocator()->get('Users');

        $rows = $staffTable->find()
            ->select(['id', 'user_id', $idCol])
            ->contain(['Users' => ['fields' => ['id', 'coin', 'diamond']]])
            ->where([
                $timeCol . ' <' => $now + 600,
                $idCol . ' IS NOT' => null,
                $idCol . ' !=' => 0,
            ])
            ->limit(50)
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($rows as $row) {
            $staffId = (int)$row['id'];
            $staffRowId = (int)($row[$idCol] ?? 0);
            $user = $row['user'] ?? $row['Users'] ?? [];
            $userId = (int)($user['id'] ?? $row['user_id'] ?? 0);
            if ($userId <= 0 || $staffRowId <= 0) {
                continue;
            }

            $staffInfo = $catalogTable->find()
                ->where(['id' => $staffRowId])
                ->enableHydration(false)
                ->first();
            if (!$staffInfo) {
                continue;
            }

            $conn = $staffTable->getConnection();
            $conn->begin();
            try {
                $coin = (int)($user['coin'] ?? 0);
                $diamond = (int)($user['diamond'] ?? 0);
                $feeCoin = (int)($staffInfo['fee_coin'] ?? 0);
                $feeDiamond = (int)($staffInfo['fee_diamond'] ?? 0);
                $level = (string)($staffInfo['level'] ?? '');
                $name = (string)($staffInfo['name'] ?? $type);
                $desc = LocaleService::withUserLanguage($userId, function () use ($name, $level) {
                    return __('staff %s level %s employed', $name, $level);
                });

                if (($coin >= $feeCoin && $feeCoin > 0) || ($diamond >= $feeDiamond && $feeDiamond > 0)) {
                    $staffTable->updateAll([$timeCol => $now + 7 * 86400], ['id' => $staffId]);
                    $usersTable->updateUserInfo([
                        'user_id'     => $userId,
                        'coin'        => $feeCoin > 0 ? -$feeCoin : 0,
                        'diamond'     => $feeDiamond > 0 ? -$feeDiamond : 0,
                        'service'     => 'salary_staff',
                        'description' => $desc,
                    ]);
                } else {
                    $this->downgradeStaff($staffTable, $catalogTable, $usersTable, $type, $staffId, $userId, $level, $coin, $diamond, $cfg['freeAtG'], $now, $desc);
                }

                if ($type === 'transfermanager') {
                    $team = TableRegistry::getTableLocator()->get('Teams')->find()
                        ->select(['id'])
                        ->where(['user_id' => $userId])
                        ->enableHydration(false)
                        ->first();
                    if ($team) {
                        TableRegistry::getTableLocator()->get('Teams')->updateAll(
                            ['player_transfers' => 0],
                            ['id' => (int)$team['id']]
                        );
                    }
                }

                $conn->commit();
            } catch (\Throwable $e) {
                $conn->rollback();
            }
        }
    }

    private function downgradeStaff(
        $staffTable,
        $catalogTable,
        $usersTable,
        string $type,
        int $staffId,
        int $userId,
        string $currentLevel,
        int $userCoin,
        int $userDiamond,
        bool $freeAtG,
        int $now,
        string $description
    ): void {
        $idCol = $type . '_id';
        $timeCol = $type . '_salary_time';

        $candidates = $catalogTable->find()
            ->select(['id', 'level', 'fee_coin', 'fee_diamond'])
            ->where([
                'OR' => [
                    ['level >' => $currentLevel],
                    ['level' => 'G'],
                ],
            ])
            ->orderBy(['level' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($candidates as $candidate) {
            $feeCoin = (int)($candidate['fee_coin'] ?? 0);
            $feeDiamond = (int)($candidate['fee_diamond'] ?? 0);
            $level = (string)($candidate['level'] ?? '');

            if ($feeDiamond > 0 && $userDiamond >= $feeDiamond) {
                $staffTable->updateAll(
                    [$idCol => (int)$candidate['id'], $timeCol => $now + 7 * 86400],
                    ['id' => $staffId]
                );
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'diamond'     => -$feeDiamond,
                    'service'     => 'salary_staff',
                    'description' => $description,
                ]);
                return;
            }

            if (
                ($feeCoin > 0 && $userCoin >= $feeCoin)
                || ($freeAtG && $level === 'G')
            ) {
                $staffTable->updateAll(
                    [$idCol => (int)$candidate['id'], $timeCol => $now + 7 * 86400],
                    ['id' => $staffId]
                );
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'coin'        => $feeCoin > 0 ? -$feeCoin : 0,
                    'service'     => 'salary_staff',
                    'description' => $description,
                ]);
                return;
            }

            $staffTable->updateAll([$idCol => (int)$candidate['id'], $timeCol => null], ['id' => $staffId]);
        }
    }
}
