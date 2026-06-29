<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class BotUserService
{
    /**
     * @return int[] created user ids
     */
    public function creator(int $howMany, int $margin = 0): array
    {
        if ($howMany <= 0) {
            return [];
        }

        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $last = $usersTable->find()
            ->select(['id'])
            ->orderBy(['id' => 'DESC'])
            ->enableHydration(false)
            ->first();
        $nextId = (int)($last['id'] ?? 0) + $margin + 1;

        $register = new RegisterNewUserService();
        $created = [];
        for ($i = 0; $i < $howMany; $i++) {
            $userId = $nextId + $i;
            try {
                $register->createBot($userId, 35);
                $created[] = $userId;
            } catch (\Throwable $e) {
                Log::error('botCreator failed user_id=' . $userId . ' ' . $e->getMessage());
                break;
            }
        }

        return $created;
    }

    /**
     * @return array{errors: int, report: array}
     */
    public function remover(int $limit, bool $dryRun = true, bool $safe = true, int $startUserId = 0): array
    {
        $usersTable = TableRegistry::getTableLocator()->get('Users');
        $bots = $usersTable->find()
            ->select(['id', 'teamname', 'username'])
            ->where(['group_id' => 6, 'id >' => $startUserId])
            ->orderBy(['id' => 'ASC'])
            ->limit(max(1, $limit))
            ->enableHydration(false)
            ->all()
            ->toList();

        $report = [
            'limit'       => $limit,
            'dryRun'      => $dryRun ? 1 : 0,
            'safe'        => $safe ? 1 : 0,
            'startUserId' => $startUserId,
            'processed'   => 0,
            'deleted'     => 0,
            'skipped'     => 0,
            'errors'      => 0,
            'items'       => [],
        ];

        foreach ($bots as $bot) {
            $report['processed']++;
            $userId = (int)$bot['id'];
            $result = $usersTable->deleteBotUser($userId, $dryRun, $safe);
            $report['items'][] = $result;
            if (($result['action'] ?? '') === 'SKIP_MATCH_HISTORY') {
                $report['skipped']++;
            } elseif (($result['action'] ?? '') === 'DELETED') {
                $report['deleted']++;
            } elseif (($result['action'] ?? '') === 'ERROR') {
                $report['errors']++;
            }
        }

        return $report;
    }
}
