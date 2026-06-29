<?php
declare(strict_types=1);

namespace App\Controller;

class TeamsController extends AppController
{
    use GameWebTrait;
    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId];
    }

    public function getTeamInfo(?int $matchId = null)
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $teamId = $auth['teamId'];
        $userId = $auth['userId'];

        // teams → ORM
        $team = $this->fetchTable('Teams')->find()
            ->where(['id' => $teamId])
            ->enableHydration(false)->first();

        if (!$team) {
            $this->jsonFail('Team not found');
            return;
        }
        unset($team['team_trained_time']);

        // user_players → ORM
        $players = $this->fetchTable('UserPlayers')->find()
            ->where(['team_id' => $teamId, 'isretired' => 0])
            ->enableHydration(false)->all()->toList();

        // user_player_cards → ORM
        $playerIds = array_column($players, 'id');
        $cardsByPlayer = [];
        if (!empty($playerIds)) {
            $cards = $this->fetchTable('UserPlayerCards')->find()
                ->where(['userplayer_id IN' => $playerIds])
                ->enableHydration(false)->all()->toList();
            foreach ($cards as $card) {
                $cardsByPlayer[(int)$card['userplayer_id']][] = $card;
            }
        }

        $playerList = [];
        foreach ($players as $p) {
            $row = $p;
            $row['Userplayercard'] = $cardsByPlayer[(int)$p['id']] ?? [];
            $playerList[] = $row;
        }

        // team_strategies → ORM
        $strategy = $this->fetchTable('TeamStrategies')->find()
            ->where(['team_id' => $teamId])
            ->enableHydration(false)->first();

        // user_staffs → ORM (reading assistantcoach_id)
        $assistantCoach = null;
        $staffRow = $this->fetchTable('UserStaffs')->find()
            ->select(['assistantcoach_id'])
            ->where(['user_id' => $userId])
            ->enableHydration(false)->first();
        if ($staffRow && !empty($staffRow['assistantcoach_id'])) {
            // assistant_coaches → ORM
            $assistantCoach = $this->fetchTable('AssistantCoaches')->find()
                ->where(['id' => (int)$staffRow['assistantcoach_id']])
                ->enableHydration(false)->first();
        }

        $data = [
            'Team'           => $team,
            'Userplayer'     => $playerList,
            'Teamstrategy'   => $strategy ?: null,
            'assistantcoach' => $assistantCoach,
            'autosave'       => null,
            'matchId'        => $matchId,
            'serverTime'     => time(),
        ];

        $response = ['status' => 'success', 'message' => __('Done'), 'data' => $data];
        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask('Teams', 'getTeamInfo', null, $userId);
        if ($task && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            $response['tasks'] = $tasksTable->getActiveTaskOfUser($userId, 0, 1);
        }

        if ($this->isLegacyApiRequest()) {
            $this->set('response', $response);

            return;
        }

        $this->viewBuilder()->setLayout('default');
        $this->set('response', $response);
    }

    public function teamStrategy()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $teamId = $auth['teamId'];
        $strategy = (array)(json_decode((string)$this->request->getData('strategy'), true) ?? []);

        $validStrategies = ['default', 'corner', 'inside', 'counter', 'longball'];
        $strategyName = strtolower((string)($strategy['strategy'] ?? 'default'));
        if (!in_array($strategyName, $validStrategies, true)) {
            $this->jsonFail('Invalid strategy');
            return;
        }

        $fields = [
            'strategy'  => $strategyName,
            'pressing'  => (int)($strategy['pressing'] ?? 10),
            'plsupport' => (int)($strategy['plsupport'] ?? 10),
            'suprange'  => (int)($strategy['suprange'] ?? 10),
            'defline'   => (int)($strategy['defline'] ?? 10),
            'attdef'    => (int)($strategy['attdef'] ?? 10),
        ];

        $this->fetchTable('TeamStrategies')->updateAll($fields, ['team_id' => $teamId]);
        $this->fetchTable('Matches')->unsetFutureMatchResults($teamId);

        $this->jsonSuccess(null);
    }

    public function updateGamePlan()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $teamId = $auth['teamId'];

        $lineUpJson     = (string)$this->request->getData('lineUp', '{}');
        $subsJson       = (string)$this->request->getData('substitutes', '[]');
        $kicktakersJson = (string)$this->request->getData('kicktakers', '{}');
        $strategyJson   = (string)$this->request->getData('strategy', '{}');
        $isCaptain      = (int)$this->request->getData('isCaptian');
        $matchId        = (int)$this->request->getData('matchId');

        $lineUp      = (array)(json_decode($lineUpJson, true) ?? []);
        $substitutes = (array)(json_decode($subsJson, true) ?? []);
        $kicktakers  = (array)(json_decode($kicktakersJson, true) ?? []);
        $strategy    = (array)(json_decode($strategyJson, true) ?? []);

        $validStrategies = ['default' => true, 'corner' => true, 'inside' => true, 'counter' => true, 'longball' => true];
        $strategyName = (string)($strategy['strategy'] ?? 'default');
        if (!array_key_exists($strategyName, $validStrategies)) {
            $this->rawBody(json_encode('error2'));
            return;
        }

        if (count($lineUp) < 7 || count($lineUp) > 11) {
            $this->jsonFail('The Team can not have less than 7 players or more than 11 players');
            return;
        }

        if (count($substitutes) > 7) {
            $this->jsonFail('Too many substitutes');
            return;
        }

        $squad      = array_merge(array_keys($lineUp), $substitutes);
        $squadCount = count($squad);

        // user_players count → ORM
        if ($squadCount > 0) {
            $validCount = $this->fetchTable('UserPlayers')->find()
                ->where(['team_id' => $teamId, 'injury' => 0, 'suspended' => 0, 'id IN' => $squad])
                ->count();
            if ($validCount !== $squadCount) {
                $this->jsonFail('Squad contains injured or suspended players');
                return;
            }
        }

        $strategyFields = [
            'strategy'  => $strategyName,
            'pressing'  => (int)($strategy['pressing'] ?? 10),
            'plsupport' => (int)($strategy['plsupport'] ?? 10),
            'suprange'  => (int)($strategy['suprange'] ?? 10),
            'defline'   => (int)($strategy['defline'] ?? 10),
            'attdef'    => (int)($strategy['attdef'] ?? 10),
            'RC'        => (int)($kicktakers['RC'] ?? 0),
            'LC'        => (int)($kicktakers['LC'] ?? 0),
            'LFK'       => (int)($kicktakers['LFK'] ?? 0),
            'SFK'       => (int)($kicktakers['SFK'] ?? 0),
            'PK'        => (int)($kicktakers['PK'] ?? 0),
            'ATT'       => (int)($kicktakers['ATT'] ?? 0),
        ];

        if ($matchId > 0) {
            // matches → ORM
            $matchOk = $this->fetchTable('Matches')->find()
                ->where([
                    'id'    => $matchId,
                    'state' => 0,
                    'OR'    => ['home_team_id' => $teamId, 'away_team_id' => $teamId],
                ])
                ->count() > 0;

            if (!$matchOk) {
                $this->jsonFail('Match is started or finished');
                return;
            }

            // match_user_player_places → ORM
            $placesTable = $this->fetchTable('MatchUserPlayerPlaces');
            $placesTable->deleteAll(['match_id' => $matchId, 'team_id' => $teamId]);

            foreach ($lineUp as $playerId => $position) {
                [$x, $y] = explode(',', $position);
                $placesTable->save($placesTable->newEntity([
                    'userplayer_id' => (int)$playerId,
                    'team_id'       => $teamId,
                    'match_id'      => $matchId,
                    'location'      => 'in',
                    'placex'        => (int)$x,
                    'placey'        => (int)$y,
                    'iscaptain'     => ((int)$playerId === $isCaptain ? 1 : 0),
                    'overall_power' => 0,
                ]));
            }
            foreach ($substitutes as $playerId) {
                $placesTable->save($placesTable->newEntity([
                    'userplayer_id' => (int)$playerId,
                    'team_id'       => $teamId,
                    'match_id'      => $matchId,
                    'location'      => 'bench',
                    'placex'        => null,
                    'placey'        => null,
                    'iscaptain'     => 0,
                    'overall_power' => 0,
                ]));
            }

            // match_team_strategies → ORM
            $stratTable = $this->fetchTable('MatchTeamStrategies');
            $stratTable->deleteAll(['match_id' => $matchId, 'team_id' => $teamId]);
            $stratTable->save($stratTable->newEntity(array_merge(
                $strategyFields,
                ['team_id' => $teamId, 'match_id' => $matchId]
            )));
        } else {
            // user_players bulk reset → ORM updateAll
            $playersTable = $this->fetchTable('UserPlayers');
            $playersTable->updateAll(
                ['placex' => null, 'placey' => null, 'location' => 'out', 'iscaptain' => 0],
                ['team_id' => $teamId]
            );

            foreach ($lineUp as $playerId => $position) {
                [$x, $y] = explode(',', $position);
                $playersTable->updateAll(
                    ['location' => 'in', 'placex' => (int)$x, 'placey' => (int)$y, 'iscaptain' => ((int)$playerId === $isCaptain ? 1 : 0)],
                    ['id' => (int)$playerId, 'team_id' => $teamId]
                );
            }

            foreach ($substitutes as $playerId) {
                $playersTable->updateAll(
                    ['location' => 'bench', 'placex' => null, 'placey' => null],
                    ['id' => (int)$playerId, 'team_id' => $teamId]
                );
            }

            // team_strategies → ORM updateAll
            $this->fetchTable('TeamStrategies')->updateAll($strategyFields, ['team_id' => $teamId]);
            $this->fetchTable('Matches')->unsetFutureMatchResults($teamId);
        }

        $hasSwaped = $this->request->getData('hasSwaped') === 'true';
        if ($hasSwaped) {
            $tasksTable = $this->fetchTable('UserTasks');
            $task = $tasksTable->hasTask('Teams', 'updateGamePlan', null, $auth['userId']);
            if ($task && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
                $this->set('response', [
                    'status'  => 'success',
                    'message' => __('Done'),
                    'data'    => null,
                    'tasks'   => $tasksTable->getActiveTaskOfUser($auth['userId'], 0, 1),
                ]);

                return;
            }
        }

        $this->jsonSuccess(null);
    }

    public function teamAbilityChart()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $teamId  = $auth['teamId'];
        $ability = (string)$this->request->getData('ability');

        // team_train_charts → ORM
        $charts = $this->fetchTable('TeamTrainCharts')->find()
            ->where(['team_id' => $teamId, 'ability' => $ability])
            ->orderBy(['time' => 'ASC'])
            ->enableHydration(false)->all()->toList();

        $this->jsonSuccess($charts);
    }

    public function tacticExplainState()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userId = $auth['userId'];
        $response = ['status' => 'success', 'message' => 'Done'];

        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask('Teams', 'tacticexplainstate', -1, $userId);
        if ($task && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            $response['tasks'] = $tasksTable->getActiveTaskOfUser($userId, 0, 1);
        }

        $this->set('response', $response);
    }
}
