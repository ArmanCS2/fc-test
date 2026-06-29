<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class LeagueTablesTable extends Table
{
    use LocatorAwareTrait;

    private const WINNER = [
        'play'    => 'play + 1',
        'win'     => 'win + 1',
        'points'  => 'points + 3',
        'revenue' => "CONCAT(COALESCE(revenue, ''), 'W')",
    ];

    private const LOSER = [
        'play'    => 'play + 1',
        'loss'    => 'loss + 1',
        'revenue' => "CONCAT(COALESCE(revenue, ''), 'L')",
    ];

    private const DRAWER = [
        'play'    => 'play + 1',
        'draw'    => 'draw + 1',
        'points'  => 'points + 1',
        'revenue' => "CONCAT(COALESCE(revenue, ''), 'D')",
    ];

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('league_tables');
        $this->belongsTo('Leagues', ['foreignKey' => 'league_id']);
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
    }

    public function teamLeagueTable(int $teamId): ?array
    {
        $row = $this->find()
            ->where(['LeagueTables.team_id' => $teamId])
            ->orderBy(['LeagueTables.id' => 'DESC'])
            ->contain(['Leagues'])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $league = $row['league'] ?? null;
        unset($row['league']);

        return [
            'Leaguetable' => $row,
            'League'      => $league,
        ];
    }

    public function getLeagueTable(int $leagueId): array
    {
        $rows = $this->find()
            ->where(['LeagueTables.league_id' => $leagueId])
            ->contain([
                'Teams' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['id', 'teamname', 'hasphoto']],
                ],
            ])
            ->orderBy([
                'LeagueTables.points' => 'DESC',
                'LeagueTables.win' => 'DESC',
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $team = $row['team'] ?? [];
            $user = $team['user'] ?? $team['users'] ?? [];
            unset($row['team']);
            $result[] = [
                'Leaguetable' => $row,
                'Team'        => [
                    'id'      => $team['id'] ?? null,
                    'user_id' => $team['user_id'] ?? null,
                    'User'    => $user,
                ],
            ];
        }

        return $result;
    }

    public function currentLeagueTable(int $teamId): ?array
    {
        $row = $this->find()
            ->where(['LeagueTables.team_id' => $teamId])
            ->orderBy(['LeagueTables.id' => 'DESC'])
            ->enableHydration(false)
            ->first();

        return $row ? ['Leaguetable' => $row] : null;
    }

    public function allTeamLeagueRows(int $teamId): array
    {
        $rows = $this->find()
            ->where(['LeagueTables.team_id' => $teamId])
            ->orderBy(['LeagueTables.id' => 'DESC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => ['Leaguetable' => $row], $rows);
    }

    public function whoIsLeagueWinner(array $match): void
    {
        $goalsHome = (int)$match['Match']['goalshome'];
        $goalsAway = (int)$match['Match']['goalsaway'];

        if ($goalsHome === $goalsAway) {
            $home = self::DRAWER;
            $away = self::DRAWER;
        } elseif ($goalsHome > $goalsAway) {
            $home = self::WINNER;
            $away = self::LOSER;
        } else {
            $home = self::LOSER;
            $away = self::WINNER;
        }

        $home['goalsfor'] = $this->query()->newExpr('goalsfor + ' . $goalsHome);
        $home['goalsagainst'] = $this->query()->newExpr('goalsagainst + ' . $goalsAway);
        $away['goalsfor'] = $this->query()->newExpr('goalsfor + ' . $goalsAway);
        $away['goalsagainst'] = $this->query()->newExpr('goalsagainst + ' . $goalsHome);

        $this->applyLeagueResultRow($home, (int)$match['Match']['league_id'], (int)$match['Match']['home_team_id']);
        $this->applyLeagueResultRow($away, (int)$match['Match']['league_id'], (int)$match['Match']['away_team_id']);
    }

    public function syncLeaguePlay(array $match): bool
    {
        $matchId = (int)$match['Match']['id'];
        $leagueId = (int)$match['Match']['league_id'];
        $teamIdHome = (int)$match['Match']['home_team_id'];
        $teamIdAway = (int)$match['Match']['away_team_id'];

        $homeRow = $this->find()
            ->select(['play'])
            ->where(['league_id' => $leagueId, 'team_id' => $teamIdHome])
            ->enableHydration(false)
            ->first();
        $awayRow = $this->find()
            ->select(['play'])
            ->where(['league_id' => $leagueId, 'team_id' => $teamIdAway])
            ->enableHydration(false)
            ->first();

        if (!$homeRow || !$awayRow) {
            return false;
        }

        $matchesTable = $this->fetchTable('Matches');
        $playedHome = $matchesTable->countLeagueMatchesPlayed($teamIdHome, $leagueId);
        $playedAway = $matchesTable->countLeagueMatchesPlayed($teamIdAway, $leagueId);

        if ($playedHome !== (int)$homeRow['play']) {
            $this->updateAll(['play' => $playedHome], ['league_id' => $leagueId, 'team_id' => $teamIdHome]);
            return false;
        }
        if ($playedAway !== (int)$awayRow['play']) {
            $this->updateAll(['play' => $playedAway], ['league_id' => $leagueId, 'team_id' => $teamIdAway]);
            return false;
        }

        return true;
    }

    private function applyLeagueResultRow(array $fields, int $leagueId, int $teamId): void
    {
        $sets = [];
        foreach ($fields as $column => $value) {
            if ($value instanceof \Cake\Database\Expression\QueryExpression) {
                $sets[$column] = $value;
            } elseif (is_string($value) && str_contains($value, '+')) {
                $sets[$column] = $this->query()->newExpr($value);
            } elseif (is_string($value) && str_starts_with($value, 'CONCAT')) {
                $sets[$column] = $this->query()->newExpr($value);
            } else {
                $sets[$column] = $value;
            }
        }

        $this->updateAll($sets, ['league_id' => $leagueId, 'team_id' => $teamId]);
    }

    public function calculateRanking(int $season): void
    {
        $time = time();
        $rows = $this->find()
            ->select(['LeagueTables.league_id'])
            ->contain([
                'Teams' => ['fields' => ['user_id']],
                'Leagues' => ['fields' => ['id', 'division']],
            ])
            ->where([
                'Leagues.season' => $season,
                'Leagues.type'   => 'league',
            ])
            ->orderBy([
                'Leagues.division' => 'ASC',
                'LeagueTables.points' => 'DESC',
                'LeagueTables.win' => 'DESC',
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $userRanking = [];
        foreach ($rows as $key => $row) {
            $team = $row['team'] ?? [];
            $league = $row['league'] ?? [];
            $userRanking[] = [
                'user_id'   => (int)($team['user_id'] ?? 0),
                'league_id' => (int)($league['id'] ?? $row['league_id'] ?? 0),
                'rank'      => $key + 1,
                'time'      => $time,
            ];
        }

        if ($userRanking !== []) {
            $rankingsTable = $this->fetchTable('UserRankings');
            $entities = $rankingsTable->newEntities($userRanking);
            $rankingsTable->saveMany($entities, ['checkRules' => false]);
        }

        $this->giveSeasonTrophies($userRanking, $time);
    }

    /**
     * @param list<array{user_id:int,league_id:int,rank:int,time:int}> $userRanking
     */
    private function giveSeasonTrophies(array $userRanking, int $time): void
    {
        $leagueIds = array_values(array_unique(array_map(fn(array $row) => (int)$row['league_id'], $userRanking)));
        if ($leagueIds === []) {
            return;
        }

        $trophies = [];
        $usersTable = $this->fetchTable('Users');
        $knockoutsTable = $this->fetchTable('Knockouts');

        foreach ($leagueIds as $index => $leagueId) {
            $topTeams = $this->find()
                ->select(['LeagueTables.league_id'])
                ->contain(['Teams' => ['fields' => ['user_id']]])
                ->where(['LeagueTables.league_id' => $leagueId])
                ->orderBy([
                    'LeagueTables.points' => 'DESC',
                    'LeagueTables.win' => 'DESC',
                ])
                ->limit(3)
                ->enableHydration(false)
                ->all()
                ->toList();

            if (count($topTeams) < 3) {
                continue;
            }

            $firstUserId = (int)($topTeams[0]['team']['user_id'] ?? 0);
            $secondUserId = (int)($topTeams[1]['team']['user_id'] ?? 0);
            $thirdUserId = (int)($topTeams[2]['team']['user_id'] ?? 0);

            $trophies[] = ['user_id' => $firstUserId, 'league_id' => $leagueId, 'trophy' => 'league_first_place', 'time' => $time];
            if ($index === 0) {
                $trophies[] = ['user_id' => $firstUserId, 'league_id' => $leagueId, 'trophy' => 'league_winner_of_winner', 'time' => $time];
                if ($firstUserId > 0) {
                    $usersTable->updateUserInfo(['user_id' => $firstUserId, 'awardscore' => 10]);
                }
            }
            $trophies[] = ['user_id' => $secondUserId, 'league_id' => $leagueId, 'trophy' => 'league_second_place', 'time' => $time];
            $trophies[] = ['user_id' => $thirdUserId, 'league_id' => $leagueId, 'trophy' => 'league_third_place', 'time' => $time];
        }

        $finalKnockouts = $knockoutsTable->find()
            ->where([
                'Knockouts.league_id IN' => $leagueIds,
                'Knockouts.knockout_id IS' => null,
            ])
            ->contain([
                'HomeMatches' => [
                    'Home' => ['fields' => ['user_id']],
                    'Away' => ['fields' => ['user_id']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($finalKnockouts as $row) {
            $homeMatch = $row['home_match'] ?? $row['home_matches'] ?? null;
            if (!$homeMatch) {
                continue;
            }

            $goalsHome = (int)($homeMatch['goalshome'] ?? 0);
            $goalsAway = (int)($homeMatch['goalsaway'] ?? 0);
            $penHome = (int)($homeMatch['penaltieshome'] ?? 0);
            $penAway = (int)($homeMatch['penaltiesaway'] ?? 0);

            if ($goalsHome > $goalsAway || $penHome > $penAway) {
                $userId = (int)($homeMatch['home']['user_id'] ?? 0);
            } else {
                $userId = (int)($homeMatch['away']['user_id'] ?? 0);
            }

            if ($userId <= 0) {
                continue;
            }

            $trophies[] = [
                'user_id'   => $userId,
                'league_id' => (int)$row['league_id'],
                'trophy'    => 'knockout',
                'time'      => $time,
            ];
            $usersTable->updateUserInfo(['user_id' => $userId, 'awardscore' => 15]);
        }

        if ($trophies !== []) {
            $trophiesTable = $this->fetchTable('UserTrophies');
            $entities = $trophiesTable->newEntities($trophies);
            $trophiesTable->saveMany($entities, ['checkRules' => false]);
        }
    }

    public function leagueFixer(): int
    {
        $season = (int)($this->fetchTable('Settings')->getSetting('season') ?? 0);
        $leagues = $this->fetchTable('Leagues')->find()
            ->select(['id', 'starttime'])
            ->where(['type' => 'league', 'season' => $season])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($leagues === []) {
            return 0;
        }

        $leagueIds = array_map(fn(array $row) => (int)$row['id'], $leagues);
        $leagueStartTime = (int)$leagues[0]['starttime'];
        $time = time();
        $howManyDayPass = (int)ceil(($time - $leagueStartTime) / (24 * 3600));
        $fridayCount = (int)floor($howManyDayPass / 7);
        $expectedPlay = $howManyDayPass * 2 - $fridayCount;

        $mismatchLeagueIds = $this->find()
            ->select(['league_id'])
            ->where([
                'league_id IN' => $leagueIds,
                'play !='      => $expectedPlay,
            ])
            ->groupBy(['league_id'])
            ->enableHydration(false)
            ->all()
            ->extract('league_id')
            ->map(fn($id) => (int)$id)
            ->toList();

        if ($mismatchLeagueIds === []) {
            return 0;
        }

        $this->updateAll([
            'play'         => 0,
            'win'          => 0,
            'draw'         => 0,
            'loss'         => 0,
            'goalsfor'     => 0,
            'goalsagainst' => 0,
            'points'       => 0,
            'revenue'      => null,
        ], ['league_id IN' => $mismatchLeagueIds]);

        foreach ($mismatchLeagueIds as $leagueId) {
            $this->recalculateLeagueStatsFromMatches($leagueId);
        }

        return count($mismatchLeagueIds);
    }

    private function recalculateLeagueStatsFromMatches(int $leagueId): void
    {
        $teamIds = $this->find()
            ->select(['team_id'])
            ->where(['league_id' => $leagueId])
            ->enableHydration(false)
            ->all()
            ->extract('team_id')
            ->map(fn($id) => (int)$id)
            ->toList();

        if ($teamIds === []) {
            return;
        }

        $matches = $this->fetchTable('Matches')->find()
            ->select(['league_id', 'home_team_id', 'away_team_id', 'goalshome', 'goalsaway'])
            ->where([
                'league_id' => $leagueId,
                'state'     => 2,
                'OR'        => [
                    ['home_team_id IN' => $teamIds],
                    ['away_team_id IN' => $teamIds],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($matches as $match) {
            $goalsHome = (int)$match['goalshome'];
            $goalsAway = (int)$match['goalsaway'];

            if ($goalsHome === $goalsAway) {
                $home = self::DRAWER;
                $away = self::DRAWER;
            } elseif ($goalsHome > $goalsAway) {
                $home = self::WINNER;
                $away = self::LOSER;
            } else {
                $home = self::LOSER;
                $away = self::WINNER;
            }

            $home['goalsfor'] = $this->query()->newExpr('goalsfor + ' . $goalsHome);
            $home['goalsagainst'] = $this->query()->newExpr('goalsagainst + ' . $goalsAway);
            $away['goalsfor'] = $this->query()->newExpr('goalsfor + ' . $goalsAway);
            $away['goalsagainst'] = $this->query()->newExpr('goalsagainst + ' . $goalsHome);

            $this->applyLeagueResultRow($home, $leagueId, (int)$match['home_team_id']);
            $this->applyLeagueResultRow($away, $leagueId, (int)$match['away_team_id']);
        }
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
