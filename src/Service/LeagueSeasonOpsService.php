<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Cake\ORM\TableRegistry;

/**
 * League season maintenance ops (Cake2 LeaguecreatorfarShell extras).
 */
class LeagueSeasonOpsService
{
    public function removeSeason(): int
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
        $currentSeason = (int)($settingsTable->getSetting('season') ?? 0);
        $removed = 0;

        for ($season = 1; $season < $currentSeason; $season++) {
            if ($leaguesTable->deleteLeague($season, false)) {
                $removed++;
                Log::debug("season {$season} removed");
            }
        }

        return $removed;
    }

    public function removePastSeason(): int
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
        $currentSeason = (int)($settingsTable->getSetting('season') ?? 0);
        $pastSeason = $currentSeason - 2;
        $removed = 0;

        for ($season = 1; $season < $pastSeason; $season++) {
            if ($leaguesTable->deleteLeague($season, false)) {
                $removed++;
                Log::debug("past season {$season} removed");
            }
        }

        return $removed;
    }

    public function firstLeagueCreator(?int $startTimeLeague = null): bool
    {
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
        $startTimeLeague = $startTimeLeague ?? time();

        $leaguesTable->createLeagueStructure($startTimeLeague);
        TableRegistry::getTableLocator()->get('Knockouts')->createFirstLevelKnockoutAll(1);
        TableRegistry::getTableLocator()->get('Settings')->setSetting('season', 1);

        return true;
    }

    public function rollbackCurrentSeason(): bool
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $currentSeason = (int)($settingsTable->getSetting('season') ?? 0);
        if ($currentSeason < 0) {
            Log::error("rollbackCurrentSeason: invalid season {$currentSeason}");
            return false;
        }

        $prevSeason = $currentSeason - 1;
        $ok = TableRegistry::getTableLocator()->get('Leagues')->rollbackSeasonStructure($currentSeason, $prevSeason);
        if ($ok) {
            (new LeagueSeasonMigrateService())->removeSeasonLiveReports($currentSeason);
        }

        return $ok;
    }

    public function scheduleNextSeasonOnly(?string $dbName = null): bool
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
        $currentSeason = (int)($settingsTable->getSetting('season') ?? 0);
        $nextSeason = $currentSeason + 1;
        $startTimeLeague = time();

        $existing = $leaguesTable->find()
            ->where(['season' => $nextSeason])
            ->count();
        if ($existing > 0) {
            Log::error("scheduleNextSeasonOnly: season {$nextSeason} already has leagues");
            return false;
        }

        $created = $leaguesTable->getNextSeasonLeagueStructure(0, $currentSeason, $startTimeLeague, $dbName);
        if (!$created) {
            return false;
        }

        (new LeagueSeasonMigrateService())->catchUpPassedSaturdayLeagueMatches($nextSeason, $startTimeLeague);

        $settingsTable->setSetting('season', $nextSeason);

        return true;
    }
}
