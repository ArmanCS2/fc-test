<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\ConnectionManager;
use Cake\ORM\TableRegistry;

class MatchDetailService
{
    public function findReadyMatchById(int $matchId): ?array
    {
        $matches = TableRegistry::getTableLocator()->get('Matches');
        $row = $matches->find()
            ->where(['Matches.id' => $matchId])
            ->contain([
                'Leagues',
                'Home' => [
                    'TeamStrategies',
                    'Users' => ['fields' => ['id']],
                    'UserPlayers' => function ($q) {
                        return $q->where([
                            'UserPlayers.isretired' => 0,
                            'UserPlayers.location IN' => ['in', 'bench'],
                        ]);
                    },
                ],
                'Away' => [
                    'TeamStrategies',
                    'Users' => ['fields' => ['id']],
                    'UserPlayers' => function ($q) {
                        return $q->where([
                            'UserPlayers.isretired' => 0,
                            'UserPlayers.location IN' => ['in', 'bench'],
                        ]);
                    },
                ],
                'MatchTeamStrategies',
                'MatchUserPlayerPlaces' => ['UserPlayers'],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $places = $row['match_user_player_places'] ?? [];
        unset($row['match_user_player_places']);

        $data = $this->formatReadyMatch($row, true, 'ready', true, true, true);
        $data['Matchtuserplayerplace'] = $this->formatMatchPlayerPlaces($places);
        $data = $this->applyUserplayerPlaces($data);
        $this->cleanHomeUserstadium($data);
        $this->ensureAwayDressing($data);

        return $data;
    }

    public function matchDetail(int $matchId, bool $forManagerRefresh = false, string $buildingMode = 'report'): ?array
    {
        $matches = TableRegistry::getTableLocator()->get('Matches');
        $row = $matches->find()
            ->where(['Matches.id' => $matchId])
            ->contain([
                'Stadia',
                'MatchEvents' => ['UserPlayers' => ['fields' => ['name']]],
                'Home' => [
                    'fields' => ['id', 'user_id'],
                    'UserPlayers' => function ($q) {
                        return $q->where(['UserPlayers.isretired' => 0]);
                    },
                    'Users' => ['fields' => ['id', 'teamname']],
                ],
                'Away' => [
                    'fields' => ['id', 'user_id'],
                    'UserPlayers' => function ($q) {
                        return $q->where(['UserPlayers.isretired' => 0]);
                    },
                    'Users' => ['fields' => ['id', 'teamname']],
                ],
                'MatchTeamStrategies',
                'MatchUserPlayerPlaces' => ['UserPlayers'],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $places = $row['match_user_player_places'] ?? [];
        unset($row['match_user_player_places']);

        $attachStaff = !$forManagerRefresh && $buildingMode !== 'index';
        $data = $this->formatReadyMatch(
            $row,
            true,
            $buildingMode,
            !$forManagerRefresh,
            true,
            $attachStaff
        );

        $stadium = $row['stadium'] ?? $row['stadia'] ?? null;
        if ($stadium && empty($stadium['id'])) {
            $stadium = null;
        }
        $data['Stadium'] = $stadium;

        $events = [];
        foreach ($row['match_events'] ?? [] as $event) {
            $player = $event['user_player'] ?? null;
            unset($event['user_player']);
            if ($player) {
                $event['Userplayer'] = $player;
            }
            $events[] = $event;
        }
        $data['Matchevent'] = $events;

        if ($forManagerRefresh) {
            unset($data['League']);
            $data['Matchtuserplayerplace'] = $this->formatMatchPlayerPlaces($places);
        } else {
            $data['Matchtuserplayerplace'] = $this->formatMatchPlayerPlaces($places);
            $data = $this->applyUserplayerPlaces($data);
        }

        return $data;
    }

    public function applyUserplayerPlaces(array $match): array
    {
        $homeTeamId = (int)($match['Home']['id'] ?? 0);
        $awayTeamId = (int)($match['Away']['id'] ?? 0);
        $places = $match['Matchtuserplayerplace'] ?? [];
        if ($places === []) {
            return $match;
        }

        $tmpHome = [];
        $tmpAway = [];
        foreach ($places as $place) {
            $player = $place['Userplayer'] ?? null;
            if (!is_array($player)) {
                continue;
            }
            $player['location'] = $place['location'] ?? $player['location'] ?? null;
            $player['placex'] = $place['placex'] ?? $player['placex'] ?? null;
            $player['placey'] = $place['placey'] ?? $player['placey'] ?? null;
            $player['iscaptain'] = $place['iscaptain'] ?? $player['iscaptain'] ?? null;
            $player['cond'] = $place['cond'] ?? $player['cond'] ?? null;
            $player['form'] = $place['form'] ?? $player['form'] ?? null;

            $teamId = (int)($place['team_id'] ?? 0);
            if ($teamId === $homeTeamId) {
                $tmpHome[] = $player;
            } elseif ($teamId === $awayTeamId) {
                $tmpAway[] = $player;
            }
        }

        if ($tmpHome !== []) {
            unset($match['Home']['Userplayer']);
            $match['Home']['Userplayer'] = $tmpHome;
        }
        if ($tmpAway !== []) {
            unset($match['Away']['Userplayer']);
            $match['Away']['Userplayer'] = $tmpAway;
        }
        unset($match['Matchtuserplayerplace']);

        $strategies = $match['Matchteamstrategy'] ?? [];
        if (!empty($strategies[0])) {
            $tid = (int)($strategies[0]['team_id'] ?? 0);
            if ($tid === $homeTeamId) {
                $match['Home']['Teamstrategy'] = $strategies[0];
            } else {
                $match['Away']['Teamstrategy'] = $strategies[0];
            }
        }
        if (!empty($strategies[1])) {
            $tid = (int)($strategies[1]['team_id'] ?? 0);
            if ($tid === $homeTeamId) {
                $match['Home']['Teamstrategy'] = $strategies[1];
            } else {
                $match['Away']['Teamstrategy'] = $strategies[1];
            }
        }
        unset($match['Matchteamstrategy']);

        return $match;
    }

    public function cleanStadiumForIndex(?array $stadium): ?array
    {
        if ($stadium === null) {
            return null;
        }
        foreach (['Pitchgrass' => 'pitchgrass_id', 'Seat' => 'seat_id', 'Restaurant' => 'restaurant_id', 'Scoreboard' => 'scoreboard_id', 'Dressing' => 'dressing_id', 'Museum' => 'museum_id', 'Parking' => 'parking_id'] as $key => $fk) {
            if (($stadium[$fk] ?? null) === null) {
                unset($stadium[$key]);
            }
        }

        return $stadium;
    }

    private function cleanHomeUserstadium(array &$match): void
    {
        $stadium = &$match['Home']['User']['Userbuilding']['Userstadium'];
        if (!is_array($stadium)) {
            return;
        }
        foreach (['Pitchgrass', 'Seat', 'Scoreboard', 'Dressing'] as $key) {
            if (($stadium[$key] ?? null) === null) {
                unset($stadium[$key]);
            }
        }
    }

    /** Cake2 findReadyMatcheById keeps Away Dressing key even when empty. */
    private function ensureAwayDressing(array &$match): void
    {
        $stadium = &$match['Away']['User']['Userbuilding']['Userstadium'];
        if (!is_array($stadium)) {
            return;
        }
        if (!array_key_exists('Dressing', $stadium)) {
            $stadium['Dressing'] = [];
        }
    }

    private function formatMatchPlayerPlaces(array $places): array
    {
        $result = [];
        foreach ($places as $place) {
            $player = $place['user_player'] ?? null;
            unset($place['user_player']);
            if ($player) {
                $place['Userplayer'] = $player;
            }
            if (!isset($place['setbyengine']) || (int)$place['setbyengine'] === 0) {
                $place['setbyengine'] = true;
            } else {
                $place['setbyengine'] = (bool)(int)$place['setbyengine'];
            }
            $result[] = $place;
        }

        return $result;
    }

    private function formatReadyMatch(
        array $row,
        bool $attachUserBuilding = false,
        string $buildingMode = 'ready',
        bool $includeSideStrategy = true,
        bool $includeMatchteamstrategy = false,
        bool $attachUserStaff = false
    ): array {
        $home = $row['home'] ?? [];
        $away = $row['away'] ?? [];
        $league = $row['league'] ?? $row['leagues'] ?? null;
        unset($row['home'], $row['away'], $row['league'], $row['leagues'], $row['stadium'], $row['stadia'], $row['match_events'], $row['match_user_player_places']);

        $strategies = $row['match_team_strategies'] ?? [];
        unset($row['match_team_strategies']);

        $homeId = (int)($home['id'] ?? 0);
        $awayId = (int)($away['id'] ?? 0);
        $homeStrategy = null;
        $awayStrategy = null;
        foreach ($strategies as $strategy) {
            $tid = (int)($strategy['team_id'] ?? 0);
            if ($tid === $homeId) {
                $homeStrategy = $strategy;
            } elseif ($tid === $awayId) {
                $awayStrategy = $strategy;
            }
        }

        $result = [
            'Match'  => $row,
            'Home'   => $this->wrapTeamSide($home, $includeSideStrategy ? $homeStrategy : null, $attachUserBuilding, $buildingMode, $attachUserStaff),
            'Away'   => $this->wrapTeamSide($away, $includeSideStrategy ? $awayStrategy : null, $attachUserBuilding, $buildingMode, $attachUserStaff),
            'League' => $league,
        ];
        if ($includeMatchteamstrategy) {
            $result['Matchteamstrategy'] = $strategies;
        }

        return $result;
    }

    private function wrapTeamSide(
        array $team,
        ?array $teamStrategy,
        bool $attachUserBuilding = false,
        string $buildingMode = 'ready',
        bool $attachUserStaff = false
    ): array {
        if ($team === []) {
            return [];
        }

        $user = $team['user'] ?? $team['users'] ?? [];
        unset(
            $team['user'],
            $team['users'],
            $team['team_strategy'],
            $team['team_strategies'],
            $team['team_trained_time']
        );

        $players = [];
        foreach ($team['user_players'] ?? [] as $player) {
            $players[] = $player;
        }
        unset($team['user_players']);

        if ($attachUserBuilding || $attachUserStaff) {
            $userId = (int)($user['id'] ?? $team['user_id'] ?? 0);
            if ($userId > 0) {
                $conn = ConnectionManager::get('game');
                $dynamic = new DynamicLoadingService();
                if ($attachUserBuilding) {
                    $building = $dynamic->getUserBuildingForMatch($conn, $userId, $buildingMode);
                    if ($building !== []) {
                        $user['Userbuilding'] = $building;
                    }
                }
                if ($attachUserStaff) {
                    $userStaff = $dynamic->getMatchUserstaff($conn, $userId);
                    if ($userStaff !== []) {
                        $user['Userstaff'] = $userStaff;
                    }
                }
            }
        }

        $side = array_merge($team, [
            'User'       => $user,
            'Userplayer' => $players,
        ]);
        if ($teamStrategy === null) {
            $teamStrategy = $team['team_strategies'] ?? $team['team_strategy'] ?? null;
        }
        if ($teamStrategy !== null) {
            $side['Teamstrategy'] = $teamStrategy;
        }

        return $side;
    }
}
