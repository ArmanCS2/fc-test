<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Datasource\ConnectionManager;

class UserProfileService
{
    public function getProfile(int $userId): ?array
    {
        $conn = ConnectionManager::get('game');

        $user = $conn->execute(
            'SELECT id, teamname, score, weeklyscore, reputation FROM users WHERE id = ?',
            [$userId]
        )->fetch('assoc');

        if (!$user) {
            return null;
        }

        $team = $conn->execute('SELECT * FROM teams WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$team) {
            return null;
        }

        $teamId = (int)$team['id'];

        // Aggregate league stats
        $stats = $conn->execute(
            'SELECT SUM(win) AS win, SUM(draw) AS draw, SUM(loss) AS loss, SUM(goalsfor) AS goalsfor, SUM(goalsagainst) AS goalsagainst FROM league_tables WHERE team_id = ?',
            [$teamId]
        )->fetch('assoc');

        // Trophy counts
        $trophyRows = $conn->execute('SELECT trophy FROM user_trophies WHERE user_id = ?', [$userId])->fetchAll('assoc');
        $trophies   = ['league_first_place' => 0, 'league_second_place' => 0, 'league_third_place' => 0, 'league_winner_of_winner' => 0, 'league_friendly' => 0, 'knockout' => 0];
        foreach ($trophyRows as $t) {
            if (isset($trophies[$t['trophy']])) {
                $trophies[$t['trophy']]++;
            }
        }

        // Friendly match count
        $friendlyRow = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM matches WHERE (home_team_id = ? OR away_team_id = ?) AND matchtype = "friendly"',
            [$teamId, $teamId]
        )->fetch('assoc');

        // Last 6 matches
        $matches = $this->loadLastMatches($conn, $teamId);

        // Players
        $players = $conn->execute(
            'SELECT * FROM user_players WHERE team_id = ? AND isretired = 0',
            [$teamId]
        )->fetchAll('assoc');

        $dynamicService = new DynamicLoadingService();
        $userBuilding   = $dynamicService->flattenUserBuildingForProfile(
            $dynamicService->getUserBuilding($conn, $userId)
        );
        $userSponsor    = $dynamicService->getUserSponsor($conn, $userId);
        if (is_array($userSponsor) && isset($userSponsor['Usersponsor'])) {
            $userSponsor = array_merge($userSponsor['Usersponsor'], [
                'Sponsor' => $userSponsor['Sponsor'] ?? null,
            ]);
        }
        $friendsList    = $dynamicService->getFriendsList($conn, $userId);

        // Rankings
        $rankings = $conn->execute(
            'SELECT * FROM user_rankings WHERE user_id = ? ORDER BY id DESC',
            [$userId]
        )->fetchAll('assoc');

        // Score ranks
        $totalRankRow = $conn->execute('SELECT COUNT(*) AS cnt FROM users WHERE score > ?', [(int)$user['score']])->fetch('assoc');
        $totalRank    = (int)($totalRankRow['cnt'] ?? 0) + 1;

        $weeklyRank = 0;
        if ((int)$user['weeklyscore'] > 0) {
            $weeklyRankRow = $conn->execute('SELECT COUNT(*) AS cnt FROM users WHERE weeklyscore > ?', [(int)$user['weeklyscore']])->fetch('assoc');
            $weeklyRank    = (int)($weeklyRankRow['cnt'] ?? 0) + 1;
        }

        return [
            'User' => array_merge($user, [
                'totalrank'  => $totalRank,
                'weeklyrank' => $weeklyRank,
            ]),
            'Team' => [
                'Userplayer' => $players,
                'Match'      => $matches,
                'info'       => $this->buildTeamInfoBlock($teamId, $team, $stats, $trophies, $friendlyRow),
            ],
            'Userbuilding' => $userBuilding,
            'Usersponsor'  => $userSponsor,
            'Userranking'  => $rankings,
            'friends'      => $friendsList,
            'servertime'   => time(),
        ];
    }

    /** Cake2 LeaguetablesController::managerMobile userProfile (no Match/Userplayer/buildings). */
    public function getManagerMobileProfile(int $userId): ?array
    {
        $conn = ConnectionManager::get('game');

        $user = $conn->execute(
            'SELECT id, teamname, score, weeklyscore, reputation FROM users WHERE id = ?',
            [$userId]
        )->fetch('assoc');

        if (!$user) {
            return null;
        }

        $team = $conn->execute('SELECT * FROM teams WHERE user_id = ?', [$userId])->fetch('assoc');
        if (!$team) {
            return null;
        }

        $teamId = (int)$team['id'];

        $stats = $conn->execute(
            'SELECT SUM(win) AS win, SUM(draw) AS draw, SUM(loss) AS loss, SUM(goalsfor) AS goalsfor, SUM(goalsagainst) AS goalsagainst FROM league_tables WHERE team_id = ?',
            [$teamId]
        )->fetch('assoc');

        $trophyRows = $conn->execute('SELECT trophy FROM user_trophies WHERE user_id = ?', [$userId])->fetchAll('assoc');
        $trophies   = ['league_first_place' => 0, 'league_second_place' => 0, 'league_third_place' => 0, 'league_winner_of_winner' => 0, 'league_friendly' => 0, 'knockout' => 0];
        foreach ($trophyRows as $t) {
            if (isset($trophies[$t['trophy']])) {
                $trophies[$t['trophy']]++;
            }
        }

        $friendlyRow = $conn->execute(
            'SELECT COUNT(*) AS cnt FROM matches WHERE (home_team_id = ? OR away_team_id = ?) AND matchtype = "friendly"',
            [$teamId, $teamId]
        )->fetch('assoc');

        $rankings = $conn->execute(
            'SELECT * FROM user_rankings WHERE user_id = ? ORDER BY id DESC',
            [$userId]
        )->fetchAll('assoc');

        $totalRankRow = $conn->execute('SELECT COUNT(*) AS cnt FROM users WHERE score > ?', [(int)$user['score']])->fetch('assoc');
        $totalRank    = (int)($totalRankRow['cnt'] ?? 0) + 1;

        $weeklyRank = 0;
        if ((int)$user['weeklyscore'] > 0) {
            $weeklyRankRow = $conn->execute('SELECT COUNT(*) AS cnt FROM users WHERE weeklyscore > ?', [(int)$user['weeklyscore']])->fetch('assoc');
            $weeklyRank    = (int)($weeklyRankRow['cnt'] ?? 0) + 1;
        }

        $profile = [
            'User' => array_merge($user, [
                'totalrank'  => $totalRank,
                'weeklyrank' => $weeklyRank,
            ]),
            'Team' => [
                'info' => $this->buildTeamInfoBlock($teamId, $team, $stats, $trophies, $friendlyRow),
            ],
            'Userranking' => $rankings,
            'servertime'  => time(),
        ];

        return DynamicLogoService::attachTeamLogoToUserProfile($profile);
    }

    private function buildTeamInfoBlock(int $teamId, array $team, array $stats, array $trophies, array $friendlyRow): array
    {
        return [
            'id'                      => $teamId,
            'win'                     => (int)($stats['win'] ?? 0),
            'draw'                    => (int)($stats['draw'] ?? 0),
            'loss'                    => (int)($stats['loss'] ?? 0),
            'goalsfor'                => (int)($stats['goalsfor'] ?? 0),
            'goalsagainst'            => (int)($stats['goalsagainst'] ?? 0),
            'homekit'                 => $team['homekit'],
            'awaykit'                 => $team['awaykit'],
            'hasphoto'                => (int)$team['hasphoto'],
            'fanclub'                 => (int)$team['fanclub'],
            'fanhappiness'            => (int)$team['fanhappiness'],
            'league_first_place'      => $trophies['league_first_place'],
            'league_second_place'     => $trophies['league_second_place'],
            'league_third_place'      => $trophies['league_third_place'],
            'league_winner_of_winner' => $trophies['league_winner_of_winner'],
            'league_friendly'         => $trophies['league_friendly'],
            'friendlyMatch'           => (int)($friendlyRow['cnt'] ?? 0),
            'knockout'                => $trophies['knockout'],
        ];
    }

    private function loadLastMatches($conn, int $teamId): array
    {
        $rows = $conn->execute(
            'SELECT * FROM matches WHERE (home_team_id = ? OR away_team_id = ?) ORDER BY id DESC LIMIT 6',
            [$teamId, $teamId]
        )->fetchAll('assoc');

        $result = [];
        foreach ($rows as $row) {
            $home = $conn->execute(
                'SELECT t.id, t.user_id, u.id AS user_user_id, u.teamname FROM teams t JOIN users u ON u.id = t.user_id WHERE t.id = ?',
                [(int)$row['home_team_id']]
            )->fetch('assoc');
            $away = $conn->execute(
                'SELECT t.id, t.user_id, u.id AS user_user_id, u.teamname FROM teams t JOIN users u ON u.id = t.user_id WHERE t.id = ?',
                [(int)$row['away_team_id']]
            )->fetch('assoc');

            $row['Home'] = $home ? [
                'id'      => (int)$home['id'],
                'user_id' => (int)$home['user_id'],
                'User'    => [
                    'id'       => (int)$home['user_user_id'],
                    'teamname' => $home['teamname'],
                ],
            ] : null;
            $row['Away'] = $away ? [
                'id'      => (int)$away['id'],
                'user_id' => (int)$away['user_id'],
                'User'    => [
                    'id'       => (int)$away['user_user_id'],
                    'teamname' => $away['teamname'],
                ],
            ] : null;
            $result[]    = $row;
        }

        return $result;
    }
}
