<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Table\KnockoutsTable;
use App\Model\Table\LeagueTablesTable;
use App\Model\Table\LeaguesTable;
use App\Model\Table\MatchesTable;
use App\Model\Table\TeamsTable;
use Cake\ORM\TableRegistry;

class ManagerLeagueService
{
    public function matchScheduleNotification(int $teamId): array
    {
        $leagueTable = $this->resolveLeagueTable($teamId);
        $season = (int)($leagueTable['League']['season'] ?? 0);

        return $this->matches()->teamMatchSummary($teamId, 0, 0, $season);
    }

    public function buildManagerMobile(int $userId, int $teamId): array
    {
        $leagueTable = $this->resolveLeagueTable($teamId);
        $leagueInfo = $leagueTable['League'];
        $leagueId = (int)$leagueTable['Leaguetable']['league_id'];

        $settings = TableRegistry::getTableLocator()->get('Settings');
        $season = (int)($settings->getSetting('season') ?? 0);
        $newSeasonStartTime = null;
        if (($leagueInfo['type'] ?? '') !== 'subleague' && (int)($leagueInfo['season'] ?? 0) !== $season) {
            $newSeasonStartTime = $this->leagues()->seasonEndTime($season);
        }

        $leagueDay = $this->leagueTime($leagueId);
        $leagueDay = $this->addKindOfMatch($leagueDay, $teamId);
        $teamTodayMatch = $this->teamTodayMatch($leagueDay, $leagueId, $teamId);
        $teamTodayMatch = $this->filterTeamMatches($teamTodayMatch, $teamId);
        $teamTodayMatch = $this->enrichTeamTodayMatches($teamTodayMatch, $season);

        $leaguetableInfo = $this->leagueTables()->getLeagueTable($leagueId);
        $leaguetableInfo = $this->leagueTableOrder($leaguetableInfo, $teamId);
        $leaguetableInfo = DynamicLogoService::attachTeamLogosToRows($leaguetableInfo);
        $teamTodayMatch = DynamicLogoService::attachTeamLogosToRows($teamTodayMatch);

        $teamRow = $this->teams()->getInfoSimple($teamId);
        $teamInfo = $teamRow ? DynamicLogoService::attachTeamLogoToTeamInfo(['Team' => $teamRow]) : null;

        $userProfile = (new UserProfileService())->getManagerMobileProfile($userId);
        if (!$userProfile) {
            throw new \RuntimeException('no user with this input');
        }

        $leagueRank = $this->leagueRank($leaguetableInfo, $teamId);
        $knockoutRank = $this->knockouts()->knockoutRank($leagueId, $teamId);

        return [
            'leagueInfo'           => $leagueInfo,
            'leagueTable'          => $leaguetableInfo,
            'leagueTableTime'      => $leagueDay,
            'teamTodayMatch'       => $teamTodayMatch,
            'newSeasonStartTime'   => $newSeasonStartTime,
            'teamInfo'             => $teamInfo,
            'userProfile'          => $userProfile,
            'leagueRank'           => $leagueRank,
            'knockoutRank'         => $knockoutRank,
        ];
    }

    public function buildLeagueIndex(int $userId, int $teamId): array
    {
        $leagueTable = $this->resolveLeagueTable($teamId);
        $leagueInfo = $leagueTable['League'];
        $leagueId = (int)$leagueTable['Leaguetable']['league_id'];

        $settings = TableRegistry::getTableLocator()->get('Settings');
        $season = (int)($settings->getSetting('season') ?? 0);

        $leagueDay = $this->leagueTime($leagueId);
        $leagueDay = $this->addKindOfMatch($leagueDay, $teamId);
        $teamTodayMatch = $this->teamTodayMatch($leagueDay, $leagueId, $teamId);

        foreach ($teamTodayMatch as $key => $value) {
            if ((int)($value['Match']['state'] ?? 0) === 1) {
                $teamTodayMatch[$key]['Match']['goalshome'] = null;
                $teamTodayMatch[$key]['Match']['goalsaway'] = null;
                $teamTodayMatch[$key]['Match']['penaltieshome'] = null;
                $teamTodayMatch[$key]['Match']['penaltiesaway'] = null;
                $teamTodayMatch[$key]['Match']['endtype'] = null;
            }
        }

        $now = time();
        $dayStart = mktime(0, 0, 0, (int)date('n', $now), (int)date('j', $now), (int)date('Y', $now));
        $dayEnd = mktime(0, 0, 0, (int)date('n', $now), (int)date('j', $now) + 1, (int)date('Y', $now));
        $teamTodayFriendlyMatch = TableRegistry::getTableLocator()->get('FriendlyMatches')
            ->showAllRequest($teamId, $dayStart, $dayEnd);

        $leaguetableInfo = $this->leagueTables()->getLeagueTable($leagueId);
        $leaguetableInfo = $this->leagueTableOrder($leaguetableInfo, $teamId);
        $leaguetableInfo = DynamicLogoService::attachTeamLogosToRows($leaguetableInfo);
        $teamTodayMatch = DynamicLogoService::attachTeamLogosToRows($teamTodayMatch);

        $teamRow = $this->teams()->getInfoSimple($teamId);
        $teamInfo = $teamRow ? DynamicLogoService::attachTeamLogoToTeamInfo(['Team' => $teamRow]) : null;
        $clubNotification = TableRegistry::getTableLocator()->get('UserNotifications')->getNotifications($userId);

        return [
            'leagueInfo'              => $leagueInfo,
            'leagueTable'             => $leaguetableInfo,
            'leagueTableTime'         => $leagueDay,
            'teamTodayMatch'          => $teamTodayMatch,
            'teamTodayFriendlyMatch'  => $teamTodayFriendlyMatch,
            'teamInfo'                => $teamInfo,
            'clubNotification'        => $clubNotification,
        ];
    }

    public function enrichTeamTodayMatches(array $teamTodayMatch, int $season): array
    {
        $teams = $this->teams();
        $matches = $this->matches();
        foreach ($teamTodayMatch as $key => $row) {
            foreach (['Home', 'Away'] as $side) {
                $teamId = (int)($row[$side]['id'] ?? 0);
                if ($teamId <= 0) {
                    continue;
                }
                $teamTodayMatch[$key][$side]['teamStats'] = $teams->teamPower($teamId);
                $teamTodayMatch[$key][$side]['revenue'] = $matches->seasonRevenue($teamId, $season);
            }
        }

        return $teamTodayMatch;
    }

    public function buildMatchResults(int $teamId): array
    {
        $leagueTable = $this->resolveLeagueTable($teamId);
        $leagueId = (int)$leagueTable['Leaguetable']['league_id'];
        $leagueDay = $this->leagueTime($leagueId);

        $todayIndex = $leagueDay['calendarInfo']['today'] ?? 0;
        if (!isset($leagueDay['timeTable'][$todayIndex]['firsttime'])) {
            return [
                'leagueTableTime' => $leagueDay,
                'teamTodayMatch'  => [],
            ];
        }

        $todayMatchTime = (int)$leagueDay['timeTable'][$todayIndex]['firsttime'];
        $dayStart = mktime(0, 0, 0, (int)date('n', $todayMatchTime), (int)date('j', $todayMatchTime), (int)date('Y', $todayMatchTime));
        $dayEnd = mktime(0, 0, 0, (int)date('n', $todayMatchTime), (int)date('j', $todayMatchTime) + 1, (int)date('Y', $todayMatchTime));

        $knockoutIds = $this->knockouts()->getKnockoutMatchIds($leagueId);
        $matchIds = array_merge(
            $this->matches()->matchIdsInLeague($leagueId, $dayStart, $dayEnd),
            $this->matches()->matchIdsFromList($knockoutIds, $dayStart, $dayEnd),
            $this->matches()->friendlyMatchIds($teamId, $dayStart, $dayEnd)
        );

        return [
            'leagueTableTime' => $leagueDay,
            'teamTodayMatch'  => $this->matches()->matchInfo(array_values(array_unique($matchIds))),
        ];
    }

    public function buildSeasonInfo(int $leagueId, int $teamId): array
    {
        $leagueDay = $this->leagueTime($leagueId);
        $leagueDay = $this->addKindOfMatch($leagueDay, $teamId);

        $teamTodayMatch = [];
        $leaguetableInfo = [];
        $todayIndex = $leagueDay['calendarInfo']['today'] ?? 0;
        if (isset($leagueDay['timeTable'][$todayIndex]['firsttime'])) {
            $teamTodayMatch = $this->teamTodayMatch($leagueDay, $leagueId, $teamId);
            $leaguetableInfo = $this->leagueTables()->getLeagueTable($leagueId);
            $leaguetableInfo = $this->leagueTableOrder($leaguetableInfo, $teamId);
        }

        return [
            'leagueDay'       => $leagueDay,
            'teamTodayMatch'  => $teamTodayMatch,
            'leaguetableInfo' => $leaguetableInfo,
        ];
    }

    public function buildRefreshManager(int $teamId, int $leagueId, int $matchId): array
    {
        $leaguetableInfo = $this->leagueTables()->getLeagueTable($leagueId);
        $leaguetableInfo = $this->leagueTableOrder($leaguetableInfo, $teamId);
        $leagueRank = $this->leagueRank($leaguetableInfo, $teamId);
        $knockoutRank = $this->knockouts()->knockoutRank($leagueId, $teamId);

        $matchInfo = (new MatchDetailService())->matchDetail($matchId, true);
        if ($matchInfo) {
            $teams = $this->teams();
            $matchInfo['Home']['teamStats'] = $teams->teamPower((int)($matchInfo['Home']['id'] ?? 0));
            $matchInfo['Away']['teamStats'] = $teams->teamPower((int)($matchInfo['Away']['id'] ?? 0));
        }

        return [
            'matchInfo'    => $matchInfo,
            'leagueRank'   => $leagueRank,
            'knockoutRank' => $knockoutRank,
        ];
    }

    private function resolveLeagueTable(int $teamId): array
    {
        $row = $this->leagueTables()->teamLeagueTable($teamId);
        if (!$row) {
            (new RegisterNewUserService())->ensureSubLeagueForTeam($teamId);
            $row = $this->leagueTables()->teamLeagueTable($teamId);
        }
        if (!$row) {
            throw new \RuntimeException('League table not found');
        }

        return $row;
    }

    private function leagueTime(int $leagueId): array
    {
        $rows = $this->matches()->find()
            ->select(['matchtime'])
            ->where(['Matches.league_id' => $leagueId])
            ->group(['matchtime'])
            ->orderBy(['matchtime' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $leagueDay = ['timeTable' => [], 'calendarInfo' => []];
        if ($rows === []) {
            $leagueDay['calendarInfo']['today'] = 0;
            return $leagueDay;
        }

        $serverTime = time();
        $dayIndexByDate = [];

        foreach ($rows as $row) {
            $matchTime = (int)$row['matchtime'];
            $dayKey = date('Y-m-d', $matchTime);

            if (!isset($dayIndexByDate[$dayKey])) {
                $dayIndex = count($leagueDay['timeTable']);
                $dayIndexByDate[$dayKey] = $dayIndex;
                $leagueDay['timeTable'][$dayIndex] = ['firsttime' => $matchTime];
            } else {
                $dayIndex = $dayIndexByDate[$dayKey];
                if (!isset($leagueDay['timeTable'][$dayIndex]['sectime'])) {
                    $leagueDay['timeTable'][$dayIndex]['sectime'] = $matchTime;
                }
            }

            $dayStart = mktime(0, 0, 0, (int)date('n', $matchTime), (int)date('j', $matchTime), (int)date('Y', $matchTime));
            $dayEnd = mktime(0, 0, 0, (int)date('n', $matchTime), (int)date('j', $matchTime) + 1, (int)date('Y', $matchTime));
            if ($dayStart <= $serverTime && $serverTime < $dayEnd) {
                $leagueDay['calendarInfo']['today'] = $dayIndex;
            }
        }

        if (!isset($leagueDay['calendarInfo']['today'])) {
            $leagueDay['calendarInfo']['today'] = count($leagueDay['timeTable']) - 1;
            foreach ($leagueDay['timeTable'] as $key => $value) {
                $firstTime = (int)$value['firsttime'];
                $dayEnd = mktime(0, 0, 0, (int)date('n', $firstTime), (int)date('j', $firstTime) + 1, (int)date('Y', $firstTime));
                if ($serverTime < $dayEnd) {
                    $leagueDay['calendarInfo']['today'] = $key;
                    break;
                }
            }
        }

        return $leagueDay;
    }

    private function addKindOfMatch(array $leagueDay, int $teamId): array
    {
        foreach ($leagueDay['timeTable'] as $key => $value) {
            $start = (int)$value['firsttime'];
            $dayStart = mktime(0, 0, 0, (int)date('n', $start), (int)date('j', $start), (int)date('Y', $start));
            $dayEnd = mktime(0, 0, 0, (int)date('n', $start), (int)date('j', $start) + 1, (int)date('Y', $start));

            $types = $this->matches()->allTeamMatchTypes($teamId, $dayStart, $dayEnd);
            $leagueDay['timeTable'][$key]['league'] = in_array('league', $types, true) || in_array('subleague', $types, true);
            $leagueDay['timeTable'][$key]['knockout'] = in_array('knockout', $types, true);
            $leagueDay['timeTable'][$key]['friendly'] = in_array('friendly', $types, true);
        }

        return $leagueDay;
    }

    private function teamTodayMatch(array $leagueDay, int $leagueId, int $teamId): array
    {
        $todayIndex = $leagueDay['calendarInfo']['today'] ?? 0;
        if (!isset($leagueDay['timeTable'][$todayIndex]['firsttime'])) {
            return [];
        }

        $todayMatchTime = (int)$leagueDay['timeTable'][$todayIndex]['firsttime'];
        $leagueStart = mktime(0, 0, 0, (int)date('n', $todayMatchTime), (int)date('j', $todayMatchTime), (int)date('Y', $todayMatchTime));
        $leagueEnd = mktime(0, 0, 0, (int)date('n', $todayMatchTime), (int)date('j', $todayMatchTime) + 1, (int)date('Y', $todayMatchTime));

        $now = time();
        $dayStart = mktime(0, 0, 0, (int)date('n', $now), (int)date('j', $now), (int)date('Y', $now));
        $dayEnd = mktime(0, 0, 0, (int)date('n', $now), (int)date('j', $now) + 1, (int)date('Y', $now));

        $knockoutIds = $this->knockouts()->getKnockoutMatchIds($leagueId);
        $matchIds = array_merge(
            $this->matches()->matchIdsInLeague($leagueId, $leagueStart, $leagueEnd),
            $this->matches()->matchIdsFromList($knockoutIds, $leagueStart, $leagueEnd),
            $this->matches()->friendlyMatchIds($teamId, $dayStart, $dayEnd)
        );

        return $this->matches()->matchInfo(array_values(array_unique($matchIds)));
    }

    private function filterTeamMatches(array $teamTodayMatch, int $teamId): array
    {
        $filtered = [];
        foreach ($teamTodayMatch as $row) {
            $match = $row['Match'] ?? [];
            $homeId = (int)($match['home_team_id'] ?? 0);
            $awayId = (int)($match['away_team_id'] ?? 0);
            if ($homeId !== $teamId && $awayId !== $teamId) {
                continue;
            }

            if ((int)($match['state'] ?? 0) === 1 && (int)($match['applytime'] ?? 0) > time()) {
                $row['Match']['goalshome'] = null;
                $row['Match']['goalsaway'] = null;
                $row['Match']['penaltieshome'] = null;
                $row['Match']['penaltiesaway'] = null;
                $row['Match']['endtype'] = null;
            }

            $filtered[] = $row;
        }

        return array_values($filtered);
    }

    private function leagueTableOrder(array $leaguetableInfo, int $teamId): array
    {
        foreach ($leaguetableInfo as $key => $leagueRow) {
            if ((int)($leagueRow['Team']['id'] ?? 0) === $teamId && (int)($leagueRow['Leaguetable']['play'] ?? 0) === 0) {
                if (isset($leaguetableInfo[7])) {
                    $temp = $leaguetableInfo[$key];
                    $leaguetableInfo[$key] = $leaguetableInfo[7];
                    $leaguetableInfo[7] = $temp;
                }
                break;
            }
        }

        return $leaguetableInfo;
    }

    private function leagueRank(array $leaguetableInfo, int $teamId): int
    {
        foreach ($leaguetableInfo as $key => $leagueRow) {
            if ((int)($leagueRow['Team']['id'] ?? 0) === $teamId) {
                return $key + 1;
            }
        }

        return 0;
    }

    private function leagueTables(): LeagueTablesTable
    {
        return TableRegistry::getTableLocator()->get('LeagueTables');
    }

    private function leagues(): LeaguesTable
    {
        return TableRegistry::getTableLocator()->get('Leagues');
    }

    private function matches(): MatchesTable
    {
        return TableRegistry::getTableLocator()->get('Matches');
    }

    private function knockouts(): KnockoutsTable
    {
        return TableRegistry::getTableLocator()->get('Knockouts');
    }

    private function teams(): TeamsTable
    {
        return TableRegistry::getTableLocator()->get('Teams');
    }
}
