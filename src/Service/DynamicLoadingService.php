<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\ConnectionManager;

class DynamicLoadingService
{
    public function load(int $userId, int $teamId): array
    {
        $conn = ConnectionManager::get('game');

        $userBuilding          = $this->getUserBuilding($conn, $userId);
        $userStaff             = $this->getUserStaff($conn, $userId);
        $countFriendlyRequest  = $this->countPendingFriendlyRequests($conn, $teamId);
        $countMessage          = $this->countUnreadMessages($conn, $userId);
        $friendsList           = $this->getFriendsList($conn, $userId);
        $userSponsor           = $this->getUserSponsor($conn, $userId);
        $leagueId              = $this->getLeagueId($conn, $teamId);
        $trainTimeData         = $this->calcTrainTime($conn, $userId, $teamId, $userBuilding, $userStaff);

        return [
            'userBuilding'         => $userBuilding,
            'userStaff'            => $userStaff,
            'countMessage'         => $countMessage,
            'trainTimeData'        => $trainTimeData,
            'countFriendlyRequest' => $countFriendlyRequest,
            'friendsList'          => $friendsList,
            'userSponsor'          => $userSponsor,
            'promotion'            => null,
            'leagueId'             => $leagueId,
            'servertime'           => time(),
        ];
    }

    public function getUserBuilding($conn, int $userId): array
    {
        $ub = $conn->execute('SELECT * FROM user_buildings WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$ub) {
            return [];
        }

        $us = $ub['userstadium_id']
            ? $conn->execute('SELECT * FROM user_stadiums WHERE id = ?', [(int)$ub['userstadium_id']])->fetch('assoc')
            : null;

        $result = [
            'Userbuilding' => $ub,
            'Userstadium'  => $us ? $this->buildUserstadium($conn, $us) : null,
            'Hospital'     => $ub['hospital_id']      ? $conn->execute('SELECT * FROM hospitals WHERE id = ?', [(int)$ub['hospital_id']])->fetch('assoc')         : [],
            'Transport'    => $ub['transport_id']     ? $conn->execute('SELECT * FROM transports WHERE id = ?', [(int)$ub['transport_id']])->fetch('assoc')        : [],
            'Trainingground' => $ub['trainingground_id'] ? $conn->execute('SELECT * FROM training_grounds WHERE id = ?', [(int)$ub['trainingground_id']])->fetch('assoc') : [],
            'Rnd'          => $ub['rnd_id']           ? $conn->execute('SELECT * FROM rnds WHERE id = ?', [(int)$ub['rnd_id']])->fetch('assoc')                   : [],
            'Youthacademy' => (!empty($ub['youthacademy_id']) && (int)$ub['youthacademy_id'] > 0)
                ? $conn->execute('SELECT * FROM youth_academies WHERE id = ?', [(int)$ub['youthacademy_id']])->fetch('assoc')
                : null,
            'Managebuilding'  => $ub['managebuilding_id']  ? $conn->execute('SELECT * FROM manage_buildings WHERE id = ?', [(int)$ub['managebuilding_id']])->fetch('assoc')  : [],
            'Transferbuilding' => $ub['transferbuilding_id'] ? $conn->execute('SELECT * FROM transfer_buildings WHERE id = ?', [(int)$ub['transferbuilding_id']])->fetch('assoc') : [],
        ];

        return $result;
    }

    private function buildUserstadium($conn, array $us): array
    {
        $stadium    = $us['stadium_id']   ? $conn->execute('SELECT * FROM stadia WHERE id = ?', [(int)$us['stadium_id']])->fetch('assoc')        : null;
        $pitchgrass = $us['pitchgrass_id'] ? $conn->execute('SELECT * FROM pitch_grasses WHERE id = ?', [(int)$us['pitchgrass_id']])->fetch('assoc') : null;
        $seat       = $us['seat_id']      ? $conn->execute('SELECT * FROM seats WHERE id = ?', [(int)$us['seat_id']])->fetch('assoc')           : null;
        $restaurant = $us['restaurant_id'] ? $conn->execute('SELECT * FROM restaurants WHERE id = ?', [(int)$us['restaurant_id']])->fetch('assoc') : null;
        $scoreboard = $us['scoreboard_id'] ? $conn->execute('SELECT * FROM scoreboards WHERE id = ?', [(int)$us['scoreboard_id']])->fetch('assoc') : null;
        $dressing   = $us['dressing_id']  ? $conn->execute('SELECT * FROM dressings WHERE id = ?', [(int)$us['dressing_id']])->fetch('assoc')   : null;
        $museum     = $us['museum_id']    ? $conn->execute('SELECT * FROM museums WHERE id = ?', [(int)$us['museum_id']])->fetch('assoc')         : null;
        $parking    = $us['parking_id']   ? $conn->execute('SELECT * FROM parkings WHERE id = ?', [(int)$us['parking_id']])->fetch('assoc')     : null;

        $result = $us;
        $result['Stadium'] = $stadium ?: [];
        if ($pitchgrass) $result['Pitchgrass'] = $pitchgrass;
        if ($seat)       $result['Seat'] = $seat;
        if ($restaurant) $result['Restaurant'] = $restaurant;
        if ($scoreboard) $result['Scoreboard'] = $scoreboard;
        if ($dressing)   $result['Dressing'] = $dressing;
        if ($museum)     $result['Museum'] = $museum;
        if ($parking)    $result['Parking'] = $parking;

        return $result;
    }

    /** Cake2 map() — Userstadium contains Stadium only; Youthacademy catalog when not owned. */
    public function getUserBuildingForMap($conn, int $userId): array
    {
        $full = $this->getUserBuilding($conn, $userId);
        $us = $full['Userstadium'] ?? null;
        if (is_array($us)) {
            $stadium = $us['Stadium'] ?? [];
            $full['Userstadium'] = $us;
            foreach (['Pitchgrass', 'Seat', 'Restaurant', 'Scoreboard', 'Dressing', 'Museum', 'Parking'] as $part) {
                unset($full['Userstadium'][$part]);
            }
            $full['Userstadium']['Stadium'] = $stadium ?: [];
        }

        if (empty($full['Youthacademy'])) {
            $full['Youthacademy'] = [
                'id'                    => null,
                'transfer_youth_player' => null,
                'level'                 => null,
                'maintenance_coin'      => null,
                'maintenance_diamond'   => null,
                'fee_coin'              => null,
                'fee_diamond'           => null,
                'rnd'                   => null,
            ];
        }

        return $full;
    }

    /** Cake2 userProfile — flat Userbuilding row + nested parts (no Trainingground). */
    public function flattenUserBuildingForProfile(array $building): array
    {
        $flat = $building['Userbuilding'] ?? [];
        foreach (['Userstadium', 'Hospital', 'Transport', 'Rnd', 'Managebuilding', 'Transferbuilding'] as $key) {
            if (!empty($building[$key])) {
                $flat[$key] = $building[$key];
            }
        }
        if (isset($flat['Userstadium']) && is_array($flat['Userstadium'])) {
            $stadium = $flat['Userstadium'];
            $flat['Userstadium'] = [
                'id'             => $stadium['id'] ?? null,
                'stadium_id'     => $stadium['stadium_id'] ?? null,
                'pitchgrass_id'  => $stadium['pitchgrass_id'] ?? null,
                'seat_id'        => $stadium['seat_id'] ?? null,
                'restaurant_id'  => $stadium['restaurant_id'] ?? null,
                'scoreboard_id'  => $stadium['scoreboard_id'] ?? null,
                'dressing_id'    => $stadium['dressing_id'] ?? null,
                'museum_id'      => $stadium['museum_id'] ?? null,
                'parking_id'     => $stadium['parking_id'] ?? null,
                'Stadium'        => $stadium['Stadium'] ?? [],
            ];
        }

        return $flat;
    }

    /** Cake2 Match::findReadyMatcheById / matchDetail Userbuilding on User. */
    public function getUserBuildingForMatch($conn, int $userId, string $mode = 'ready'): array
    {
        $full = $this->getUserBuilding($conn, $userId);
        $ub = $full['Userbuilding'] ?? [];
        if ($ub === []) {
            return [];
        }

        $us = $full['Userstadium'] ?? null;
        if (is_array($us)) {
            $us = match ($mode) {
                'report' => $this->trimStadiumForMatchReport($us),
                'index'  => $this->trimStadiumForMatchIndex($us),
                default  => $this->trimStadiumForReadyMatch($us),
            };
        }

        $result = $ub;
        $result['Userstadium'] = $us;

        return $result;
    }

    public function trimStadiumForMatchIndex(array $us): array
    {
        $result = $us;
        if (!empty($us['Pitchgrass'])) {
            $result['Pitchgrass'] = ['reduce_injury' => $us['Pitchgrass']['reduce_injury'] ?? null];
        }
        if (!empty($us['Scoreboard'])) {
            $result['Scoreboard'] = ['distance_view' => $us['Scoreboard']['distance_view'] ?? null];
        }
        if (empty($result['pitchgrass_id'])) {
            unset($result['Pitchgrass']);
        }
        if (empty($result['seat_id'])) {
            unset($result['Seat']);
        }
        if (empty($result['restaurant_id'])) {
            unset($result['Restaurant']);
        }
        if (empty($result['scoreboard_id'])) {
            unset($result['Scoreboard']);
        }
        if (empty($result['dressing_id'])) {
            unset($result['Dressing']);
        }
        if (empty($result['museum_id'])) {
            unset($result['Museum']);
        }
        if (empty($result['parking_id'])) {
            unset($result['Parking']);
        }

        return $result;
    }

    private function trimStadiumForReadyMatch(array $us): array
    {
        $result = $us;
        foreach (['Pitchgrass' => ['reduce_injury'], 'Dressing' => ['recover_energy'], 'Scoreboard' => ['distance_view']] as $part => $fields) {
            if (empty($us[$part])) {
                if ($part === 'Dressing' && !empty($us['dressing_id'])) {
                    $result['Dressing'] = ['recover_energy' => null];
                } else {
                    unset($result[$part]);
                }
                continue;
            }
            $slice = [];
            foreach ($fields as $field) {
                $slice[$field] = $us[$part][$field] ?? null;
            }
            $result[$part] = $slice;
        }
        if (empty($us['Pitchgrass'])) {
            unset($result['Pitchgrass']);
        }
        if (empty($us['Seat'])) {
            unset($result['Seat']);
        }
        if (empty($us['Scoreboard'])) {
            unset($result['Scoreboard']);
        }
        unset($result['Restaurant'], $result['Museum'], $result['Parking']);

        return $result;
    }

    private function trimStadiumForMatchReport(array $us): array
    {
        $result = $us;
        if (!empty($us['Pitchgrass'])) {
            $result['Pitchgrass'] = ['reduce_injury' => $us['Pitchgrass']['reduce_injury'] ?? null];
        } else {
            unset($result['Pitchgrass']);
        }
        if (!empty($us['Scoreboard'])) {
            $result['Scoreboard'] = ['distance_view' => $us['Scoreboard']['distance_view'] ?? null];
        } else {
            unset($result['Scoreboard']);
        }
        if (!empty($us['Dressing'])) {
            $result['Dressing'] = ['recover_energy' => $us['Dressing']['recover_energy'] ?? null];
        } else {
            $result['Dressing'] = [];
        }
        if (empty($result['pitchgrass_id'])) {
            unset($result['Pitchgrass']);
        }
        if (empty($result['scoreboard_id'])) {
            unset($result['Scoreboard']);
        }
        if (empty($result['seat_id'])) {
            unset($result['Seat']);
        }
        if (empty($result['parking_id'])) {
            unset($result['Parking']);
        }
        foreach (['Museum', 'Restaurant'] as $part) {
            if (empty($result[$part])) {
                $result[$part] = [];
            }
        }

        return $result;
    }

    public function getMatchUserstaff($conn, int $userId): array
    {
        $us = $conn->execute('SELECT * FROM user_staffs WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$us) {
            return [];
        }

        $result = $us;
        if (!empty($us['bodybuildingtrainer_id'])) {
            $row = $conn->execute(
                'SELECT reduce_injury FROM bodybuilding_trainers WHERE id = ?',
                [(int)$us['bodybuildingtrainer_id']]
            )->fetch('assoc');
            if ($row) {
                $result['Bodybuildingtrainer'] = $row;
            }
        } else {
            $result['Bodybuildingtrainer'] = [];
        }

        return $result;
    }

    public function getUserStaff($conn, int $userId): array
    {
        $us = $conn->execute('SELECT * FROM user_staffs WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$us) {
            return [];
        }

        $result = ['Userstaff' => $us];

        if (!empty($us['trainer_id'])) {
            $r = $conn->execute('SELECT * FROM trainers WHERE id = ?', [(int)$us['trainer_id']])->fetch('assoc');
            if ($r) $result['Trainer'] = $r;
        }
        if (!empty($us['assistantcoach_id'])) {
            $r = $conn->execute('SELECT * FROM assistant_coaches WHERE id = ?', [(int)$us['assistantcoach_id']])->fetch('assoc');
            if ($r) $result['Assistantcoach'] = $r;
        }
        if (!empty($us['doctor_id'])) {
            $r = $conn->execute('SELECT * FROM doctors WHERE id = ?', [(int)$us['doctor_id']])->fetch('assoc');
            if ($r) $result['Doctor'] = $r;
        }
        if (!empty($us['bodybuildingtrainer_id'])) {
            $r = $conn->execute('SELECT * FROM bodybuilding_trainers WHERE id = ?', [(int)$us['bodybuildingtrainer_id']])->fetch('assoc');
            if ($r) $result['Bodybuildingtrainer'] = $r;
        }
        if (!empty($us['transfermanager_id'])) {
            $r = $conn->execute('SELECT * FROM transfer_managers WHERE id = ?', [(int)$us['transfermanager_id']])->fetch('assoc');
            if ($r) $result['Transfermanager'] = $r;
        }
        if (!empty($us['coachacademy_id'])) {
            $r = $conn->execute('SELECT * FROM coach_academies WHERE id = ?', [(int)$us['coachacademy_id']])->fetch('assoc');
            if ($r) $result['Coachacademy'] = $r;
        }

        return StaffCatalogService::formatUserStaff($result);
    }

    public function getFriendsList($conn, int $userId): array
    {
        $rows = $conn->execute(
            'SELECT * FROM friends WHERE requester_user_id = ? OR second_user_id = ? LIMIT 200',
            [$userId, $userId]
        )->fetchAll('assoc');

        $result = [];
        foreach ($rows as $row) {
            $isRequester  = (int)$row['requester_user_id'] === $userId;
            $otherUserId  = $isRequester ? (int)$row['second_user_id'] : (int)$row['requester_user_id'];

            $otherUser = $conn->execute(
                'SELECT u.id, u.teamname, u.hasphoto, t.id AS team_id FROM users u LEFT JOIN teams t ON t.user_id = u.id WHERE u.id = ?',
                [$otherUserId]
            )->fetch('assoc');

            if (!$otherUser) {
                continue;
            }

            $result[] = [
                'id'         => (int)$otherUser['id'],
                'teamname'   => $otherUser['teamname'],
                'hasphoto'   => (int)$otherUser['hasphoto'],
                'canApprove' => !$isRequester && (int)$row['state'] === 0,
                'teamId'     => $otherUser['team_id'] !== null ? (int)$otherUser['team_id'] : null,
                'request_id' => (int)$row['id'],
                'state'      => (int)$row['state'],
            ];
        }

        return $result;
    }

    public function getUserSponsor($conn, int $userId): ?array
    {
        $us = $conn->execute('SELECT * FROM user_sponsors WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$us) {
            return null;
        }

        $sponsor = $conn->execute('SELECT * FROM sponsors WHERE id = ?', [(int)$us['sponsor_id']])->fetch('assoc');

        return [
            'Usersponsor' => $us,
            'Sponsor'     => $sponsor ?: null,
        ];
    }

    private function countPendingFriendlyRequests($conn, int $teamId): int
    {
        $row = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM friendly_matches WHERE to_team_id = ? AND state = "pending"',
            [$teamId]
        )->fetch('assoc');

        return (int)($row['cnt'] ?? 0);
    }

    private function countUnreadMessages($conn, int $userId): int
    {
        $row = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM messages WHERE (receiver_user_id = ? AND receiverstate = 0) OR (sender_user_id = ? AND senderstate = 0)',
            [$userId, $userId]
        )->fetch('assoc');

        return (int)($row['cnt'] ?? 0);
    }

    private function getLeagueId($conn, int $teamId): int
    {
        $row = $conn->execute(
            'SELECT league_id FROM league_tables WHERE team_id = ? ORDER BY id DESC LIMIT 1',
            [$teamId]
        )->fetch('assoc');

        return $row ? (int)$row['league_id'] : -1;
    }

    private function calcTrainTime($conn, int $userId, int $teamId, array $userBuilding, array $userStaff): array
    {
        $trainerTrainTime       = (int)($userStaff['Trainer']['train_time'] ?? 0);
        $traininggroundTrainTime = (int)($userBuilding['Trainingground']['train_time'] ?? 0);

        $userRow  = $conn->execute('SELECT bought_train_time FROM users WHERE id = ?', [$userId])->fetch('assoc');
        $teamRow  = $conn->execute('SELECT used_bought_trained_time, player_trained_time FROM teams WHERE id = ?', [$teamId])->fetch('assoc');

        $boughtTrainTime      = (int)($userRow['bought_train_time'] ?? 0);
        $usedBoughtTrainTime  = (int)($teamRow['used_bought_trained_time'] ?? 0);
        $usedPlayerTrainTime  = (int)($teamRow['player_trained_time'] ?? 0);

        $remainBoughtTrainTime        = $boughtTrainTime - $usedBoughtTrainTime;
        $remainStaffBuildingTrainTime = $trainerTrainTime + $traininggroundTrainTime - $usedPlayerTrainTime;
        $remainTotalTrainTime         = $trainerTrainTime + $traininggroundTrainTime + $boughtTrainTime - $usedBoughtTrainTime - $usedPlayerTrainTime;

        return [
            'remainBoughtTrainTime'        => $remainBoughtTrainTime,
            'remainTotalTrainTime'          => $remainTotalTrainTime,
            'remainStaffBuildingTrainTime'  => $remainStaffBuildingTrainTime,
        ];
    }
}
