<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\LeagueAdminService;

class LeaguesController extends AppController
{
    private function requireLogin(): bool
    {
        if (!$this->Authentication->getIdentity()) {
            $this->jsonFail('please login');
            return false;
        }

        return true;
    }

    public function deleteLeague()
    {
        if (!$this->requireLogin()) {
            return;
        }

        ini_set('memory_limit', '8000M');
        set_time_limit(2000);

        $season = (int)$this->request->getData('season');
        if ($this->fetchTable('Leagues')->deleteLeague($season, true)) {
            $this->jsonSuccess(null);
            return;
        }

        $this->set('response', [
            'status'  => 'fail',
            'data'    => null,
            'message' => 'rollback',
        ]);
    }

    public function createLeague()
    {
        if (!$this->requireLogin()) {
            return;
        }

        ini_set('memory_limit', '8000M');
        set_time_limit(3000);

        $startTime = $this->request->getData('startTimeLeague');
        $startTimeLeague = $startTime !== null && $startTime !== '' ? (int)$startTime : null;
        $result = (new LeagueAdminService())->createLeagueManual($startTimeLeague);

        $this->set('response', $result);
    }

    public function showLeagueStructure()
    {
        if (!$this->requireLogin()) {
            return;
        }

        ini_set('memory_limit', '2048M');
        set_time_limit(200);

        $season = (int)($this->fetchTable('Settings')->getSetting('season') ?? 0);
        $data = $this->fetchTable('Leagues')->showLeagueStructureForSeason($season);
        $this->jsonSuccess($data);
    }
}
