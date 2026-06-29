<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Service\BotService;
use App\Service\LocaleService;
use App\Service\RegisterNewUserService;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;

class LeaguesTable extends Table
{
    use LocatorAwareTrait;

    public const TIME_MARGIN = 300;

    public const WEATHER = ['sunny' => 50, 'cloudy' => 25, 'rainy' => 15, 'snowy' => 10];

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('leagues');
    
        $this->hasMany('LeagueTables', ['foreignKey' => 'league_id']);
        $this->hasMany('Matches', ['foreignKey' => 'league_id']);
        $this->hasMany('KnockoutLeagueIds', ['foreignKey' => 'league_id', 'className' => 'Knockouts']);
        $this->hasMany('UserRankings', ['foreignKey' => 'league_id']);
        $this->hasMany('UserTrophies', ['foreignKey' => 'league_id']);
    }

    public function seasonEndTime(int $season): ?int
    {
        $row = $this->find()
            ->select(['endtime'])
            ->where(['season' => $season, 'type' => 'league'])
            ->enableHydration(false)
            ->first();

        return $row ? (int)$row['endtime'] : null;
    }

    public function getDivision(int $leagueId): int
    {
        $row = $this->find()
            ->select(['division'])
            ->where(['id' => $leagueId])
            ->enableHydration(false)
            ->first();

        return (int)($row['division'] ?? 0);
    }

    /**
     * @return array<string, mixed>|int League data when $save=false; saved league id when $save=true
     */
    public function drawLeague(
        string $type,
        int $season,
        int $division,
        int $group,
        array $teamlist,
        bool $save = true,
        int $startTimeLeague = 0,
        int $endTimeLeague = 0
    ) {
        $time = $startTimeLeague;
        $data = [
            'League' => [
                'season'    => $season,
                'type'      => $type,
                'division'  => $division,
                'grp'       => $group,
                'starttime' => $startTimeLeague,
                'endtime'   => $endTimeLeague,
            ],
        ];

        foreach ($teamlist as $teamId) {
            $data['Leaguetable'][] = ['team_id' => (int)$teamId];
        }

        $weeks = $this->getMatches(count($teamlist), true);
        $baseTime = gmmktime(
            14,
            30,
            0,
            (int)gmdate('n', $time),
            (int)gmdate('j', $time),
            (int)gmdate('Y', $time)
        );

        $dayOffset = 0;
        $hourOffset = 0;
        $divisionTimeOffset = $type === 'subleague' ? 0 : (($division - 1) * self::TIME_MARGIN);
        $matchesData = [];

        foreach ($weeks as $matches) {
            $matchTime = $baseTime + ($dayOffset * 86400) + ($hourOffset * 14400);

            foreach ($matches as $match) {
                $homeId = (int)$teamlist[$match[0] - 1];
                $awayId = (int)$teamlist[$match[1] - 1];
                $matchesData[] = [
                    'home_team_id' => $homeId,
                    'away_team_id' => $awayId,
                    'weather'      => $this->randomWeight(self::WEATHER),
                    'season'       => $season,
                    'matchtype'    => $type,
                    'matchtime'    => $matchTime + $divisionTimeOffset,
                ];
            }

            if ((int)gmdate('N', $matchTime) === 5) {
                $dayOffset++;
                $hourOffset = 0;
                continue;
            }

            $hourOffset = 1 - $hourOffset;
            if ($hourOffset === 0) {
                $dayOffset++;
            }
        }

        $data['Match'] = $matchesData;

        if ($save) {
            $this->saveLeagueBundle($data);
            return (int)$data['League']['id'];
        }

        return $data;
    }

    public function getMatches(int $teamsCount, bool $twoLeg = true): array
    {
        if ($teamsCount === 14) {
            $schedule = (new \ReflectionClass(RegisterNewUserService::class))
                ->getConstant('SUBLEAGUE_SCHEDULE');
            return is_array($schedule) ? $schedule : [];
        }

        $leg1 = [];
        $leg2 = [];
        switch ($teamsCount) {
            case 1:
                break;
            case 2:
                $leg1 = [[[1, 2]]];
                $leg2 = [[[2, 1]]];
                break;
            default:
                Log::debug('getMatches unsupported team count: ' . $teamsCount);
                break;
        }

        return $twoLeg ? array_merge($leg1, $leg2) : $leg1;
    }

    public function getNextSeasonLeagueStructure(int $leftMatches, int $season, ?int $startTimeLeague = null, ?string $dbName = null): bool
    {
        $leagueResult = $this->find()
            ->where(['Leagues.season' => $season, 'Leagues.type' => 'league'])
            ->contain([
                'LeagueTables' => function ($q) {
                    return $q->orderBy([
                        'LeagueTables.points' => 'DESC',
                        'LeagueTables.win' => 'DESC',
                    ]);
                },
            ])
            ->orderBy(['Leagues.division' => 'ASC', 'Leagues.grp' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $teamIdInLeagueCount = 0;
        foreach ($leagueResult as $league) {
            $teamIdInLeagueCount += count($league['league_tables'] ?? $league['leaguetables'] ?? []);
        }

        if ($leftMatches !== 0 || $leagueResult === []) {
            Log::debug("getNextSeasonLeagueStructure skipped: leftMatches={$leftMatches} season={$season}");
            return false;
        }

        $teamsList = $this->getLeagueStructureTemplate($teamIdInLeagueCount)['teamList'];
        $leagueTopWinnerTeamsList = [];
        end($teamsList);
        $lastDivision = (int)key($teamsList);

        $currentDivision = -1;
        foreach ($leagueResult as $league) {
            if ($currentDivision !== (int)$league['division'] - 1) {
                $currentDivision = (int)$league['division'] - 1;
                $promotedPointer = 0;
                $relegatedPointer = 0;
            }
            $currentGroup = (int)$league['grp'] - 1;
            $currentRank = 0;
            foreach ($league['league_tables'] ?? $league['leaguetables'] ?? [] as $team) {
                $currentRank++;
                $teamId = (int)$team['team_id'];
                if ($currentRank === 1) {
                    $leagueTopWinnerTeamsList[] = $teamId;
                }
                if ($currentRank <= 2 && $currentDivision > 0) {
                    $teamsList[$currentDivision - 1][$promotedPointer][] = $teamId;
                    $promotedPointer++;
                    if ($promotedPointer >= (int)pow(2, $currentDivision - 1)) {
                        $promotedPointer = 0;
                    }
                } elseif ($currentRank >= 11 && $currentDivision < $lastDivision) {
                    $teamsList[$currentDivision + 1][$relegatedPointer][] = $teamId;
                    $relegatedPointer++;
                    if ($relegatedPointer >= (int)pow(2, $currentDivision + 1)) {
                        $relegatedPointer = 0;
                    }
                } else {
                    $teamsList[$currentDivision][$currentGroup][] = $teamId;
                }
            }
        }

        $teamsInLeague = $this->flattenTeamsList($teamsList);
        $teamsTable = $this->fetchTable('Teams');

        $botTeamIds = $teamsTable->find()
            ->select(['Teams.id'])
            ->matching('Users', fn($q) => $q->where(['Users.group_id' => 6]))
            ->where(['Teams.id IN' => $teamsInLeague])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();
        $botTeamIdMap = array_fill_keys($botTeamIds, true);

        $allActiveTeamNotBots = $teamsTable->find()
            ->select(['Teams.id'])
            ->matching('Users', fn($q) => $q->where([
                'Users.group_id <>' => 6,
                'Users.lastlogindate >' => time() - 28 * 24 * 3600,
            ]))
            ->where(['Teams.state' => 1])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();

        $newTeamRegisteredOrActive = array_values(array_diff($allActiveTeamNotBots, $teamsInLeague));

        if ($botTeamIds !== [] && $newTeamRegisteredOrActive !== []) {
            for ($division = $currentDivision; $division >= 0; $division--) {
                foreach ($teamsList[$division] as $key => $value) {
                    foreach ($value as $key2 => $teamId) {
                        if (isset($botTeamIdMap[$teamsList[$division][$key][$key2]])) {
                            $shifted = array_shift($newTeamRegisteredOrActive);
                            if ($shifted) {
                                $teamsList[$division][$key][$key2] = (int)$shifted;
                            } else {
                                break 3;
                            }
                        }
                    }
                }
            }
        }

        if ($newTeamRegisteredOrActive !== []) {
            for ($division = $currentDivision; true; $division++) {
                foreach ($teamsList[$division] as $group => $value1) {
                    if (count($teamsList[$division][$group]) < 14) {
                        for ($i = count($teamsList[$division][$group]); $i < 14; $i++) {
                            $shifted = array_shift($newTeamRegisteredOrActive);
                            if ($shifted) {
                                $teamsList[$division][$group][] = (int)$shifted;
                            } else {
                                break 3;
                            }
                        }
                    }
                }
            }
            $currentDivision = $division - 1;
        }

        $nextDivision = $currentDivision + 1;
        if (!isset($teamsList[$nextDivision])) {
            $teamsList[$nextDivision] = [];
        }
        if (!isset($teamsList[$currentDivision])) {
            Log::error('Invalid currentDivision in getNextSeasonLeagueStructure. currentDivision=' . $currentDivision);
            return false;
        }

        $extraTeams = $this->flattenTeamsList([$teamsList[$nextDivision] ?? []]);
        $lastDivisionTeams = $this->flattenTeamsList([$teamsList[$currentDivision] ?? []]);
        $lastDivisionTeamNeeded = (int)pow(2, $currentDivision) * 14;
        if ($lastDivisionTeamNeeded - count($lastDivisionTeams) >= count($extraTeams)) {
            $division = $currentDivision;
            $extraTeams = $this->flattenTeamsList([$teamsList[$division + 1] ?? []]);
            shuffle($extraTeams);
            foreach ($teamsList[$currentDivision] as $group => $value1) {
                if (count($value1) < 14) {
                    $teamNeeded = 14 - count($value1);
                    for ($j = 0; $j < $teamNeeded; $j++) {
                        $popped = array_shift($extraTeams);
                        if ($popped) {
                            $teamsList[$division][$group][] = (int)$popped;
                        } else {
                            break 2;
                        }
                    }
                }
            }
            foreach ($teamsList[$division + 1] as $keyTeamlist => $valueTeamlist) {
                $teamsList[$division + 1][$keyTeamlist] = [];
            }
        }

        $teamsInLeague = $this->flattenTeamsList($teamsList);
        $inactiveUsers = $teamsTable->find()
            ->select(['Teams.id'])
            ->matching('Users', fn($q) => $q->where([
                'Users.group_id <>' => 6,
                'Users.lastlogindate <' => time() - 28 * 24 * 3600,
            ]))
            ->where(['Teams.id IN' => $teamsInLeague])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();

        $howmanyBotNeed = 0;
        foreach ($teamsList as $division => $val) {
            foreach ($val as $group => $value1) {
                foreach ($value1 as $team => $teamId) {
                    if (in_array((int)$teamId, $inactiveUsers, true)) {
                        $howmanyBotNeed++;
                        unset($teamsList[$division][$group][$team]);
                    }
                }
            }
        }

        for ($division = $currentDivision; $division <= $currentDivision + 1; $division++) {
            foreach ($teamsList[$division] as $group => $value1) {
                $howmanyBotNeed += 14 - count($teamsList[$division][$group]);
            }
        }

        $existingBotIds = $teamsTable->find()
            ->select(['Teams.id'])
            ->matching('Users', fn($q) => $q->where(['Users.group_id' => 6]))
            ->where(['Teams.id NOT IN' => $teamsInLeague ?: [0]])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();

        $botCount = count($existingBotIds);
        $numBotNeedToCreate = max(0, $howmanyBotNeed - $botCount);
        $botIds = $howmanyBotNeed > 0 ? $existingBotIds : [];

        if ($numBotNeedToCreate > 0) {
            (new BotService())->creator($numBotNeedToCreate, 0, $dbName);
            $createdBotIds = $teamsTable->find()
                ->select(['Teams.id'])
                ->matching('Users', fn($q) => $q->where(['Users.group_id' => 6]))
                ->where(['Teams.id NOT IN' => array_merge($teamsInLeague, $botIds ?: [0])])
                ->enableHydration(false)
                ->all()
                ->extract('id')
                ->map(fn($id) => (int)$id)
                ->toList();
            $botIds = array_merge($botIds, $createdBotIds);
        }

        $usersaw = false;
        for ($division = $currentDivision + 1; $division >= 0; $division--) {
            $teamsInDiv = $this->flattenTeamsList([$teamsList[$division] ?? []]);
            if ($usersaw || $teamsInDiv !== []) {
                $usersaw = true;
                foreach ($teamsList[$division] as $group => $value1) {
                    for ($k = 0; $k < 14; $k++) {
                        if (!isset($teamsList[$division][$group][$k])) {
                            $teamsList[$division][$group][$k] = array_shift($botIds);
                        }
                    }
                }
            }
        }

        foreach ($teamsList as $divisionKey => $groups) {
            foreach ($groups as $groupKey => $group) {
                if (count($group) !== 14) {
                    unset($teamsList[$divisionKey][$groupKey]);
                }
            }
        }
        foreach ($teamsList as $division => $val) {
            if ($this->flattenTeamsList([$val]) === []) {
                unset($teamsList[$division]);
            }
        }

        $startTimeLeague = $startTimeLeague ?? time();
        $endTimeLeague = $startTimeLeague + (14 * 24 * 3600) - 60;
        $data = [];
        foreach ($teamsList as $division => $groupsInDivision) {
            foreach ($groupsInDivision as $group => $teamIdsInGroup) {
                $data[] = $this->drawLeague('league', $season + 1, $division + 1, $group + 1, array_values($teamIdsInGroup), false, $startTimeLeague, $endTimeLeague);
            }
        }

        $winnerUserIds = $teamsTable->find()
            ->select(['id', 'user_id'])
            ->where(['id IN' => $leagueTopWinnerTeamsList ?: [0]])
            ->enableHydration(false)
            ->all()
            ->combine('id', 'user_id')
            ->toArray();

        $userSponsors = [];
        if ($winnerUserIds !== []) {
            $userSponsors = $this->fetchTable('UserSponsors')->find()
                ->where([
                    'user_id IN' => array_values($winnerUserIds),
                    'sponsor_id' => 4,
                ])
                ->enableHydration(false)
                ->all()
                ->toList();
        }

        $connection = $this->getConnection();
        $connection->begin();
        try {
            $this->fetchTable('Settings')->setSetting('season', $season + 1);
            $this->saveLeagueBundles($data);
            $this->fetchTable('Knockouts')->createFirstLevelKnockoutAll($season + 1);

            foreach ($userSponsors as $userSponsor) {
                $userId = (int)$userSponsor['user_id'];
                $description = LocaleService::withUserLanguage($userId, function () {
                    return __('Sponsor award for winner of league');
                });
                $this->fetchTable('Users')->updateUserInfo([
                    'user_id'     => $userId,
                    'service'     => 'sponsor_reward',
                    'description' => $description,
                    'diamond'     => 25,
                ]);
            }

            $connection->commit();
            return true;
        } catch (\Throwable $e) {
            $connection->rollback();
            Log::error('getNextSeasonLeagueStructure rollback season=' . $season . ' message=' . $e->getMessage());
            return false;
        }
    }

    /**
     * @return array{teamList: array<int, array<int, list<int>>>}
     */
    private function getLeagueStructureTemplate(int $teamIdInLeagueCount): array
    {
        $eligibleTeamCount = (int)$this->fetchTable('Teams')->find()
            ->matching('Users', fn($q) => $q->where([
                'Users.group_id <>' => 6,
                'Users.lastlogindate >' => time() - 28 * 24 * 3600,
            ]))
            ->where(['Teams.state' => 1])
            ->count();

        $baseTeamCount = max($eligibleTeamCount, $teamIdInLeagueCount);
        $totalDivisions = 1;
        while (((int)pow(2, $totalDivisions) - 1) * 14 < $baseTeamCount) {
            $totalDivisions++;
        }

        $teams = [];
        for ($division = 0; $division < $totalDivisions + 1; $division++) {
            $teams[$division] = [];
            for ($group = 0; $group < (int)pow(2, $division); $group++) {
                $teams[$division][$group] = [];
            }
        }

        return ['teamList' => $teams];
    }

    /**
     * @param list<array<string, mixed>> $bundles
     */
    public function saveLeagueBundles(array $bundles): void
    {
        foreach ($bundles as $bundle) {
            $this->saveLeagueBundle($bundle);
        }
    }

    /**
     * @param array<string, mixed> $bundle
     */
    private function saveLeagueBundle(array $bundle): void
    {
        $leagueTables = $this->fetchTable('LeagueTables');
        $matches = $this->fetchTable('Matches');

        $league = $this->newEntity($bundle['League'], ['validate' => false]);
        $this->saveOrFail($league, ['checkRules' => false]);
        $leagueId = (int)$league->get('id');
        $bundle['League']['id'] = $leagueId;

        foreach ($bundle['Leaguetable'] as $lt) {
            $row = $leagueTables->newEntity([
                'league_id' => $leagueId,
                'team_id'   => (int)$lt['team_id'],
            ], ['validate' => false]);
            $leagueTables->saveOrFail($row, ['checkRules' => false]);
        }

        foreach ($bundle['Match'] as $matchData) {
            $match = $matches->newEntity(array_merge($matchData, [
                'league_id'  => $leagueId,
                'stadium_id' => 1,
                'state'      => 0,
            ]), ['validate' => false]);
            $matches->saveOrFail($match, ['checkRules' => false]);
        }
    }

    /**
     * @param array<int, array<int, list<int>>> $teamsList
     * @return list<int>
     */
    private function flattenTeamsList(array $teamsList): array
    {
        $flat = [];
        foreach ($teamsList as $groups) {
            foreach ($groups as $group) {
                foreach ($group as $teamId) {
                    if ($teamId) {
                        $flat[] = (int)$teamId;
                    }
                }
            }
        }

        return $flat;
    }

    private function randomWeight(array $weights): string
    {
        $total = array_sum($weights);
        $rand = random_int(1, max(1, $total));
        $running = 0;
        foreach ($weights as $key => $weight) {
            $running += (int)$weight;
            if ($rand <= $running) {
                return (string)$key;
            }
        }

        return (string)array_key_first($weights);
    }

    /**
     * @return list<int>
     */
    public function leagueIdFinder(int $season): array
    {
        return $this->find('list', [
                'keyField' => 'id',
                'valueField' => 'id',
            ])
            ->where(['season' => $season])
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function deleteLeague(int $season, bool $updateSetting = false): bool
    {
        $leagueIds = $this->leagueIdFinder($season);
        if ($leagueIds === []) {
            return false;
        }

        $matchesTable = $this->fetchTable('Matches');
        $matchIds = $matchesTable->find('list', [
                'keyField' => 'id',
                'valueField' => 'id',
            ])
            ->where([
                'season' => $season,
                'applytime <' => time() - 30 * 24 * 3600,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($matchIds === []) {
            return false;
        }

        $conn = $this->getConnection();
        $conn->begin();
        try {
            $this->fetchTable('LeagueTables')->deleteAll(['league_id IN' => $leagueIds]);
            $this->fetchTable('Knockouts')->deleteAll(['league_id IN' => $leagueIds]);
            $this->deleteMatchRows($matchIds);
            $matchesTable->deleteAll(['id IN' => $matchIds]);
            $this->deleteAll(['id IN' => $leagueIds]);

            if ($updateSetting) {
                $this->fetchTable('Settings')->setSetting('season', $season - 1);
            }

            $conn->commit();

            return true;
        } catch (\Throwable $e) {
            $conn->rollback();
            Log::error('deleteLeague: ' . $e->getMessage());

            return false;
        }
    }

    public function rollbackSeasonStructure(int $season, int $prevSeason): bool
    {
        $leagueIds = $this->leagueIdFinder($season);
        $matchesTable = $this->fetchTable('Matches');
        $matchIds = $matchesTable->find('list', [
                'keyField' => 'id',
                'valueField' => 'id',
            ])
            ->where(['season' => $season])
            ->enableHydration(false)
            ->all()
            ->toList();

        $conn = $this->getConnection();
        $conn->begin();
        try {
            $knockoutsTable = $this->fetchTable('Knockouts');
            if ($matchIds !== []) {
                $knockoutsTable->deleteAll([
                    'OR' => [
                        ['home_match_id IN' => $matchIds],
                        ['away_match_id IN' => $matchIds],
                    ],
                ]);
            }
            if ($leagueIds !== []) {
                $knockoutsTable->deleteAll(['league_id IN' => $leagueIds]);
            }

            if ($matchIds !== []) {
                $this->deleteMatchRows($matchIds);
                $matchesTable->deleteAll(['id IN' => $matchIds]);
            }

            if ($leagueIds !== []) {
                $this->fetchTable('LeagueTables')->deleteAll(['league_id IN' => $leagueIds]);
                $this->deleteAll(['id IN' => $leagueIds]);
            }

            $this->fetchTable('Settings')->setSetting('season', $prevSeason);
            $conn->commit();

            return true;
        } catch (\Throwable $e) {
            $conn->rollback();
            Log::error('rollbackSeasonStructure: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * @param list<int> $matchIds
     */
    private function deleteMatchRows(array $matchIds): void
    {
        $this->fetchTable('MatchStops')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('MatchSubstitutes')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('MatchTeamStrategies')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('MatchActions')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('MatchEvents')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('MatchUserPlayerPlaces')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('UserPlayerAfterMatchConditions')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('UserPlayerCards')->deleteAll(['match_id IN' => $matchIds]);
        $this->fetchTable('FriendlyMatches')->deleteAll(['match_id IN' => $matchIds]);
    }

    public function createLeagueStructure(?int $startTimeLeague = null): void
    {
        $startTimeLeague = $startTimeLeague ?? time();
        $endTimeLeague = $startTimeLeague + (14 * 24 * 3600) - 60;
        $teamsList = $this->getLeagueStructureTemplate(0)['teamList'];

        $teamRows = $this->fetchTable('Teams')->find()
            ->select(['Teams.id'])
            ->matching('Users', fn($q) => $q->where(['Users.group_id <>' => 6]))
            ->where(['Teams.state' => 1])
            ->orderBy(['Users.lastlogindate' => 'DESC'])
            ->limit(42)
            ->enableHydration(false)
            ->all()
            ->toList();

        $currentDivision = 0;
        $currentGroup = 0;
        foreach ($teamRows as $team) {
            $teamId = (int)$team['id'];
            $teamsList[$currentDivision][$currentGroup][] = $teamId;
            if (count($teamsList[$currentDivision][$currentGroup]) === 14) {
                if (!isset($teamsList[$currentDivision][$currentGroup + 1])) {
                    $currentDivision++;
                    $currentGroup = 0;
                } else {
                    $currentGroup++;
                }
            }
        }

        foreach ($teamsList as $division => $groups) {
            foreach ($groups as $group => $teamIds) {
                if ($teamIds === []) {
                    continue;
                }
                $this->drawLeague(
                    'league',
                    1,
                    $division + 1,
                    $group + 1,
                    array_values($teamIds),
                    true,
                    $startTimeLeague,
                    $endTimeLeague
                );
            }
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function showLeagueStructureForSeason(int $season): array
    {
        $rows = $this->find()
            ->where(['season' => $season])
            ->contain([
                'LeagueTables' => function ($q) {
                    return $q->orderBy([
                        'LeagueTables.points' => 'DESC',
                        'LeagueTables.win' => 'DESC',
                    ]);
                },
                'KnockoutLeagueIds',
            ])
            ->orderBy(['division' => 'ASC', 'grp' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $league = $row;
            unset($league['league_tables'], $league['knockout_league_ids']);

            $leagueTables = [];
            foreach ($row['league_tables'] ?? [] as $lt) {
                $leagueTables[] = ['Leaguetable' => $lt];
            }

            $knockouts = [];
            foreach ($row['knockout_league_ids'] ?? [] as $ko) {
                $knockouts[] = ['Knockout' => $ko];
            }

            $result[] = [
                'League'     => $league,
                'Leaguetable' => $leagueTables,
                'Knockout'   => $knockouts,
            ];
        }

        return $result;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('season');
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('division');
        $validator->allowEmptyString('grp');
        $validator->allowEmptyString('starttime');
        $validator->allowEmptyString('endtime');

        return $validator;
    }

    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        return $rules;
}
}
