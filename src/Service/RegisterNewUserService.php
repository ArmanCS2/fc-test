<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Cake\Mailer\Mailer;
use Cake\ORM\TableRegistry;

class RegisterNewUserService
{
    private const SKILL = 30;
    private const CONFIDENCE = 70;
    private const SALARY = 300;
    private const BOT_TEAM_IDS = [10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22];

    // 14-team round-robin schedule (same as old League::getMatches(14, true))
    private const SUBLEAGUE_SCHEDULE = [
        [[1,14],[2,13],[3,12],[4,11],[5,10],[6,9],[7,8]],
        [[8,6],[9,5],[10,4],[11,3],[12,2],[13,1],[14,7]],
        [[1,12],[2,11],[3,10],[4,9],[5,8],[6,7],[13,14]],
        [[7,5],[8,4],[9,3],[10,2],[11,1],[12,13],[14,6]],
        [[1,10],[2,9],[3,8],[4,7],[5,6],[12,14],[13,11]],
        [[6,4],[7,3],[8,2],[9,1],[10,13],[11,12],[14,5]],
        [[1,8],[2,7],[3,6],[4,5],[11,14],[12,10],[13,9]],
        [[5,3],[6,2],[7,1],[8,13],[9,12],[10,11],[14,4]],
        [[1,6],[2,5],[3,4],[10,14],[11,9],[12,8],[13,7]],
        [[4,2],[5,1],[6,13],[7,12],[8,11],[9,10],[14,3]],
        [[1,4],[2,3],[9,14],[10,8],[11,7],[12,6],[13,5]],
        [[3,1],[4,13],[5,12],[6,11],[7,10],[8,9],[14,2]],
        [[1,2],[8,14],[9,7],[10,6],[11,5],[12,4],[13,3]],
        // leg 2
        [[3,13],[4,12],[5,11],[6,10],[7,9],[14,8],[2,1]],
        [[2,14],[9,8],[10,7],[11,6],[12,5],[13,4],[1,3]],
        [[5,13],[6,12],[7,11],[8,10],[14,9],[3,2],[4,1]],
        [[3,14],[10,9],[11,8],[12,7],[13,6],[1,5],[2,4]],
        [[7,13],[8,12],[9,11],[14,10],[4,3],[5,2],[6,1]],
        [[4,14],[11,10],[12,9],[13,8],[1,7],[2,6],[3,5]],
        [[9,13],[10,12],[14,11],[5,4],[6,3],[7,2],[8,1]],
        [[5,14],[12,11],[13,10],[1,9],[2,8],[3,7],[4,6]],
        [[11,13],[14,12],[6,5],[7,4],[8,3],[9,2],[10,1]],
        [[6,14],[13,12],[1,11],[2,10],[3,9],[4,8],[5,7]],
        [[14,13],[7,6],[8,5],[9,4],[10,3],[11,2],[12,1]],
        [[7,14],[1,13],[2,12],[3,11],[4,10],[5,9],[6,8]],
        [[8,7],[9,6],[10,5],[11,4],[12,3],[13,2],[14,1]],
    ];

    public function ensureSubLeagueForTeam(int $teamId): ?int
    {
        return $this->createSubLeague($teamId);
    }

    public function registerFull(array $data): array
    {
        $connection = TableRegistry::getTableLocator()->get('Users')->getConnection();

        try {
            $connection->begin();

            $time = time();
            $maintenanceTime = $time + 7 * 24 * 3600;

            $teamName = $data['teamname'] ?? null;
            if (!empty($data['username']) && empty($data['emailvalidationcode'])) {
                $data['emailvalidationcode'] = $this->createEmailValidationCode((string)$data['username']);
            }
            $userId = $this->saveUser($data, $time);
            $playerNames = $this->getPlayerNames();
            $playersData = $this->buildPlayersData($playerNames);
            $teamId = $this->saveTeam($userId, $teamName);
            $this->saveTeamStrategy($teamId);
            $playerIds = $this->savePlayers($teamId, $playersData);
            $stadiumId = $this->saveStadium();
            $this->saveBuilding($userId, $stadiumId, $maintenanceTime);
            $this->saveStaff($userId, $maintenanceTime);
            $this->saveTeamLogo($userId);
            $this->savePlayerLogos($playerIds);
            $leagueId = $this->createSubLeague($teamId);
            $this->saveTutorialMatch($teamId, $leagueId, $time);
            $this->saveFriendlyMatch($teamId, $time);

            $connection->commit();
            return ['status' => 'success', 'data' => null, 'message' => 'Done'];
        } catch (\Exception $e) {
            $connection->rollback();
            Log::error('registerFull failed: ' . $e->getMessage());
            return ['status' => 'fail', 'data' => null, 'message' => 'rollback'];
        }
    }

    public function createBot(int $userId, int $skill = 35): int
    {
        $connection = TableRegistry::getTableLocator()->get('Users')->getConnection();
        $connection->begin();

        try {
            $time = time();
            $maintenanceTime = $time + 7 * 86400;
            $botName = TableRegistry::getTableLocator()->get('Names')
                ->getRandomByType('team', 'Bot' . $userId);

            $users = TableRegistry::getTableLocator()->get('Users');
            $user = $users->newEntity([
                'id'           => $userId,
                'group_id'     => 6,
                'username'     => 'test' . $userId . '@test.com',
                'teamname'     => $botName,
                'password'     => '123456',
                'diamond'      => 20,
                'score'        => random_int(1, 100),
                'weeklyscore'  => random_int(1, 100),
                'registerdate' => $time,
                'state'        => 0,
                'language'     => 'fa',
            ], ['accessibleFields' => ['*' => true]]);
            $users->saveOrFail($user, ['checkRules' => false]);

            $playerNames = $this->getPlayerNames();
            $playersData = $this->buildPlayersData($playerNames, $skill);
            $teamId = $this->saveTeam($userId, $botName);
            $this->saveTeamStrategy($teamId);
            $playerIds = $this->savePlayers($teamId, $playersData);
            $stadiumId = $this->saveStadium();
            $this->saveBuilding($userId, $stadiumId, $maintenanceTime);
            $this->saveStaff($userId, $maintenanceTime);
            $this->saveTeamLogo($userId);
            $this->savePlayerLogos($playerIds);

            $connection->commit();

            return $userId;
        } catch (\Throwable $e) {
            $connection->rollback();
            throw $e;
        }
    }

    private function saveUser(array $data, int $time): int
    {
        $users = TableRegistry::getTableLocator()->get('Users');
        $user = $users->newEmptyEntity();
        $user->set('username', $data['username'] ?? null);
        $user->set('teamname', $data['teamname'] ?? null);
        $user->set('unique_id', $data['unique_id'] ?? null);
        $user->set('language', $data['language'] ?? 'fa');
        $user->set('diamond', 20);
        $user->set('ip', $this->getClientIp());
        $user->set('registerdate', $time);
        $user->set('state', 0);

        if (!empty($data['password'])) {
            $user->set('password', (string)$data['password']);
        }

        if (!empty($data['emailvalidationcode'])) {
            $user->set('emailvalidationcode', $data['emailvalidationcode']);
        }

        $users->saveOrFail($user, ['checkRules' => false]);
        return (int)$user->get('id');
    }

    private function getPlayerNames(): array
    {
        $players = TableRegistry::getTableLocator()->get('Players');
        $rows = $players->playerList();

        $names = ['GK' => [], 'DEF' => [], 'MID' => [], 'ATT' => []];
        foreach ($rows as $row) {
            $pos = $row->get('position');
            if (isset($names[$pos])) {
                $names[$pos][] = $row->get('name');
            }
        }

        shuffle($names['GK']);
        shuffle($names['DEF']);
        shuffle($names['MID']);
        shuffle($names['ATT']);

        return $names;
    }

    private function buildPlayersData(array $names, int $skill = self::SKILL): array
    {
        $s = $skill;
        $c = self::CONFIDENCE;
        $shirtNumbers = $this->uniqueRandomNumbers(1, 58, 23);

        // Define all 23 players (position, location, placex, placey, iscaptain, form, cond, nameKey)
        $defs = [
            ['GK', 'in',    1, 3, true,  rand(1,5), 100, 'GK', 0],
            ['GK', 'out',   0, 0, false, rand(1,5), 100, 'GK', 1],
            ['DEF','in',    2, 2, false, rand(1,5), 100, 'DEF', 0],
            ['DEF','in',    2, 4, false, rand(1,5), 100, 'DEF', 1],
            ['DEF','in',    3, 1, false, rand(1,5), 100, 'DEF', 2],
            ['DEF','in',    3, 5, false, rand(1,5), 100, 'DEF', 3],
            ['DEF','out',   0, 0, false, rand(1,5), 100, 'DEF', 4],
            ['DEF','out',   0, 0, false, rand(1,5), 100, 'DEF', 5],
            ['MID','bench', 0, 0, false, 5,         100, 'MID', 4],
            ['DEF','out',   0, 0, false, rand(1,5), 100, 'DEF', 7],
            ['MID','in',    5, 2, false, rand(1,5), 100, 'MID', 0],
            ['MID','in',    5, 4, false, rand(1,5), 100, 'MID', 1],
            ['MID','in',    6, 1, false, rand(1,5), 100, 'MID', 2],
            ['MID','in',    6, 5, false, 1,         60,  'MID', 3],
            ['DEF','bench', 0, 0, false, rand(1,5), 100, 'DEF', 6],
            ['MID','out',   0, 0, false, rand(1,5), 100, 'MID', 5],
            ['MID','out',   0, 0, false, rand(1,5), 100, 'MID', 6],
            ['ATT','in',    8, 2, false, rand(1,5), 100, 'ATT', 0],
            ['ATT','in',    8, 4, false, rand(1,5), 100, 'ATT', 1],
            ['ATT','out',   0, 0, false, rand(1,5), 100, 'ATT', 2],
            ['ATT','out',   0, 0, false, rand(1,5), 100, 'ATT', 3],
            ['ATT','out',   0, 0, false, rand(1,5), 100, 'ATT', 4],
            ['ATT','out',   0, 0, false, rand(1,5), 100, 'ATT', 5],
        ];

        $players = [];
        foreach ($defs as $i => [$pos, $loc, $px, $py, $cap, $form, $cond, $nameGroup, $nameIdx]) {
            $players[] = [
                'position'   => $pos,
                'name'       => $names[$nameGroup][$nameIdx] ?? 'Player',
                'age'        => rand(19, 24),
                'shirtnumber'=> $shirtNumbers[$i],
                'foot'       => ($i === 1 || $i === 20 || $i === 22) ? 'l' : 'r',
                'experience' => rand($s, $s + 5),
                'pacc'       => rand($s, $s + 5),
                'speed'      => rand($s, $s + 5),
                'power'      => rand($s, $s + 5),
                'accuracy'   => rand($s, $s + 5),
                'dexterity'  => rand($s, $s + 5),
                'placekick'  => rand($s, $s + 5),
                'tackling'   => rand($s, $s + 5),
                'curve'      => rand($s, $s + 5),
                'balance'    => rand($s, $s + 5),
                'amenity'    => rand($s, $s + 50),
                'control'    => rand($s, $s + 5),
                'marking'    => rand($s, $s + 5),
                'playmaking' => rand($s, $s + 5),
                'gktake'     => rand($s, $s + 5),
                'gkreflex'   => rand($s, $s + 5),
                'gkhandle'   => rand($s, $s + 5),
                'gkthrow'    => rand($s, $s + 5),
                'teamwork'   => rand($s, $s + 5),
                'confidence' => $c,
                'wfusage'    => rand($s, $s + 5),
                'stamina'    => rand($s, $s + 5),
                'potential'  => rand($s, $s + 5),
                'salary'     => self::SALARY,
                'form'       => $form,
                'cond'       => $cond,
                'injury'     => 0,
                'isretired'  => 0,
                'location'   => $loc,
                'placex'     => $px,
                'placey'     => $py,
                'iscaptain'  => $cap ? 1 : 0,
                'state'      => 1,
            ];
        }

        return $players;
    }

    private function saveTeam(int $userId, ?string $teamName): int
    {
        $shirtType = rand(1, 10);
        $homeColour = rand(1, 7);
        do {
            $awayColour = rand(1, 7);
        } while ($awayColour === $homeColour);

        $teams = TableRegistry::getTableLocator()->get('Teams');
        $team = $teams->newEmptyEntity();
        $team->set('user_id', $userId);
        $team->set('name', $teamName ?? '');
        $team->set('fanclub', rand(15800, 17000));
        $team->set('sponsor_id', 1);
        $team->set('homekit', "Shirt{$shirtType}-{$homeColour}.png");
        $team->set('awaykit', "Shirt{$shirtType}-{$awayColour}.png");
        $team->set('state', 1);
        $teams->saveOrFail($team, ['checkRules' => false]);
        return (int)$team->get('id');
    }

    private function saveTeamStrategy(int $teamId): void
    {
        $strategies = TableRegistry::getTableLocator()->get('TeamStrategies');
        $s = $strategies->newEmptyEntity();
        $s->set('team_id', $teamId);
        $s->set('strategy', 'default');
        $s->set('pressing', 14);
        $s->set('plsupport', 15);
        $s->set('suprange', 16);
        $s->set('defline', 17);
        $s->set('attdef', 5);
        $strategies->saveOrFail($s, ['checkRules' => false]);
    }

    private function savePlayers(int $teamId, array $playersData): array
    {
        $userPlayers = TableRegistry::getTableLocator()->get('UserPlayers');
        $ids = [];
        foreach ($playersData as $data) {
            $p = $userPlayers->newEmptyEntity();
            $p->set('team_id', $teamId);
            foreach ($data as $field => $value) {
                $p->set($field, $value);
            }
            $userPlayers->saveOrFail($p, ['checkRules' => false]);
            $ids[] = (int)$p->get('id');
        }
        return $ids;
    }

    private function saveStadium(): int
    {
        $stadiums = TableRegistry::getTableLocator()->get('UserStadiums');
        $s = $stadiums->newEmptyEntity();
        $s->set('stadium_id', 1);
        $s->set('pitchgrass_id', 1);
        $s->set('seat_id', 1);
        $s->set('scoreboard_id', 1);
        $s->set('parking_id', 1);
        $stadiums->saveOrFail($s, ['checkRules' => false]);
        return (int)$s->get('id');
    }

    private function saveBuilding(int $userId, int $stadiumId, int $maintenanceTime): void
    {
        $buildings = TableRegistry::getTableLocator()->get('UserBuildings');
        $b = $buildings->newEmptyEntity();
        $b->set('user_id', $userId);
        $b->set('userstadium_id', $stadiumId);
        $b->set('userstadium_maintenance_time', $maintenanceTime);
        $b->set('hospital_id', 1);
        $b->set('hospital_maintenance_time', $maintenanceTime);
        $b->set('trainingground_id', 1);
        $b->set('trainingground_maintenance_time', $maintenanceTime);
        $b->set('transport_id', 1);
        $b->set('transport_maintenance_time', $maintenanceTime);
        $b->set('rnd_id', 1);
        $b->set('rnd_maintenance_time', $maintenanceTime);
        $b->set('youthacademy_id', 0);
        $b->set('youthacademy_maintenance_time', 0);
        $b->set('managebuilding_id', 1);
        $b->set('managebuilding_maintenance_time', $maintenanceTime);
        $b->set('transferbuilding_id', 1);
        $b->set('transferbuilding_maintenance_time', $maintenanceTime);
        $buildings->saveOrFail($b, ['checkRules' => false]);
    }

    private function saveStaff(int $userId, int $maintenanceTime): void
    {
        $staffs = TableRegistry::getTableLocator()->get('UserStaffs');
        $s = $staffs->newEmptyEntity();
        $s->set('user_id', $userId);
        $s->set('trainer_id', 1);
        $s->set('trainer_salary_time', $maintenanceTime);
        $s->set('assistantcoach_id', 1);
        $s->set('assistantcoach_salary_time', $maintenanceTime);
        $s->set('doctor_id', 1);
        $s->set('doctor_salary_time', $maintenanceTime);
        $s->set('bodybuildingtrainer_id', 1);
        $s->set('bodybuildingtrainer_salary_time', $maintenanceTime);
        $s->set('transfermanager_id', 1);
        $s->set('transfermanager_salary_time', $maintenanceTime);
        $s->set('coachacademy_id', 1);
        $s->set('coachacademy_salary_time', $maintenanceTime);
        $staffs->saveOrFail($s, ['checkRules' => false]);
    }

    private function saveTeamLogo(int $userId): void
    {
        $logoDb = TableRegistry::getTableLocator()->get('TeamLogoDbs');
        $layoutData = $logoDb->getRandomLogo();
        if ($layoutData === null) {
            $layoutData = $this->fallbackTeamLogoLayout();
        }

        $logos = TableRegistry::getTableLocator()->get('TeamLogos');
        $existing = $logos->find()->where(['user_id' => $userId])->first();

        if ($existing) {
            $logos->updateAll(['layout_data' => $layoutData, 'updated_at' => time()], ['user_id' => $userId]);
        } else {
            $logo = $logos->newEmptyEntity();
            $logo->set('user_id', $userId);
            $logo->set('layout_data', $layoutData);
            $logo->set('layout_version', 1);
            $logo->set('updated_at', time());
            $logos->saveOrFail($logo, ['checkRules' => false]);
        }
    }

    private function savePlayerLogos(array $playerIds): void
    {
        $logoDb = TableRegistry::getTableLocator()->get('PlayerLogoDbs');
        $templates = $logoDb->getRandomFaces(count($playerIds));
        $logos = TableRegistry::getTableLocator()->get('UserPlayerLogos');

        foreach ($playerIds as $i => $playerId) {
            $layoutData = isset($templates[$i]['layout_data']) ? $templates[$i]['layout_data'] : null;
            if ($layoutData === null) {
                $layoutData = $this->fallbackPlayerLogoLayout();
            }

            $logo = $logos->newEmptyEntity();
            $logo->set('userplayer_id', $playerId);
            $logo->set('layout_data', $layoutData);
            $logo->set('layout_version', 1);
            $logo->set('updated_at', time());
            $logos->saveOrFail($logo, ['checkRules' => false]);
        }
    }

    private function createSubLeague(int $teamId): ?int
    {
        $leagues = TableRegistry::getTableLocator()->get('Leagues');
        $leagueTables = TableRegistry::getTableLocator()->get('LeagueTables');
        $matches = TableRegistry::getTableLocator()->get('Matches');

        $now = time();
        $startTime = $this->subLeagueCycleStart($now);
        $endTime = $startTime + (14 * 24 * 3600) - 60;
        $botTeams = self::BOT_TEAM_IDS;

        // Try to reuse an existing subleague at the next cycle start
        $connection = $leagues->getConnection();
        $existingMatch = $connection->execute(
            "SELECT m.league_id, m.home_team_id, m.away_team_id
             FROM matches m
             JOIN leagues l ON l.id = m.league_id
             WHERE l.starttime BETWEEN ? AND ?
               AND l.type = 'subleague'
               AND (m.home_team_id IN (" . implode(',', $botTeams) . ")
                    OR m.away_team_id IN (" . implode(',', $botTeams) . "))
             LIMIT 1",
            [$startTime - 3600, $startTime + 3600]
        )->fetch('assoc');

        if ($existingMatch) {
            $leagueId = (int)$existingMatch['league_id'];
            $botId = in_array((int)$existingMatch['home_team_id'], $botTeams)
                ? (int)$existingMatch['home_team_id']
                : (int)$existingMatch['away_team_id'];

            $leagueTables->updateAll(['team_id' => $teamId], ['league_id' => $leagueId, 'team_id' => $botId]);
            $matches->updateAll(['home_team_id' => $teamId], ['league_id' => $leagueId, 'home_team_id' => $botId]);
            $matches->updateAll(['away_team_id' => $teamId], ['league_id' => $leagueId, 'away_team_id' => $botId]);

            return $leagueId;
        }

        // Create a brand new subleague
        $settings = TableRegistry::getTableLocator()->get('Settings');
        $season = (int)($settings->getSetting('season') ?? 0);

        $league = $leagues->newEmptyEntity();
        $league->set('season', $season);
        $league->set('type', 'subleague');
        $league->set('division', 100);
        $league->set('grp', 1);
        $league->set('starttime', $startTime);
        $league->set('endtime', $endTime);
        $leagues->saveOrFail($league, ['checkRules' => false]);
        $leagueId = (int)$league->get('id');

        // All 14 teams: new team + 13 bots
        $allTeams = array_merge([$teamId], $botTeams);

        // Save league table entries
        foreach ($allTeams as $tid) {
            $row = $leagueTables->newEmptyEntity();
            $row->set('league_id', $leagueId);
            $row->set('team_id', $tid);
            $leagueTables->saveOrFail($row, ['checkRules' => false]);
        }

        // Generate fixture schedule
        $this->saveSubLeagueFixtures($leagueId, $allTeams, $season, $startTime, $endTime);

        return $leagueId;
    }

    private function saveSubLeagueFixtures(int $leagueId, array $teamList, int $season, int $startTime, int $endTime): void
    {
        $matches = TableRegistry::getTableLocator()->get('Matches');
        $baseTime = gmmktime(14, 30, 0, (int)gmdate('n', $startTime), (int)gmdate('j', $startTime), (int)gmdate('Y', $startTime));

        $dayOffset = 0;
        $hourOffset = 0;
        $weights = ['sunny' => 50, 'cloudy' => 25, 'rainy' => 15, 'snowy' => 10];

        foreach (self::SUBLEAGUE_SCHEDULE as $round) {
            $matchTime = $baseTime + ($dayOffset * 86400) + ($hourOffset * 14400);

            if ($matchTime > $endTime || $matchTime < $startTime) {
                if ((int)gmdate('N', $matchTime) === 5) {
                    $dayOffset++;
                    $hourOffset = 0;
                } else {
                    $hourOffset = 1 - $hourOffset;
                    if ($hourOffset === 0) {
                        $dayOffset++;
                    }
                }
                continue;
            }

            foreach ($round as [$homeIdx, $awayIdx]) {
                $homeTeam = $teamList[$homeIdx - 1];
                $awayTeam = $teamList[$awayIdx - 1];

                $m = $matches->newEmptyEntity();
                $m->set('league_id', $leagueId);
                $m->set('home_team_id', $homeTeam);
                $m->set('away_team_id', $awayTeam);
                $m->set('season', $season);
                $m->set('matchtype', 'subleague');
                $m->set('weather', $this->randomWeight($weights));
                $m->set('matchtime', $matchTime);
                $m->set('stadium_id', 1);
                $m->set('state', 0);
                $matches->saveOrFail($m, ['checkRules' => false]);
            }

            if ((int)gmdate('N', $matchTime) === 5) {
                $dayOffset++;
                $hourOffset = 0;
            } else {
                $hourOffset = 1 - $hourOffset;
                if ($hourOffset === 0) {
                    $dayOffset++;
                }
            }
        }
    }

    private function saveTutorialMatch(int $teamId, ?int $leagueId, int $time): void
    {
        $matches = TableRegistry::getTableLocator()->get('Matches');
        $m = $matches->newEmptyEntity();
        $m->set('home_team_id', $teamId);
        $m->set('away_team_id', 100);
        $m->set('league_id', $leagueId);
        $m->set('homekeepball', 54);
        $m->set('awaykeepball', 46);
        $m->set('goalshome', 2);
        $m->set('goalsaway', 1);
        $m->set('matchtype', 'tutorial');
        $m->set('weather', 'sunny');
        $m->set('matchtime', $time + 60);
        $m->set('applytime', $time + 300);
        $m->set('stadium_id', 1);
        $m->set('endtype', 'normal');
        $m->set('state', 2);
        $matches->saveOrFail($m, ['checkRules' => false]);
    }

    private function saveFriendlyMatch(int $teamId, int $time): void
    {
        $morningStart = mktime(17, 30, 0);
        $morningEnd   = mktime(18, 0, 0);
        $eveningStart = mktime(21, 30, 0);
        $eveningEnd   = mktime(22, 0, 0);

        if (($morningStart < $time && $time < $morningEnd) ||
            ($eveningStart < $time && $time < $eveningEnd)) {
            return;
        }

        $matches = TableRegistry::getTableLocator()->get('Matches');
        $m = $matches->newEmptyEntity();
        $m->set('home_team_id', $teamId);
        $m->set('away_team_id', 10);
        $m->set('matchtype', 'friendly');
        $m->set('season', 1);
        $m->set('weather', 'sunny');
        $m->set('matchtime', $time + 1800);
        $m->set('applytime', $time + 1830);
        $m->set('stadium_id', 1);
        $m->set('state', 0);
        $matches->saveOrFail($m, ['checkRules' => false]);
    }

    private function subLeagueCycleStart(int $now): int
    {
        return (int)gmmktime(0, 0, 0, (int)gmdate('n', $now), (int)gmdate('j', $now) + 1, (int)gmdate('Y', $now));
    }

    private function uniqueRandomNumbers(int $min, int $max, int $count): array
    {
        $numbers = range($min, $max);
        shuffle($numbers);
        return array_slice($numbers, 0, $count);
    }

    private function randomWeight(array $weights): string
    {
        $total = array_sum($weights);
        $rand = rand(1, $total);
        $cumulative = 0;
        foreach ($weights as $value => $weight) {
            $cumulative += $weight;
            if ($rand <= $cumulative) {
                return $value;
            }
        }
        return array_key_first($weights);
    }

    private function getClientIp(): string
    {
        return $_SERVER['HTTP_X_FORWARDED_FOR']
            ?? $_SERVER['HTTP_CLIENT_IP']
            ?? $_SERVER['REMOTE_ADDR']
            ?? '0.0.0.0';
    }

    private function createEmailValidationCode(string $username): string
    {
        $code = substr(md5((string)random_int(999, 999999999)), 0, 16);
        if ($this->isLocalRequest()) {
            return $code;
        }

        try {
            $domain = $_SERVER['HTTP_HOST'] ?? 'pro-fc.com';
            $activationLink = 'https://' . $domain . '/users/emailActivator/' . $code;
            $activationLinkCode = 'https://' . $domain . '/pages/activemail/';
            $body = '<p>Activation code: <strong>' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '</strong></p>'
                . '<p><a href="' . htmlspecialchars($activationLink, ENT_QUOTES, 'UTF-8') . '">Activate account</a></p>'
                . '<p>Or enter code at: ' . htmlspecialchars($activationLinkCode, ENT_QUOTES, 'UTF-8') . '</p>';
            $mailer = new Mailer('default');
            $mailer->setTo($username)
                ->setSubject('Activation Link Pro FC')
                ->setEmailFormat('html')
                ->deliver($body);
        } catch (\Exception $e) {
            Log::error('register activation email failed: ' . $e->getMessage());
        }

        return $code;
    }

    private function isLocalRequest(): bool
    {
        $addr = $_SERVER['SERVER_ADDR'] ?? '';
        if ($addr === '127.0.0.1' || $addr === '::1') {
            return true;
        }
        $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));

        return str_contains($host, 'localhost') || str_contains($host, '127.0.0.1');
    }

    private function fallbackTeamLogoLayout(): string
    {
        return json_encode([
            'version' => 1,
            'layout_type' => 'team_logo',
            'items' => [
                ['item_id' => 'Circle1', 'item_type' => 'Circle', 'x' => 0, 'y' => 0, 'z' => 0, 'scale' => 1, 'rotation' => 0, 'color' => '#FF0000FF'],
            ],
        ]);
    }

    private function fallbackPlayerLogoLayout(): string
    {
        return json_encode([
            'version' => 1,
            'layout_type' => 'player_face',
            'items' => [
                ['item_id' => 'Face1', 'item_type' => 'Face'],
            ],
        ]);
    }
}
