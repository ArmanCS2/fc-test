<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\ManagerLeagueService;

class LeagueTablesController extends AppController
{
    use AdminWebTrait;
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

    public function index()
    {
        $path = $this->request->getUri()->getPath();
        if (preg_match('#/managment/?$#i', $path)) {
            return $this->renderManagerWeb();
        }

        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        try {
            $data = (new ManagerLeagueService())->buildLeagueIndex($auth['userId'], $auth['teamId']);
            $this->jsonSuccess($data);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function managerMobile()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        try {
            $service = new ManagerLeagueService();
            $data = $service->buildManagerMobile($auth['userId'], $auth['teamId']);
            $this->jsonSuccess($data);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage() ?: 'no user with this input');
        }
    }

    public function matchScheduleNotification()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        try {
            $service = new ManagerLeagueService();
            $data = $service->matchScheduleNotification($auth['teamId']);
            $this->jsonSuccess($data);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function getLeagueTable()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $leagueId = (int)$this->request->getData('leagueId');
        $leagueDayTime = (int)$this->request->getData('leagueDayTime');
        $teamId = $auth['teamId'];

        $dayStart = mktime(0, 0, 0, (int)date('n', $leagueDayTime), (int)date('j', $leagueDayTime), (int)date('Y', $leagueDayTime));
        $dayEnd = mktime(0, 0, 0, (int)date('n', $leagueDayTime), (int)date('j', $leagueDayTime) + 1, (int)date('Y', $leagueDayTime));

        $matchesTable = $this->fetchTable('Matches');
        $knockoutsTable = $this->fetchTable('Knockouts');
        $knockoutIds = $knockoutsTable->getKnockoutMatchIds($leagueId);
        $matchIds = array_merge(
            $matchesTable->matchIdsInLeague($leagueId, $dayStart, $dayEnd),
            $matchesTable->matchIdsFromList($knockoutIds, $dayStart, $dayEnd),
            $matchesTable->friendlyMatchIds($teamId, $dayStart, $dayEnd)
        );
        $teamTodayMatch = $matchesTable->matchInfo(array_values(array_unique($matchIds)));
        $settings = $this->fetchTable('Settings');
        $season = (int)($settings->getSetting('season') ?? 0);
        $teamTodayMatch = (new ManagerLeagueService())->enrichTeamTodayMatches($teamTodayMatch, $season);

        foreach ($teamTodayMatch as $key => $value) {
            if ((int)($value['Match']['state'] ?? 0) === 1 && (int)($value['Match']['applytime'] ?? 0) > time()) {
                $teamTodayMatch[$key]['Match']['goalshome'] = null;
                $teamTodayMatch[$key]['Match']['goalsaway'] = null;
                $teamTodayMatch[$key]['Match']['penaltieshome'] = null;
                $teamTodayMatch[$key]['Match']['penaltiesaway'] = null;
                $teamTodayMatch[$key]['Match']['endtype'] = null;
            }
        }

        $leaguetable = $this->fetchTable('LeagueTables')->getLeagueTable($leagueId);
        $this->jsonSuccess([
            'leagueTable'    => $leaguetable,
            'teamTodayMatch' => $teamTodayMatch,
        ]);
    }

    public function matchResults()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        try {
            $service = new ManagerLeagueService();
            $data = $service->buildMatchResults($auth['teamId']);
            $this->jsonSuccess($data);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function result()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $teamId = $auth['teamId'];
        $leagueTableAll = $this->fetchTable('LeagueTables')->allTeamLeagueRows($teamId);

        $seasonInfo = null;
        if ($leagueTableAll !== []) {
            $leagueId = (int)($leagueTableAll[0]['Leaguetable']['league_id'] ?? 0);
            $seasonInfo = (new ManagerLeagueService())->buildSeasonInfo($leagueId, $teamId);
        }

        if ($seasonInfo === null) {
            $pageData = [
                'leagueSeason'    => [],
                'leagueTable'     => [],
                'leagueTableTime' => null,
                'teamTodayMatch'  => [],
                'serverTime'      => time(),
            ];
        } else {
            $pageData = [
                'leagueSeason'    => array_map(fn($row) => $row['Leaguetable'], $leagueTableAll),
                'leagueTable'     => $seasonInfo['leaguetableInfo'] ?? [],
                'leagueTableTime' => $seasonInfo['leagueDay'] ?? null,
                'teamTodayMatch'  => $seasonInfo['teamTodayMatch'] ?? [],
                'serverTime'      => time(),
            ];
        }

        if ($this->isLegacyApiRequest()) {
            $this->set('response', [
                'status'  => 'success',
                'message' => __('Done'),
                'data'    => $pageData,
            ]);

            return;
        }

        $this->viewBuilder()->setLayout('default');
        $this->set('response', [
            'status'  => 'success',
            'message' => __('Done'),
            'data'    => $pageData,
        ]);
    }

    public function resultSeasonInfo()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $leagueId = (int)$this->request->getData('leagueId');
        $seasonInfo = (new ManagerLeagueService())->buildSeasonInfo($leagueId, $auth['teamId']);

        $this->jsonSuccess([
            'leagueTable'     => $seasonInfo['leaguetableInfo'] ?? null,
            'leagueTableTime' => $seasonInfo['leagueDay'] ?? null,
            'teamTodayMatch'  => $seasonInfo['teamTodayMatch'] ?? null,
        ]);
    }

    public function currentLeagueTableInfo()
    {
        $teamId = (int)$this->request->getData('teamId');
        $current = $this->fetchTable('LeagueTables')->currentLeagueTable($teamId);
        $this->jsonSuccess($current);
    }

    public function refreshManager()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $leagueId = (int)$this->request->getData('leagueId');
        $matchId = (int)$this->request->getData('matchId');

        try {
            $data = (new ManagerLeagueService())->buildRefreshManager($auth['teamId'], $leagueId, $matchId);
            $this->jsonSuccess($data);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }

    public function leagueFixer()
    {
        $this->fetchTable('LeagueTables')->leagueFixer();
        $this->autoRender = false;
        $this->response = $this->response->withType('text/plain')->withStringBody('');
    }

    private function renderManagerWeb()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            return $this->redirect('/');
        }

        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        $auth = ['userId' => $userId, 'teamId' => $teamId];

        try {
            $data = (new ManagerLeagueService())->buildLeagueIndex($auth['userId'], $auth['teamId']);
            $this->viewBuilder()->setLayout('default');
            $groupId = (int)$identity->get('group_id');
            $this->set('adminRole', $this->adminRoleName($groupId));
            $this->set('response', [
                'status'  => 'success',
                'data'    => $data,
                'message' => __('Done'),
            ]);
        } catch (\Throwable $e) {
            $this->jsonFail($e->getMessage());
        }
    }
}
