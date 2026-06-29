<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\Locator\LocatorAwareTrait;

class MatchLiveReportService
{
    use LocatorAwareTrait;

    public function buildTutorialPayload(int $userId, int $teamId): array
    {
        $userPlayers = $this->fetchTable('UserPlayers')->getAllUserplayerInfoSimple($teamId);
        $matchPlayer = [];

        foreach ($userPlayers as $userPlayer) {
            $userplayerData = $userPlayer['Userplayer'];
            if (($userplayerData['location'] ?? '') != 'in') {
                continue;
            }

            if ($userplayerData['placex'] == 1) {
                $matchPlayer['x_userplayer_id_gk_1'] = $userplayerData['id'];
            } elseif ($userplayerData['placex'] <= 3) {
                if ($userplayerData['placey'] == 2) {
                    $matchPlayer['x_userplayer_id_def_1'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 4) {
                    $matchPlayer['x_userplayer_id_def_2'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 1) {
                    $matchPlayer['x_userplayer_id_def_3'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 5) {
                    $matchPlayer['x_userplayer_id_def_4'] = $userplayerData['id'];
                }
            } elseif ($userplayerData['placex'] <= 6) {
                if ($userplayerData['placey'] == 2) {
                    $matchPlayer['x_userplayer_id_mid_1'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 4) {
                    $matchPlayer['x_userplayer_id_mid_2'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 1) {
                    $matchPlayer['x_userplayer_id_mid_3'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 5) {
                    $matchPlayer['x_userplayer_id_mid_4'] = $userplayerData['id'];
                }
            } else {
                if ($userplayerData['placey'] == 2) {
                    $matchPlayer['x_userplayer_id_att_1'] = $userplayerData['id'];
                } elseif ($userplayerData['placey'] == 4) {
                    $matchPlayer['x_userplayer_id_att_2'] = $userplayerData['id'];
                }
            }
        }

        $baseDir = WWW_ROOT . 'files' . DS . 'matches' . DS . 'staticTutorial' . DS;
        $condPath = $baseDir . 'cond';
        $matchPath = $baseDir . '1';

        if (!is_file($condPath) || !is_file($matchPath)) {
            throw new \RuntimeException('Tutorial replay files are missing');
        }

        $condInfo = json_decode((string)file_get_contents($condPath), true);
        $matchInfo = json_decode((string)file_get_contents($matchPath), true);

        if (!is_array($condInfo) || !is_array($matchInfo)) {
            throw new \RuntimeException('Tutorial replay files are invalid');
        }

        $matchInfo['home']['id'] = $teamId;
        $matchInfo['home']['user_id'] = $userId;
        // Cake2 _tutorialFixer uses $teamInfoSimple['Home']['name'] (always unset) → null in JSON.
        $matchInfo['home']['name'] = null;

        foreach ($matchInfo['events'] ?? [] as $key => $matchEvents) {
            foreach ($matchEvents['events'] ?? [] as $key2 => $event) {
                if (isset($event['player']) && strpos((string)$event['player'], 'x_userplayer') !== false) {
                    $eventId = (string)$event['player'];
                    $matchInfo['events'][$key]['events'][$key2]['player'] = $matchPlayer[$eventId] ?? null;
                }
            }

            if (!isset($matchEvents['clip']['selection'])) {
                continue;
            }

            foreach ($matchEvents['clip']['selection'] as $key3 => $clip) {
                if (!isset($clip['CID']) || strpos((string)$clip['CID'], 'x_userplayer') === false) {
                    continue;
                }
                $eventId = (string)$clip['CID'];
                $matchInfo['events'][$key]['clip']['selection'][$key3]['CID'] = $matchPlayer[$eventId] ?? null;
            }
        }

        foreach ($condInfo['Home'] ?? [] as $key3 => $userPlayerCond) {
            $userPlayerRole = (string)($userPlayerCond['userplayer_id'] ?? '');
            $condInfo['Home'][$key3]['userplayer_id'] = $matchPlayer[$userPlayerRole] ?? null;
        }

        return [
            'matchInfo' => $matchInfo,
            'condInfo'  => $condInfo,
        ];
    }

    public function reFormMatchInfo(array $matchInfo): array
    {
        $home = $matchInfo['Home'] ?? [];
        $away = $matchInfo['Away'] ?? [];
        $user = $home['User'] ?? $home['user'] ?? [];
        $building = $user['Userbuilding'] ?? $user['user_building'] ?? $user['user_buildings'] ?? [];
        $stadium = $building['Userstadium'] ?? $building['user_stadium'] ?? $building['user_stadiums'] ?? [];
        $stadium = (new MatchDetailService())->cleanStadiumForIndex(is_array($stadium) ? $stadium : null) ?? [];

        return [
            'Match'            => $matchInfo['Match'] ?? [],
            'homeTeam'         => $home,
            'awayTeam'         => $away,
            'homeUserPlayers'  => $this->flattenUserPlayers($home['Userplayer'] ?? []),
            'awayUserPlayers'  => $this->flattenUserPlayers($matchInfo['Away']['Userplayer'] ?? []),
            'stadium'          => $stadium,
        ];
    }

    /**
     * @param list<array<string,mixed>> $players
     * @return list<int>
     */
    public function extractUserplayerIds(array $players): array
    {
        $ids = [];
        foreach ($players as $player) {
            $id = (int)($player['id'] ?? $player['Userplayer']['id'] ?? 0);
            if ($id > 0) {
                $ids[] = $id;
            }
        }

        return $ids;
    }

    /**
     * @param list<array<string,mixed>> $players
     * @return list<array<string,mixed>>
     */
    private function flattenUserPlayers(array $players): array
    {
        $flat = [];
        foreach ($players as $player) {
            $flat[] = isset($player['Userplayer']) ? $player['Userplayer'] : $player;
        }

        return $flat;
    }
}
