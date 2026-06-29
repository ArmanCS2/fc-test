<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

/**
 * Loads and normalizes match payload for betterEngine (Cake2 shape).
 */
class MatchEngineLoaderService
{
    public function loadForEngine(int $matchId): ?array
    {
        $row = TableRegistry::getTableLocator()->get('Matches')->find()
            ->where(['Matches.id' => $matchId])
            ->contain([
                'Leagues',
                'Home' => [
                    'Users' => [
                        'fields' => ['id'],
                        'UserBuildings' => [
                            'UserStadiums' => [
                                'Dressings' => ['fields' => ['recover_energy']],
                            ],
                        ],
                    ],
                    'UserPlayers' => function ($q) {
                        return $q->where([
                            'UserPlayers.isretired' => 0,
                            'UserPlayers.location IN' => ['in', 'bench'],
                        ]);
                    },
                    'TeamStrategies',
                ],
                'Away' => [
                    'Users' => ['fields' => ['id']],
                    'UserPlayers' => function ($q) {
                        return $q->where([
                            'UserPlayers.isretired' => 0,
                            'UserPlayers.location IN' => ['in', 'bench'],
                        ]);
                    },
                    'TeamStrategies',
                ],
                'MatchTeamStrategies',
                'MatchUserPlayerPlaces' => ['UserPlayers'],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $match = $this->formatMatch($row);
        $match = $this->applyUserplayerPlaces($match);

        return $this->normalizeForEngine($match);
    }

    private function formatMatch(array $row): array
    {
        $home = $row['home'] ?? [];
        $away = $row['away'] ?? [];
        $league = $row['league'] ?? $row['leagues'] ?? null;
        unset($row['home'], $row['away'], $row['league'], $row['leagues']);

        $places = [];
        foreach ($row['match_user_player_places'] ?? [] as $place) {
            $player = $place['user_player'] ?? null;
            unset($place['user_player']);
            if ($player) {
                $place['Userplayer'] = $player;
            }
            $places[] = $place;
        }
        unset($row['match_user_player_places']);

        $strategies = $row['match_team_strategies'] ?? [];
        unset($row['match_team_strategies']);

        return [
            'Match'                 => $row,
            'Home'                  => $this->wrapTeam($home, true),
            'Away'                  => $this->wrapTeam($away, false),
            'League'                => $league,
            'Matchteamstrategy'     => $strategies,
            'Matchtuserplayerplace' => $places,
        ];
    }

    private function wrapTeam(array $team, bool $withBuilding): array
    {
        if ($team === []) {
            return [];
        }

        $user = $team['user'] ?? $team['users'] ?? [];
        unset($team['user'], $team['users']);

        if ($withBuilding && $user !== []) {
            $building = $user['user_building'] ?? $user['user_buildings'] ?? null;
            unset($user['user_building'], $user['user_buildings']);
            if (is_array($building)) {
                $stadium = $building['user_stadium'] ?? $building['user_stadiums'] ?? null;
                unset($building['user_stadium'], $building['user_stadiums']);
                if (is_array($stadium)) {
                    $dressing = $stadium['dressing'] ?? $stadium['dressings'] ?? null;
                    unset($stadium['dressing'], $stadium['dressings']);
                    if ($dressing) {
                        $stadium['Dressing'] = $dressing;
                    }
                    $building['Userstadium'] = $stadium;
                }
                $user['Userbuilding'] = $building;
            }
        }

        $players = [];
        foreach ($team['user_players'] ?? [] as $player) {
            $players[] = isset($player['Userplayer']) ? $player['Userplayer'] : $player;
        }
        unset($team['user_players']);

        $strategy = $team['team_strategy'] ?? $team['team_strategies'] ?? null;
        unset($team['team_strategy'], $team['team_strategies']);

        return array_merge($team, [
            'User'         => $user,
            'Userplayer'   => $players,
            'Teamstrategy' => $strategy,
        ]);
    }

    private function applyUserplayerPlaces(array $match): array
    {
        $homeTeamId = (int)($match['Home']['id'] ?? 0);
        $awayTeamId = (int)($match['Away']['id'] ?? 0);
        $places = $match['Matchtuserplayerplace'] ?? [];

        if ($places === []) {
            return $match;
        }

        $tmpHome = $tmpAway = [];
        foreach ($places as $value) {
            $player = $value['Userplayer'] ?? [];
            $player['location'] = $value['location'] ?? $player['location'] ?? null;
            $player['placex'] = $value['placex'] ?? $player['placex'] ?? null;
            $player['placey'] = $value['placey'] ?? $player['placey'] ?? null;
            $player['iscaptain'] = $value['iscaptain'] ?? $player['iscaptain'] ?? null;
            $player['cond'] = $value['cond'] ?? $player['cond'] ?? null;
            $player['form'] = $value['form'] ?? $player['form'] ?? null;

            if ((int)($value['team_id'] ?? 0) === $homeTeamId) {
                $tmpHome[] = $player;
            } elseif ((int)($value['team_id'] ?? 0) === $awayTeamId) {
                $tmpAway[] = $player;
            }
        }

        if ($tmpHome !== []) {
            $match['Home']['Userplayer'] = $tmpHome;
            unset($match['Matchtuserplayerplace']);
        }
        if ($tmpAway !== []) {
            $match['Away']['Userplayer'] = $tmpAway;
            unset($match['Matchtuserplayerplace']);
        }

        $strategies = $match['Matchteamstrategy'] ?? [];
        foreach ($strategies as $index => $strategy) {
            $teamId = (int)($strategy['team_id'] ?? 0);
            if ($teamId === $homeTeamId) {
                $match['Home']['Teamstrategy'] = $strategy;
            } elseif ($teamId === $awayTeamId) {
                $match['Away']['Teamstrategy'] = $strategy;
            }
        }
        unset($match['Matchteamstrategy']);

        return $match;
    }

    private function normalizeForEngine(array $match): array
    {
        foreach (['Home', 'Away'] as $side) {
            if (!isset($match[$side]['Userplayer'])) {
                continue;
            }
            $flat = [];
            foreach ($match[$side]['Userplayer'] as $player) {
                $flat[] = $player['Userplayer'] ?? $player;
            }
            $match[$side]['Userplayer'] = $flat;
        }

        return $match;
    }
}
