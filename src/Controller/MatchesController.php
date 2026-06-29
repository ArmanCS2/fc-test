<?php
declare(strict_types=1);

namespace App\Controller;

use App\Engine\EngineRuntime;
use App\Service\CoachOrderService;
use App\Service\DynamicLogoService;
use App\Service\DynamicLoadingService;
use App\Service\MatchApplyService;
use App\Service\MatchDetailService;
use App\Service\MatchEngineService;
use App\Service\MatchLiveReportService;
use Cake\Datasource\ConnectionManager;
use Cake\Log\Log;

class MatchesController extends AppController
{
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

    public function matchInfo()
    {
        $matchId = (int)$this->request->getData('matchId');
        $detail = (new MatchDetailService())->matchDetail($matchId);

        if (!$detail || empty($detail['Match']['id'])) {
            $this->jsonFail('no match by this id');
            return;
        }

        $this->jsonSuccess($detail);
    }

    public function index(int $matchId)
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $matchInfo = (new MatchDetailService())->matchDetail($matchId, false, 'index');
        if (!$matchInfo || empty($matchInfo['Match']['id'])) {
            $this->set('response', [
                'status' => 'fail',
                'data' => 1,
                'message' => __('no match report with this input'),
            ]);
            return;
        }

        $detail = new MatchDetailService();
        $stadium = $detail->cleanStadiumForIndex(
            $matchInfo['Home']['User']['Userbuilding']['Userstadium'] ?? null
        );

        unset($matchInfo['Home']['User']['Userbuilding'], $matchInfo['Away']['User']['Userbuilding']);
        unset($matchInfo['League']);

        if (is_array($stadium)) {
            $matchInfo['stadium'] = $stadium;
        }

        $this->jsonSuccess($matchInfo);
    }

    public function report(?int $matchId = null)
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        if (!$matchId) {
            $matchId = $this->fetchTable('Matches')->tutorialMatchId($auth['teamId']);
        }
        if (!$matchId) {
            $this->set('response', ['status' => 'fail', 'message' => 'no match report with this input', 'data' => 1]);
            return;
        }

        $matchInfo = (new MatchDetailService())->findReadyMatchById($matchId);
        if (!$matchInfo) {
            $this->set('response', ['status' => 'fail', 'message' => 'no match report with this input', 'data' => 1]);
            return;
        }

        unset($matchInfo['League']);
        $teamId = $auth['teamId'];
        foreach (['goalshome', 'goalsaway', 'penaltieshome', 'penaltiesaway', 'endtype'] as $field) {
            unset($matchInfo['Match'][$field]);
        }

        $homeId = (int)($matchInfo['Match']['home_team_id'] ?? 0);
        $awayId = (int)($matchInfo['Match']['away_team_id'] ?? 0);
        if ($homeId === $teamId) {
            unset($matchInfo['Away']['User'], $matchInfo['Away']['Teamstrategy']);
        } elseif ($awayId === $teamId) {
            unset($matchInfo['Home']['User'], $matchInfo['Home']['Teamstrategy']);
        } else {
            unset(
                $matchInfo['Away']['User'],
                $matchInfo['Away']['Teamstrategy'],
                $matchInfo['Home']['User'],
                $matchInfo['Home']['Teamstrategy']
            );
        }

        $subs = $this->fetchTable('MatchSubstitutes')->getSubstitute($matchId);
        $stops = $this->fetchTable('MatchStops')->matchStops($matchId);
        $matchInfo['substitute'] = $subs;
        $matchInfo['matchstop'] = array_map(fn($row) => $row['Matchestop'], $stops);
        $matchInfo['serverTime'] = time();

        $response = ['status' => 'success', 'message' => 'Done', 'data' => $matchInfo];
        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask('Matches', 'report', null, $auth['userId']);
        if ($task && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            $response['tasks'] = $tasksTable->getActiveTaskOfUser($auth['userId'], 0, 1);
        }
        $this->set('response', $response);
    }

    /**
     * Tutorial report finish (web report.js + quest task).
     */
    public function reportFinish(): void
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $matchId = (int)$this->request->getData('matchId');
        $match = $this->fetchTable('Matches')->find()
            ->where(['Matches.id' => $matchId])
            ->enableHydration(false)
            ->first();

        $response = ['status' => 'success', 'message' => __('Done')];
        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask('Matches', 'reportFinish', null, $auth['userId']);
        $hasFeature = true;
        if ($task && is_array($match) && !empty($task['Questtask']['feature'])) {
            $parts = explode(' ', (string)$task['Questtask']['feature'], 2);
            $field = $parts[0] ?? '';
            $operand = $parts[1] ?? '';
            $hasFeature = $this->questHasFeature(
                $match[$field] ?? null,
                $operand,
                $task['Questtask']['feature_value'] ?? null
            );
        }
        if ($task && $hasFeature && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            $response['tasks'] = $tasksTable->getActiveTaskOfUser($auth['userId'], 0, 1);
        }

        $this->set('response', $response);
    }

    public function getRecentMatch()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $start = (int)$this->request->getData('start');
        $length = (int)$this->request->getData('length');
        $data = $this->fetchTable('Matches')->getRecentMatches($auth['teamId'], $start, $length);
        $this->jsonSuccess($data);
    }

    public function liveReport()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $teamId = $auth['teamId'];
        $userId = $auth['userId'];
        $matchId = (int)$this->request->getData('matchId');
        $matchesTable = $this->fetchTable('Matches');
        $liveReportService = new MatchLiveReportService();

        if ($matchId === -1) {
            $matchId = $matchesTable->tutorialMatchId($teamId) ?? 0;
        }

        $simple = $matchesTable->matchInfoSimple($matchId, 150);
        if (!$simple || empty($simple['Match'])) {
            $this->jsonFail('no match report with this input');
            return;
        }

        $match = $simple['Match'];
        if ((int)($match['state'] ?? 0) === 0) {
            $this->jsonFail('Match not started yet');
            return;
        }

        $season = ($match['season'] !== null && $match['season'] !== '') ? $match['season'] : 0;
        $matchType = (string)($match['matchtype'] ?? '');
        $homeId = (int)($match['home_team_id'] ?? 0);
        $awayId = (int)($match['away_team_id'] ?? 0);
        $path = WWW_ROOT . 'files' . DS . 'matches' . DS . $season . DS . $matchType . DS . $matchId;

        Log::debug('[liveReport] matchId=' . $matchId . ' path=' . $path . ' exists=' . (is_file($path) ? 'yes' : 'no'));

        if ($matchType === 'tutorial') {
            try {
                $tutorial = $liveReportService->buildTutorialPayload($userId, $teamId);
                $liveReportData = $tutorial['matchInfo'];
                $userplayerConditions = $tutorial['condInfo'];
            } catch (\Throwable $e) {
                $this->jsonFail('Match not started yet');
                return;
            }
        } elseif (is_file($path)) {
            $liveReportData = json_decode((string)file_get_contents($path));
            $userplayerConditions = $this->fetchTable('UserPlayerAfterMatchConditions')
                ->underplayedMatchConditionTeamSeparated($matchId, $homeId, $awayId);
        } else {
            $this->jsonFail('Match not exist');
            return;
        }

        if ($liveReportData === false || $liveReportData === null) {
            $this->jsonFail('Match not started yet');
            return;
        }

        $matchInfo = (new MatchDetailService())->findReadyMatchById($matchId);
        if (!$matchInfo) {
            $this->jsonFail('no match report with this input');
            return;
        }

        $matchInfo = $liveReportService->reFormMatchInfo($matchInfo);
        $allPlayers = array_merge($matchInfo['homeUserPlayers'], $matchInfo['awayUserPlayers']);
        $userplayerFaceById = DynamicLogoService::getPlayerLogosByUserplayerIds(
            $liveReportService->extractUserplayerIds($allPlayers)
        );

        if ($matchType === 'tutorial' && isset($matchInfo['homeUserPlayers'][9])) {
            $matchInfo['homeUserPlayers'][9]['cond'] = 100;
        }

        $this->jsonSuccess([
            'matchInfo'            => $matchInfo,
            'liveReportData'       => $liveReportData,
            'userplayerConditions' => $userplayerConditions,
            'userplayerFaces'      => array_values($userplayerFaceById),
        ]);
    }

    public function liveMatchFinished()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $matchId = (int)$this->request->getData('matchId');
        (new MatchApplyService())->applyMatchesByController($matchId);
        $this->jsonSuccess(null);
    }

    public function matchRunnerManualParser()
    {
        set_time_limit(10);
        $matchId = (int)$this->request->getData('matchId');
        EngineRuntime::defineConstants(true);

        $matchInfo = (new MatchDetailService())->findReadyMatchById($matchId);
        $this->jsonSuccess($matchInfo);
    }

    public function matchRunnerAdmin()
    {
        ini_set('memory_limit', '2048M');
        set_time_limit(200);

        $matchId = (int)$this->request->getData('matchId');
        $matchInfo = (new MatchDetailService())->findReadyMatchById($matchId);
        if (!$matchInfo) {
            $this->jsonFail('no match by this id');
            return;
        }

        $this->clearManualEngineArtifacts($matchId);
        EngineRuntime::boot();
        (new MatchEngineService())->startBetterEngine($matchInfo);

        $this->jsonSuccess($matchInfo);
    }

    public function matchRunnerManual()
    {
        $this->disableAutoRender();

        ini_set('memory_limit', '2048M');
        set_time_limit(200);

        $matches = $this->fetchTable('Matches')->findReadyMatches(1, true);
        if ($matches === []) {
            $this->response = $this->response
                ->withType('text/plain')
                ->withStringBody('There is no match for running');
            return;
        }

        EngineRuntime::boot();
        $engine = new MatchEngineService();
        $ran = 0;

        foreach ($matches as $match) {
            $startTime = time();
            $matchId = (int)$match['Match']['id'];
            $this->clearManualEngineArtifacts($matchId);

            $matchInfo = (new MatchDetailService())->findReadyMatchById($matchId);
            if (!$matchInfo) {
                continue;
            }

            $engine->startBetterEngine($matchInfo);
            $ran++;
            $elapsed = time() - $startTime;
            echo "Running engine for match {$matchInfo['Match']['id']} ({$matchInfo['Home']['name']} - {$matchInfo['Away']['name']})...";
            echo "Engine time controller = {$elapsed} s</br>";
        }

        if ($ran === 0) {
            echo 'There is no match for running';
        }
    }

    private function clearManualEngineArtifacts(int $matchId): void
    {
        $this->fetchTable('MatchUserPlayerPlaces')->removeByMatchId($matchId);
        $this->fetchTable('UserPlayerAfterMatchConditions')->removeByMatchId($matchId);
    }

    public function coachOrder()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $lineUp = json_decode((string)$this->request->getData('lineUp'), true);
        $subAction = json_decode((string)$this->request->getData('subAction'), true);
        $strategy = json_decode((string)$this->request->getData('strategy'), true);
        if (!is_array($lineUp)) {
            $lineUp = [];
        }
        if (!is_array($subAction)) {
            $subAction = [];
        }
        if (!is_array($strategy)) {
            $strategy = [];
        }

        $matchId = (int)$this->request->getData('matchId');
        $now = (int)$this->request->getData('now');

        $matchRow = $this->fetchTable('Matches')->find()
            ->select(['state'])
            ->where(['id' => $matchId])
            ->enableHydration(false)
            ->first();
        if (!$matchRow || (int)($matchRow['state'] ?? -1) !== 1) {
            $this->rawBody('');
            return;
        }

        $result = (new CoachOrderService())->process(
            $auth['teamId'],
            $matchId,
            $lineUp,
            $subAction,
            $strategy,
            $now
        );

        if ($result['status'] === 'success') {
            $this->jsonSuccess($result['data']);
            return;
        }

        $this->jsonFail($result['message'] ?: 'fail');
    }

    public function setMatchTime()
    {
        if (!$this->requireLogin()) {
            return;
        }

        $season = (int)$this->request->getData('season');
        $hour = (int)$this->request->getData('hour');
        $this->fetchTable('Matches')->setMatchTime($season, $hour * 3600);
        $this->jsonSuccess(null);
    }

    public function matchApplyManual()
    {
        $this->disableAutoRender();

        $matches = $this->fetchTable('Matches')->findCompletedMatches(1);
        if ($matches === []) {
            $this->response = $this->response
                ->withType('text/plain')
                ->withStringBody('There is no match for applying');
            return;
        }

        $output = '';
        foreach ($matches as $match) {
            $matchId = (int)$match['Match']['id'];
            $output .= "Applying match #{$matchId}";
            (new MatchApplyService())->applyMatchResult($match);
        }

        $this->response = $this->response
            ->withType('text/plain')
            ->withStringBody($output);
    }

    public function matchInfoUpdate()
    {
        if (!$this->requireLogin()) {
            return;
        }

        $matchId = (int)$this->request->getData('matchId');
        $result = $this->fetchTable('Matches')->updateMatchAdminInfo($matchId, [
            'league_id'    => $this->request->getData('leagueId'),
            'home_team_id' => $this->request->getData('homeId'),
            'away_team_id' => $this->request->getData('awayId'),
            'matchtime'    => $this->request->getData('matchtime'),
            'season'       => $this->request->getData('season'),
            'matchtype'    => $this->request->getData('matchtype'),
            'state'        => $this->request->getData('state'),
        ]);

        if ($result['ok']) {
            $this->jsonSuccess(null);
            return;
        }

        $this->set('response', [
            'status'  => 'fail',
            'data'    => null,
            'message' => 'Done',
        ]);
    }

    private function requireLogin(): bool
    {
        if (!$this->Authentication->getIdentity()) {
            $this->jsonFail('please login');
            return false;
        }

        return true;
    }

    private function questHasFeature(mixed $value, string $operand, mixed $goal): bool
    {
        switch ($operand) {
            case '<':
                return $value < $goal;
            case '<=':
                return $value <= $goal;
            case '>':
                return $value > $goal;
            case '>=':
                return $value >= $goal;
            case '==':
            case '':
                return $value == $goal;
            case '<>':
                return $value != $goal;
        }

        return false;
    }
}
