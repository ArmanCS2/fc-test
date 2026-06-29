<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\Locator\LocatorAwareTrait;

/**
 * Legacy combined loader: same data shape as Cake2 User::loadingModels().
 * Uses StaticLoadingService + DynamicLoadingService (no Cake2 ClassRegistry).
 */
class LoadingModelsService
{
    use LocatorAwareTrait;

    public function load(int $userId, int $teamId): array
    {
        $static  = (new StaticLoadingService())->load();
        $dynamic = new DynamicLoadingService();
        $conn    = ConnectionManager::get('game');

        $userSponsor = $this->fetchTable('UserSponsors')->getContract($userId);

        return [
            'userBuilding'        => $dynamic->getUserBuilding($conn, $userId),
            'building'            => $static['building'],
            'userStaff'           => $dynamic->getUserStaff($conn, $userId),
            'staff'               => $static['staff'],
            'countMessage'        => $this->countUnreadMessages($conn, $userId),
            'countFriendlyMatch'  => $this->countPendingFriendlyMatches($conn, $teamId),
            'friendsList'         => $dynamic->getFriendsList($conn, $userId),
            'userSponsor'         => $userSponsor,
            'sponsor'             => $static['sponsor'],
            'servertime'          => time(),
        ];
    }

    private function countUnreadMessages($conn, int $userId): int
    {
        $row = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM messages WHERE (receiver_user_id = ? AND receiverstate = 0) OR (sender_user_id = ? AND senderstate = 0)',
            [$userId, $userId]
        )->fetch('assoc');

        return (int)($row['cnt'] ?? 0);
    }

    private function countPendingFriendlyMatches($conn, int $teamId): int
    {
        if ($teamId <= 0) {
            return 0;
        }

        $row = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM friendly_matches WHERE to_team_id = ? AND state = ?',
            [$teamId, 'pending']
        )->fetch('assoc');

        return (int)($row['cnt'] ?? 0);
    }
}
