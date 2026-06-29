<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;

use App\Model\Entity\MatchRecord;

class MatchesTable extends Table
{
    use LocatorAwareTrait;
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('matches');
        $this->setEntityClass(MatchRecord::class);

        // Associations from CakePHP 2
        $this->belongsTo('Home', ['foreignKey' => 'home_team_id', 'className' => 'Teams']);
        $this->belongsTo('Away', ['foreignKey' => 'away_team_id', 'className' => 'Teams']);
        $this->belongsTo('Leagues', ['foreignKey' => 'league_id']);
        $this->belongsTo('Stadia', ['foreignKey' => 'stadium_id']);
        $this->hasMany('MatchActions', ['foreignKey' => 'match_id']);
        $this->hasMany('MatchSubstitutes', ['foreignKey' => 'match_id']);
        $this->hasMany('UserPlayerAfterMatchConditions', ['foreignKey' => 'match_id']);
        $this->hasMany('MatchEvents', ['foreignKey' => 'match_id']);
        $this->hasMany('UserPlayerCards', ['foreignKey' => 'match_id']);
        $this->hasMany('MatchStops', ['foreignKey' => 'match_id']);
        $this->hasMany('MatchUserPlayerPlaces', ['foreignKey' => 'match_id']);
        $this->hasMany('MatchTeamStrategies', ['foreignKey' => 'match_id']);
        $this->hasMany('FriendlyMatches', ['foreignKey' => 'match_id']);
        $this->hasMany('KnockoutHomes', ['foreignKey' => 'home_match_id', 'className' => 'Knockouts']);
        $this->hasMany('KnockoutAways', ['foreignKey' => 'away_match_id', 'className' => 'Knockouts']);
    }

    public function teamMatchSummary(int $teamId, int $startTime = 0, int $endTime = 0, ?int $season = null): array
    {
        $conditions = [
            'OR' => [
                ['home_team_id' => $teamId],
                ['away_team_id' => $teamId],
            ],
            'Matches.state IN' => [0, 1],
        ];

        if ($season !== null) {
            $conditions['Matches.season'] = $season;
        } else {
            $conditions['Matches.matchtime >='] = $startTime;
            $conditions['Matches.matchtime <='] = $endTime;
        }

        $rows = $this->find()
            ->select([
                'id', 'matchtype', 'matchtime', 'goalshome', 'goalsaway', 'state',
            ])
            ->where($conditions)
            ->contain([
                'Home' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['id', 'teamname']],
                ],
                'Away' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['id', 'teamname']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        return $this->formatMatchRows($rows);
    }

    public function matchIdsInLeague(int $leagueId, int $startTime, int $endTime): array
    {
        return $this->find()
            ->select(['id'])
            ->where([
                'league_id'    => $leagueId,
                'matchtime >=' => $startTime,
                'matchtime <=' => $endTime,
            ])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();
    }

    public function matchIdsFromList(array $matchIds, int $startTime, int $endTime): array
    {
        if ($matchIds === []) {
            return [];
        }

        return $this->find()
            ->select(['id'])
            ->where([
                'id IN'        => $matchIds,
                'matchtime >=' => $startTime,
                'matchtime <=' => $endTime,
            ])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();
    }

    public function friendlyMatchIds(int $teamId, int $startTime, int $endTime): array
    {
        return $this->find()
            ->select(['id'])
            ->where([
                'matchtype'    => 'friendly',
                'matchtime >=' => $startTime,
                'matchtime <=' => $endTime,
                'OR'           => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();
    }

    public function allTeamMatchTypes(int $teamId, int $startTime, int $endTime): array
    {
        return $this->find()
            ->select(['matchtype'])
            ->where([
                'OR'           => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
                'matchtime >=' => $startTime,
                'matchtime <=' => $endTime,
            ])
            ->enableHydration(false)
            ->all()
            ->extract('matchtype')
            ->toList();
    }

    public function matchInfo(array $matchIds): array
    {
        if ($matchIds === []) {
            return [];
        }

        $rows = $this->find()
            ->where(['Matches.id IN' => $matchIds])
            ->contain([
                'MatchEvents' => [
                    'UserPlayers' => ['fields' => ['name']],
                ],
                'Home' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['id', 'teamname', 'hasphoto']],
                ],
                'Away' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['id', 'teamname', 'hasphoto']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $events = [];
            foreach ($row['match_events'] ?? [] as $event) {
                $player = $event['user_player'] ?? $event['userplayer'] ?? null;
                unset($event['user_player'], $event['userplayer']);
                if ($player) {
                    $event['Userplayer'] = $player;
                }
                $events[] = $event;
            }

            $home = $row['home'] ?? [];
            $away = $row['away'] ?? [];
            unset($row['home'], $row['away'], $row['match_events']);

            $homeUser = $home['user'] ?? $home['users'] ?? [];
            $awayUser = $away['user'] ?? $away['users'] ?? [];
            unset($home['user'], $home['users'], $away['user'], $away['users']);

            $result[] = [
                'Match'      => $row,
                'Matchevent' => $events,
                'Home'       => array_merge($home, ['User' => $homeUser]),
                'Away'       => array_merge($away, ['User' => $awayUser]),
            ];
        }

        return $result;
    }

    private function formatMatchRows(array $rows): array
    {
        $result = [];
        foreach ($rows as $row) {
            $homeUser = $row['home']['users'] ?? $row['home']['user'] ?? [];
            $awayUser = $row['away']['users'] ?? $row['away']['user'] ?? [];
            $result[] = [
                'Match' => [
                    'id'        => $row['id'],
                    'matchtype' => $row['matchtype'],
                    'matchtime' => $row['matchtime'],
                    'goalshome' => $row['goalshome'],
                    'goalsaway' => $row['goalsaway'],
                    'state'     => $row['state'],
                ],
                'Home' => [
                    'id'      => $row['home']['id'] ?? null,
                    'user_id' => $row['home']['user_id'] ?? null,
                    'User'    => [
                        'id'       => $homeUser['id'] ?? null,
                        'teamname' => $homeUser['teamname'] ?? null,
                    ],
                ],
                'Away' => [
                    'id'      => $row['away']['id'] ?? null,
                    'user_id' => $row['away']['user_id'] ?? null,
                    'User'    => [
                        'id'       => $awayUser['id'] ?? null,
                        'teamname' => $awayUser['teamname'] ?? null,
                    ],
                ],
            ];
        }

        return $result;
    }

    public function unsetFutureMatchResults(int $teamId): void
    {
        $time = time();
        $todayM = (int)date('n', $time);
        $todayD = (int)date('j', $time);
        $todayY = (int)date('Y', $time);
        $endOfToday = mktime(0, 0, 0, $todayM, $todayD + 1, $todayY) + 1;
        $engineTime = ($endOfToday - 6 * 3600 < $time) ? $endOfToday : $endOfToday - 6 * 3600;

        $matchIds = $this->find()
            ->select(['id'])
            ->where([
                'matchtime >=' => $time,
                'matchtime <=' => $engineTime,
                'state <>'     => 0,
                'OR'           => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->toList();

        if ($matchIds === []) {
            return;
        }

        $conn = $this->getConnection();
        $conn->begin();
        try {
            $this->updateAll([
                'homespectator'   => 0,
                'awayspectator'   => 0,
                'homekeepball'    => 0,
                'awaykeepball'    => 0,
                'goalshome'       => null,
                'goalsaway'       => null,
                'endtype'         => null,
                'penaltieshome'   => null,
                'penaltiesaway'   => null,
                'applytime'       => null,
                'state'           => 0,
            ], ['id IN' => $matchIds]);

            $this->MatchActions->deleteAll(['match_id IN' => $matchIds]);
            $this->MatchEvents->deleteAll(['match_id IN' => $matchIds]);
            $this->MatchStops->deleteAll(['match_id IN' => $matchIds]);
            $this->UserPlayerCards->deleteAll(['match_id IN' => $matchIds]);

            $conn->commit();
        } catch (\Throwable $e) {
            $conn->rollback();
        }
    }

    public function createNewMatch(array $options)
    {
        $defaults = [
            'season'       => null,
            'league_id'    => null,
            'homekeepball' => 0,
            'awaykeepball' => 0,
            'goalshome'    => null,
            'goalsaway'    => null,
            'endtype'      => null,
            'weather'      => 'sunny',
            'applytime'    => null,
            'matchType'    => 'league',
            'state'        => 0,
        ];
        $options = array_merge($defaults, $options);

        $entity = $this->newEntity([
            'home_team_id' => (int)$options['home_team_id'],
            'away_team_id' => (int)$options['away_team_id'],
            'league_id'    => $options['league_id'],
            'season'       => $options['season'],
            'weather'      => $options['weather'],
            'homekeepball' => $options['homekeepball'],
            'awaykeepball' => $options['awaykeepball'],
            'goalshome'    => $options['goalshome'],
            'goalsaway'    => $options['goalsaway'],
            'matchtype'    => $options['matchType'],
            'endtype'      => $options['endtype'],
            'matchtime'    => (int)$options['matchTime'],
            'applytime'    => $options['applytime'],
            'stadium_id'   => 1,
            'state'        => (int)$options['state'],
        ]);

        if (!$this->save($entity)) {
            return null;
        }

        return (int)$entity->get('id');
    }

    public function leftMatches(int $season, int $limit = 100): array
    {
        return $this->find()
            ->select(['id', 'state', 'season', 'matchtype', 'matchtime'])
            ->where([
                'state <' => 2,
                'season'  => $season,
                'matchtype IN' => ['league', 'knockout'],
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function countLeagueMatchesPlayed(int $teamId, int $leagueId): int
    {
        return $this->find()
            ->where([
                'OR' => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
                'matchtype IN' => ['league', 'subleague'],
                'league_id'    => $leagueId,
                'state'        => 2,
            ])
            ->count();
    }

    public function findFreeTime(int $teamId, int $secondTeamId): ?int
    {
        $slots = [
            ['hour' => 9, 'minute' => 30],
            ['hour' => 13, 'minute' => 30],
            ['hour' => 17, 'minute' => 30],
        ];

        for ($day = 1; $day <= 7; $day++) {
            foreach ($slots as $slot) {
                $checkTime = gmmktime(
                    $slot['hour'],
                    $slot['minute'],
                    0,
                    (int)gmdate('m'),
                    (int)gmdate('d') + $day,
                    (int)gmdate('Y')
                );

                $busy = $this->find()
                    ->where([
                        'matchtime'  => $checkTime,
                        'state IN'   => [0, 1],
                        'matchtype IN' => ['friendly', 'league', 'subleague', 'knockout'],
                        'OR'         => [
                            ['home_team_id' => $teamId],
                            ['away_team_id' => $teamId],
                            ['home_team_id' => $secondTeamId],
                            ['away_team_id' => $secondTeamId],
                        ],
                    ])
                    ->count();

                if ($busy === 0) {
                    return $checkTime;
                }
            }
        }

        return null;
    }

    public function tutorialMatchId(int $teamId): ?int
    {
        $row = $this->find()
            ->select(['id'])
            ->where(['home_team_id' => $teamId, 'matchtype' => 'tutorial'])
            ->enableHydration(false)
            ->first();

        return $row ? (int)$row['id'] : null;
    }

    public function getRecentMatches(int $teamId, int $start, int $length): array
    {
        $rows = $this->find()
            ->where([
                'OR' => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
            ])
            ->contain([
                'Home' => ['fields' => ['id'], 'Users' => ['fields' => ['teamname']]],
                'Away' => ['fields' => ['id'], 'Users' => ['fields' => ['teamname']]],
            ])
            ->orderBy(['Matches.id' => 'DESC'])
            ->offset($start)
            ->limit($length)
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $home = $row['home'] ?? [];
            $away = $row['away'] ?? [];
            unset($row['home'], $row['away']);
            $homeUser = $home['user'] ?? $home['users'] ?? [];
            $awayUser = $away['user'] ?? $away['users'] ?? [];
            $result[] = [
                'Match' => $row,
                'Home'  => ['id' => $home['id'] ?? null, 'User' => ['teamname' => $homeUser['teamname'] ?? null]],
                'Away'  => ['id' => $away['id'] ?? null, 'User' => ['teamname' => $awayUser['teamname'] ?? null]],
            ];
        }

        return $result;
    }

    public function matchInfoSimple(int $matchId, int $marginTime): ?array
    {
        $row = $this->find()
            ->where([
                'id' => $matchId,
                'matchtime <' => time() + $marginTime,
            ])
            ->enableHydration(false)
            ->first();

        return $row ? ['Match' => $row] : null;
    }

    public function findReadyMatches(int $limit = 50, bool $doFutureMatch = true): array
    {
        $time = time();
        $engineTime = $time;

        if ($doFutureMatch) {
            $todayM = (int)date('m', $time);
            $todayD = (int)date('j', $time);
            $todayY = (int)date('Y', $time);
            $endOfToday = mktime(0, 0, 0, $todayM, $todayD + 1, $todayY);

            $matchTimes = [
                gmmktime(9, 30, 0, $todayM, $todayD, $todayY),
                gmmktime(13, 30, 0, $todayM, $todayD, $todayY),
                gmmktime(14, 30, 0, $todayM, $todayD, $todayY),
                gmmktime(16, 30, 0, $todayM, $todayD, $todayY),
                gmmktime(17, 30, 0, $todayM, $todayD, $todayY),
                gmmktime(18, 30, 0, $todayM, $todayD, $todayY),
            ];

            $engineTime = $endOfToday;
            foreach ($matchTimes as $matchTime) {
                if ($time < $matchTime) {
                    $engineTime = $matchTime;
                    break;
                }
            }
        }

        $rows = $this->find()
            ->select(['id', 'useraction', 'home_team_id', 'away_team_id', 'matchtime'])
            ->where(['state' => 0, 'matchtime <=' => $engineTime + 1200])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => ['Match' => $row], $rows);
    }

    public function findCompletedMatches(int $limit = 50, ?int $matchId = null, ?int $teamId = null): array
    {
        $conditions = ['Matches.state' => 1, 'Matches.applytime <=' => time()];
        if ($matchId) {
            $conditions['Matches.id'] = $matchId;
        }
        if ($teamId) {
            $conditions['OR'] = [
                ['Matches.home_team_id' => $teamId],
                ['Matches.away_team_id' => $teamId],
            ];
        }

        $rows = $this->find()
            ->where($conditions)
            ->contain([
                'MatchEvents',
                'Home' => [
                    'fields' => ['id', 'user_id', 'fanhappiness', 'fanclub'],
                    'Users' => [
                        'fields' => ['id', 'group_id', 'score', 'weeklyscore', 'awardscore', 'language'],
                        'UserBuildings' => [
                            'UserStadiums' => [
                                'Stadiums'    => ['fields' => ['ticket_price', 'capacity']],
                                'Restaurants' => ['fields' => ['income']],
                                'Seats'       => ['fields' => ['number']],
                                'Museums'     => ['fields' => ['income']],
                                'Parkings'    => ['fields' => ['income']],
                            ],
                            'Transports' => ['fields' => ['capacity']],
                        ],
                    ],
                ],
                'Away' => [
                    'fields' => ['id', 'user_id', 'fanhappiness', 'fanclub'],
                    'Users' => ['fields' => ['id', 'group_id', 'score', 'weeklyscore', 'awardscore', 'language']],
                ],
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(function (array $row) {
            $home = $row['home'] ?? [];
            $away = $row['away'] ?? [];
            $events = $row['match_events'] ?? [];
            unset($row['home'], $row['away'], $row['match_events']);

            $wrapTeam = static function (array $team): array {
                if ($team === []) {
                    return [];
                }
                $user = $team['user'] ?? $team['users'] ?? [];
                unset($team['user'], $team['users']);

                if (isset($user['user_building']) || isset($user['user_buildings'])) {
                    $ub = $user['user_building'] ?? $user['user_buildings'] ?? [];
                    unset($user['user_building'], $user['user_buildings']);
                    $user['Userbuilding'] = self::wrapUserBuildingForApply($ub);
                }

                return array_merge($team, ['User' => $user]);
            };

            return [
                'Match'      => $row,
                'Matchevent' => $events,
                'Home'       => $wrapTeam($home),
                'Away'       => $wrapTeam($away),
            ];
        }, $rows);
    }

    private static function wrapUserBuildingForApply(array $userBuilding): array
    {
        if ($userBuilding === []) {
            return [];
        }

        $userStadium = $userBuilding['user_stadium'] ?? $userBuilding['userstadiums'] ?? $userBuilding['userstadium'] ?? [];
        unset($userBuilding['user_stadium'], $userBuilding['userstadiums'], $userBuilding['userstadium']);

        $transport = $userBuilding['transport'] ?? $userBuilding['transports'] ?? null;
        unset($userBuilding['transport'], $userBuilding['transports']);

        $stadiumWrap = [];
        if ($userStadium !== []) {
            $stadiumWrap = [
                'Stadium'    => $userStadium['stadium'] ?? $userStadium['stadiums'] ?? $userStadium['stadia'] ?? [],
                'Seat'       => $userStadium['seat'] ?? $userStadium['seats'] ?? [],
                'Restaurant' => $userStadium['restaurant'] ?? $userStadium['restaurants'] ?? [],
                'Museum'     => $userStadium['museum'] ?? $userStadium['museums'] ?? [],
                'Parking'    => $userStadium['parking'] ?? $userStadium['parkings'] ?? [],
            ];
        }

        return [
            'Userstadium' => $stadiumWrap,
            'Transport'   => $transport ?? [],
        ];
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('home_team_id');
        $validator->allowEmptyString('away_team_id');
        $validator->allowEmptyString('league_id');
        $validator->allowEmptyString('season');
        $validator->allowEmptyString('matchtype');
        $validator->allowEmptyString('weather');
        $validator->allowEmptyString('homespectator');
        $validator->allowEmptyString('awayspectator');
        $validator->allowEmptyString('stadium_id');
        $validator->allowEmptyString('homekeepball');
        $validator->allowEmptyString('awaykeepball');
        $validator->allowEmptyString('matchtime');
        $validator->allowEmptyString('goalshome');
        $validator->allowEmptyString('goalsaway');
        $validator->allowEmptyString('endtype');
        $validator->allowEmptyString('penaltieshome');
        $validator->allowEmptyString('penaltiesaway');
        $validator->allowEmptyString('applytime');
        $validator->allowEmptyString('useraction');
        $validator->allowEmptyString('restaurant_income');
        $validator->allowEmptyString('museum_income');
        $validator->allowEmptyString('parking_income');
        $validator->allowEmptyString('ticket_income');
        $validator->allowEmptyString('transport_income');
        $validator->allowEmptyString('state');

        return $validator;
    }

    public function setMatchTime(int $season, int $offsetSeconds): void
    {
        $leaguesTable = $this->fetchTable('Leagues');
        $leagueIds = $leaguesTable->leagueIdFinder($season);
        if ($leagueIds === []) {
            return;
        }

        $leaguesTable->updateAll(
            [
                'starttime = starttime + ' . $offsetSeconds,
                'endtime = endtime + ' . $offsetSeconds,
            ],
            ['id IN' => $leagueIds]
        );

        $this->updateAll(
            ['matchtime = matchtime + ' . $offsetSeconds],
            ['league_id IN' => $leagueIds]
        );
    }

    /**
     * @return array{ok:bool,message?:string}
     */
    public function updateMatchAdminInfo(int $matchId, array $fields): array
    {
        $leagueId = $fields['league_id'] ?? null;
        if ($leagueId === '' || $leagueId === '0') {
            $leagueId = null;
        }

        $updateData = [
            'home_team_id' => (int)$fields['home_team_id'],
            'away_team_id' => (int)$fields['away_team_id'],
            'league_id'    => $leagueId !== null ? (int)$leagueId : null,
            'matchtime'    => (int)$fields['matchtime'],
            'season'       => (int)$fields['season'],
            'matchtype'    => (string)$fields['matchtype'],
            'state'        => (int)$fields['state'],
        ];

        $conn = $this->getConnection();
        $conn->begin();
        try {
            if ((int)$fields['state'] === 0) {
                $updateData['applytime'] = null;
                $updateData['endtype'] = null;

                $this->fetchTable('MatchUserPlayerPlaces')->deleteAll(['match_id' => $matchId]);
                $this->fetchTable('UserPlayerCards')->deleteAll(['match_id' => $matchId]);
                $this->fetchTable('UserPlayerAfterMatchConditions')->deleteAll(['match_id' => $matchId]);
                $this->fetchTable('MatchEvents')->deleteAll(['match_id' => $matchId]);
                $this->fetchTable('MatchTeamStrategies')->deleteAll(['match_id' => $matchId]);
            }

            $this->updateAll($updateData, ['id' => $matchId]);
            $conn->commit();

            return ['ok' => true];
        } catch (\Throwable $e) {
            $conn->rollback();

            return ['ok' => false, 'message' => $e->getMessage()];
        }
    }

    public function seasonRevenue(int $teamId, int $season): string
    {
        $rows = $this->find()
            ->select(['home_team_id', 'away_team_id', 'goalshome', 'goalsaway', 'penaltieshome', 'penaltiesaway', 'matchtype'])
            ->where([
                'OR' => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
                'season' => $season,
                'state' => 2,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $seasonRevenue = '';
        foreach ($rows as $match) {
            $goalsHome = (int)($match['goalshome'] ?? 0);
            $goalsAway = (int)($match['goalsaway'] ?? 0);
            $matchType = (string)($match['matchtype'] ?? '');
            $winnerTeamId = null;
            $draw = false;

            if ($goalsHome === $goalsAway) {
                if ($matchType === 'knockout') {
                    $winnerTeamId = (int)($match['penaltieshome'] ?? 0) > (int)($match['penaltiesaway'] ?? 0)
                        ? (int)$match['home_team_id']
                        : (int)$match['away_team_id'];
                } else {
                    $draw = true;
                }
            } elseif ($goalsHome > $goalsAway) {
                $winnerTeamId = (int)$match['home_team_id'];
            } else {
                $winnerTeamId = (int)$match['away_team_id'];
            }

            if ($draw) {
                $seasonRevenue .= 'D';
            } elseif ($winnerTeamId === $teamId) {
                $seasonRevenue .= 'W';
            } else {
                $seasonRevenue .= 'L';
            }
        }

        return $seasonRevenue;
    }

    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['home_team_id'], 'Home'), [
            'errorField' => 'home_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['away_team_id'], 'Away'), [
            'errorField' => 'away_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['league_id'], 'Leagues'), [
            'errorField' => 'league_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['stadium_id'], 'Stadia'), [
            'errorField' => 'stadium_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
