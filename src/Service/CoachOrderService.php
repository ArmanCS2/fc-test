<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class CoachOrderService
{
    private const STRATEGY_RANGES = [
        'default' => ['plsupport_min' => 0, 'plsupport_max' => 20, 'suprange_min' => 0, 'suprange_max' => 20, 'pressing_min' => 0, 'pressing_max' => 20, 'defline_min' => 0, 'defline_max' => 20, 'attdef_min' => 0, 'attdef_max' => 20],
        'corner'  => ['plsupport_min' => 14, 'plsupport_max' => 18, 'suprange_min' => 11, 'suprange_max' => 15, 'pressing_min' => 8, 'pressing_max' => 12, 'defline_min' => 5, 'defline_max' => 9, 'attdef_min' => 0, 'attdef_max' => 20],
        'inside'  => ['plsupport_min' => 16, 'plsupport_max' => 20, 'suprange_min' => 10, 'suprange_max' => 14, 'pressing_min' => 12, 'pressing_max' => 16, 'defline_min' => 10, 'defline_max' => 14, 'attdef_min' => 0, 'attdef_max' => 20],
        'counter' => ['plsupport_min' => 16, 'plsupport_max' => 20, 'suprange_min' => 8, 'suprange_max' => 12, 'pressing_min' => 14, 'pressing_max' => 18, 'defline_min' => 14, 'defline_max' => 18, 'attdef_min' => 0, 'attdef_max' => 20],
        'longball'=> ['plsupport_min' => 14, 'plsupport_max' => 18, 'suprange_min' => 13, 'suprange_max' => 17, 'pressing_min' => 6, 'pressing_max' => 10, 'defline_min' => 1, 'defline_max' => 5, 'attdef_min' => 0, 'attdef_max' => 20],
    ];

    public function process(
        int $teamId,
        int $matchId,
        array $lineUp,
        array $subAction,
        array $strategy,
        int $now
    ): array {
        $detailService = new MatchDetailService();
        $match = $detailService->findReadyMatchById($matchId);
        if (!$match || (int)($match['Match']['state'] ?? 0) !== 1) {
            return ['status' => 'fail', 'message' => 'there is no match stop', 'data' => null];
        }

        $homeId = (int)$match['Match']['home_team_id'];
        $awayId = (int)$match['Match']['away_team_id'];
        if ($teamId !== $homeId && $teamId !== $awayId) {
            return ['status' => 'fail', 'message' => 'there is no match stop', 'data' => null];
        }

        $side = ($teamId === $homeId) ? 'Home' : 'Away';
        $sideKey = strtolower($side);

        $subsTable = TableRegistry::getTableLocator()->get('MatchSubstitutes');
        $stopsTable = TableRegistry::getTableLocator()->get('MatchStops');
        $existingSubs = $subsTable->getSubstitute($matchId, $teamId);

        $roundTime = $this->roundTimeFromReplay($match['Match'], $now);
        $firstStop = $stopsTable->findStopFromTime($matchId, $roundTime);
        if (!$firstStop) {
            return ['status' => 'fail', 'message' => 'there is no match stop', 'data' => null];
        }

        $checkpoint = $firstStop;
        $matchData = json_decode((string)($checkpoint['matchdata'] ?? ''), true);
        if (!is_array($matchData) || empty($matchData['players'][$sideKey])) {
            return ['status' => 'fail', 'message' => 'Error in parsing Match data.', 'data' => null];
        }

        $mySubs = 0;
        foreach ($existingSubs as $sub) {
            if (strtolower((string)($sub['side'] ?? '')) === $sideKey) {
                $this->applySubToPlayers($matchData['players'][$sideKey], (int)$sub['userplayer_id_bench'], (int)$sub['userplayer_id_in']);
                $mySubs++;
            }
        }

        $actionDetails = [];
        foreach ($subAction as $action) {
            $inId = (int)($action['in'] ?? 0);
            $outId = (int)($action['out'] ?? 0);
            $inIdx = $outIdx = -1;

            foreach ($matchData['players'][$sideKey] as $index => $player) {
                if ((int)$player['id'] === $inId && ($player['location'] ?? '') === 'bench') {
                    $inIdx = $index;
                }
                if ((int)$player['id'] === $outId && ($player['location'] ?? '') === 'in') {
                    $outIdx = $index;
                }
            }

            if ($inIdx === -1 || $outIdx === -1 || $mySubs >= 3) {
                return ['status' => 'fail', 'message' => 'max changed.', 'data' => null];
            }

            $mySubs++;
            $actionDetails[] = ['tag' => 'sub', 'side' => $sideKey, 'in' => $inId, 'out' => $outId];

            $bench = &$matchData['players'][$sideKey][$inIdx];
            $pitch = &$matchData['players'][$sideKey][$outIdx];
            $bench['location'] = 'in';
            $bench['placex'] = $pitch['placex'];
            $bench['placey'] = $pitch['placey'];
            $pitch['location'] = 'bench';
            $pitch['placex'] = 0;
            $pitch['placey'] = 0;
        }

        try {
            $this->validateLineUp($lineUp, $matchData['players'][$sideKey]);
            $this->validateStrategy($strategy);

            foreach ($lineUp as $playerId => $position) {
                [$x, $y] = array_map('intval', explode(',', (string)$position));
                foreach ($matchData['players'][$sideKey] as &$player) {
                    if ((int)$player['id'] === (int)$playerId) {
                        $player['placex'] = $x;
                        $player['placey'] = $y;
                    }
                }
                unset($player);
            }

            if ($actionDetails !== []) {
                $rows = [];
                foreach ($actionDetails as $action) {
                    if ($action['tag'] === 'sub') {
                        $rows[] = [
                            'match_id'            => $matchId,
                            'team_id'             => $teamId,
                            'userplayer_id_bench' => $action['in'],
                            'userplayer_id_in'    => $action['out'],
                            'side'                => $action['side'],
                            'time'                => (int)($checkpoint['time'] ?? 0) + 1,
                        ];
                    }
                }
                if ($rows !== []) {
                    $subsTable->saveSubstitutes($rows);
                }
            }

            return ['status' => 'success', 'message' => 'Done', 'data' => null];
        } catch (\Throwable $e) {
            return ['status' => 'fail', 'message' => $e->getMessage(), 'data' => null];
        }
    }

    private function roundTimeFromReplay(array $match, int $now): int
    {
        $season = ($match['season'] !== null && $match['season'] !== '') ? $match['season'] : 0;
        $path = WWW_ROOT . 'files' . DS . 'matches' . DS . $season . DS . ($match['matchtype'] ?? '') . DS . ($match['id'] ?? 0);
        if (!is_file($path)) {
            return 1000;
        }

        $datas = json_decode((string)file_get_contents($path), true);
        if (!is_array($datas['events'] ?? null)) {
            return 1000;
        }

        $diff = ($now - (int)$match['matchtime']) * 1000;
        $tt = 0;
        $i = 0;
        while ($tt < $diff) {
            if (!isset($datas['events'][$i + 1]['t'])) {
                return 1000;
            }
            $tt += 166;
            foreach ($datas['events'][$i]['e'] ?? [] as $e) {
                if (!isset($e[3])) {
                    $diff -= 1000;
                }
            }
            $t = $datas['events'][$i]['t'] ?? [];
            if (($t[0] ?? 0) == 2710 && ($t[1] ?? 0) == 0) {
                $diff -= 5000;
            }
            if (($t[0] ?? 0) == 5410 && ($t[1] ?? 0) == 0) {
                $diff -= 5000;
            }
            if (($t[0] ?? 0) == 6310 && ($t[1] ?? 0) == 0) {
                $diff -= 5000;
            }
            $i++;
        }

        return (int)($datas['events'][$i]['t'][0] / 10);
    }

    private function applySubToPlayers(array &$players, int $benchId, int $inId): void
    {
        foreach ($players as &$player) {
            if ((int)$player['id'] === $benchId && ($player['location'] ?? '') === 'bench') {
                $player['location'] = 'in';
            }
            if ((int)$player['id'] === $inId && ($player['location'] ?? '') === 'in') {
                $player['location'] = 'bench';
            }
        }
        unset($player);
    }

    private function validateLineUp(array $lineUp, array $sidePlayers): void
    {
        if (count($lineUp) > 11 || count($lineUp) < 7) {
            throw new \RuntimeException('7 - 11 players are allowed');
        }

        $grid = [];
        foreach ($lineUp as $id => $position) {
            $valid = false;
            foreach ($sidePlayers as $player) {
                if ((int)$player['id'] === (int)$id && ($player['location'] ?? '') === 'in') {
                    $valid = true;
                    break;
                }
            }
            if (!$valid) {
                throw new \RuntimeException('Is the player a valid player (for owner\'s team and inside the pitch)?');
            }

            $parts = explode(',', (string)$position);
            $x = (int)($parts[0] ?? 0);
            $y = (int)($parts[1] ?? 0);
            if ($x < 1 || $x > 8 || $y < 1 || $y > 5) {
                throw new \RuntimeException('Invalid position for player');
            }
            if (isset($grid[$x][$y])) {
                throw new \RuntimeException('Two players shouldn\'t be in same place');
            }
            if ($x === 1 && $y !== 3) {
                throw new \RuntimeException('Goalkeeper has to be in (1,3)');
            }
            $grid[$x][$y] = $id;
        }

        for ($i = 1; $i <= 8; $i++) {
            if (!isset($grid[$i])) {
                $grid[$i] = [];
            }
        }
        if (count($grid[1]) !== 1) {
            throw new \RuntimeException('Exactly one player in goalkeepers');
        }
        if (count(array_merge($grid[2], $grid[3])) < 1) {
            throw new \RuntimeException('At least one player in defenders');
        }
        if (count(array_merge($grid[4], $grid[5], $grid[6])) < 3) {
            throw new \RuntimeException('At least three players in midfielders');
        }
        if (count(array_merge($grid[7], $grid[8])) < 1) {
            throw new \RuntimeException('At least one player in attackers');
        }
    }

    private function validateStrategy(array $strategy): void
    {
        $name = (string)($strategy['strategy'] ?? '');
        if (!isset(self::STRATEGY_RANGES[$name])) {
            throw new \RuntimeException('Valid strategy');
        }
        $ranges = self::STRATEGY_RANGES[$name];
        foreach ($strategy as $key => $value) {
            if ($key === 'strategy') {
                continue;
            }
            $min = $ranges[$key . '_min'] ?? null;
            $max = $ranges[$key . '_max'] ?? null;
            if ($min === null || $value > $max || $value < $min) {
                throw new \RuntimeException($key . ' out of range');
            }
        }
    }
}