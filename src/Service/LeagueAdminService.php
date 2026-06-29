<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

/**
 * Admin HTTP league ops (Cake2 LeaguesController).
 */
class LeagueAdminService
{
    /**
     * @return array{status:string,data:mixed,message:string}
     */
    public function createLeagueManual(?int $startTimeLeague = null): array
    {
        $startTimeLeague = $startTimeLeague ?? time();
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $matchesTable = TableRegistry::getTableLocator()->get('Matches');
        $season = (int)($settingsTable->getSetting('season') ?? 0);

        $leftMatches = $matchesTable->leftMatches($season);
        if ($leftMatches !== []) {
            return [
                'status'  => 'fail',
                'data'    => array_map(static fn(array $row): array => ['Match' => $row], $leftMatches),
                'message' => 'some matches in league not done yet, call this method later.',
            ];
        }

        $migrateService = new LeagueSeasonMigrateService();
        $migrateService->removeSeasonLiveReports($season);

        TableRegistry::getTableLocator()->get('LeagueTables')->calculateRanking($season);
        TableRegistry::getTableLocator()->get('UserPlayers')->makeReadyUserplayerForNextSeason();
        TableRegistry::getTableLocator()->get('UserPlayerCards')->deleteAllUserplayerCards();
        TableRegistry::getTableLocator()->get('UserNotifications')->deleteAllNotifications();

        $created = TableRegistry::getTableLocator()->get('Leagues')
            ->getNextSeasonLeagueStructure(0, $season, $startTimeLeague);
        if (!$created) {
            return [
                'status'  => 'fail',
                'data'    => null,
                'message' => 'createLeague failed',
            ];
        }

        return [
            'status'  => 'success',
            'data'    => ['season' => $season + 1],
            'message' => 'Done',
        ];
    }
}
