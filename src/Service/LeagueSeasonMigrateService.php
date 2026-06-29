<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class LeagueSeasonMigrateService
{
    public function migrate(?string $dbName = null): ?bool
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $matchesTable = TableRegistry::getTableLocator()->get('Matches');
        $season = (int)($settingsTable->getSetting('season') ?? 0);
        if ($season <= 0) {
            Log::debug('League migrate skipped: invalid season');
            return null;
        }

        $leftMatches = $matchesTable->leftMatches($season);
        if ($leftMatches !== []) {
            Log::debug('League migrate skipped: unfinished matches remain for season ' . $season);
            return null;
        }

        $this->removeSeasonLiveReports($season);

        $leagueTablesTable = TableRegistry::getTableLocator()->get('LeagueTables');
        $userPlayersTable = TableRegistry::getTableLocator()->get('UserPlayers');
        $userPlayerCardsTable = TableRegistry::getTableLocator()->get('UserPlayerCards');
        $userNotificationsTable = TableRegistry::getTableLocator()->get('UserNotifications');
        $afterMatchConditionsTable = TableRegistry::getTableLocator()->get('UserPlayerAfterMatchConditions');
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');

        $leagueTablesTable->calculateRanking($season);
        $userPlayersTable->makeReadyUserplayerForNextSeason();
        $userPlayerCardsTable->deleteAllUserplayerCards();
        $userNotificationsTable->deleteAllNotifications();

        $startTimeLeague = (new LeagueSeasonService())->getNextLeagueStartTime();
        $nextSeason = $season + 1;

        $afterMatchConditionsTable->clearAppliedMatchesBeforeSeason($nextSeason);

        $created = $leaguesTable->getNextSeasonLeagueStructure(0, $season, $startTimeLeague, $dbName);
        if (!$created) {
            Log::error('League migrate failed while creating next season structure for season ' . $season);
            return false;
        }

        $this->catchUpPassedSaturdayLeagueMatches($nextSeason, $startTimeLeague);

        return true;
    }

    public function catchUpPassedSaturdayLeagueMatches(int $season, int $startTimeLeague, ?int $now = null): void
    {
        $now = $now ?? time();
        $resultReadyCutoff = $now - 180;

        $tz = new \DateTimeZone('Asia/Tehran');
        $nowTehran = new \DateTime('@' . $now);
        $nowTehran->setTimezone($tz);

        if ((int)$nowTehran->format('N') !== 6) {
            Log::debug('Catch-up skipped: today is not Saturday in Iran.');
            return;
        }

        if (gmdate('Y-m-d', $startTimeLeague) !== $nowTehran->format('Y-m-d')) {
            Log::debug('Catch-up skipped: start date is not today Saturday.');
            return;
        }

        Log::debug('Saturday catch-up started for season ' . $season);

        $matchesTable = TableRegistry::getTableLocator()->get('Matches');
        $userPlayersTable = TableRegistry::getTableLocator()->get('UserPlayers');
        $matchDetailService = new MatchDetailService();
        $matchEngineService = new MatchEngineService();

        for ($round = 1; $round <= 10; $round++) {
            $matches = $matchesTable->find()
                ->select(['id', 'useraction', 'home_team_id', 'away_team_id', 'matchtime'])
                ->where([
                    'season'      => $season,
                    'matchtype'   => 'league',
                    'state'       => 0,
                    'matchtime >=' => $startTimeLeague,
                    'matchtime <=' => $resultReadyCutoff,
                ])
                ->orderBy(['matchtime' => 'ASC', 'id' => 'ASC'])
                ->limit(200)
                ->enableHydration(false)
                ->all()
                ->toList();

            if ($matches === []) {
                break;
            }

            foreach ($matches as $matchRow) {
                $matchId = (int)$matchRow['id'];
                $userPlayersTable->fixLineups((int)$matchRow['home_team_id']);
                $userPlayersTable->fixLineups((int)$matchRow['away_team_id']);

                $match = $matchDetailService->findReadyMatchById($matchId);
                if (!$match) {
                    Log::debug('Skipped catch-up match #' . $matchId . ': ready match not found.');
                    continue;
                }

                $matchEngineService->startBetterEngine($match);
            }
        }

        $this->applyPassedSaturdayLeagueMatches($season, $startTimeLeague, $resultReadyCutoff);
        Log::debug('Saturday catch-up finished for season ' . $season);
    }

    public function applyPassedSaturdayLeagueMatches(int $season, int $startTimeLeague, int $resultReadyCutoff): void
    {
        $matchesTable = TableRegistry::getTableLocator()->get('Matches');
        $applyService = new MatchApplyService();

        for ($round = 1; $round <= 10; $round++) {
            $matches = $matchesTable->findCompletedMatches(500);
            if ($matches === []) {
                break;
            }

            $appliedCount = 0;
            foreach ($matches as $match) {
                if ((int)$match['Match']['season'] !== $season) {
                    continue;
                }
                if ($match['Match']['matchtype'] !== 'league') {
                    continue;
                }
                if ((int)$match['Match']['matchtime'] < $startTimeLeague) {
                    continue;
                }
                if ((int)$match['Match']['matchtime'] > $resultReadyCutoff) {
                    continue;
                }

                $applyService->applyMatchResult($match);
                $appliedCount++;
            }

            if ($appliedCount === 0) {
                break;
            }
        }
    }

    public function removeSeasonLiveReports(int $season): void
    {
        $dir = WWW_ROOT . 'files' . DS . 'matches' . DS . $season;
        $this->rmdirRecursive($dir);
    }

    private function rmdirRecursive(string $dir): void
    {
        if (!file_exists($dir)) {
            return;
        }

        foreach (scandir($dir) as $file) {
            if ($file === '.' || $file === '..') {
                continue;
            }
            $path = $dir . DS . $file;
            if (is_dir($path)) {
                $this->rmdirRecursive($path);
            } else {
                unlink($path);
            }
        }
        rmdir($dir);
    }
}
