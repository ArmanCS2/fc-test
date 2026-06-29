<?php
declare(strict_types=1);

namespace App\Controller;

class KnockoutsController extends AppController
{
    public function getKnockoutTable()
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return;
        }

        $leagueId = (int)$this->request->getData('leagueId');
        $data = $this->fetchTable('Knockouts')->getKnockoutTable($leagueId);
        $now = time();

        foreach ($data as $key => $value) {
            foreach (['HomeMatch', 'AwayMatch'] as $side) {
                if (empty($value[$side]) || empty($value[$side]['id'])) {
                    unset($data[$key][$side]);
                    continue;
                }
                if ((int)($value[$side]['state'] ?? 0) === 1) {
                    foreach (['goalshome', 'goalsaway', 'penaltieshome', 'penaltiesaway', 'endtype'] as $field) {
                        $data[$key][$side][$field] = null;
                    }
                }
            }

            $ko = $value['Knockout'] ?? [];
            if (!empty($ko['away_team_id']) && empty($ko['home_team_id'])) {
                $data[$key]['Away'] = $this->teamKnockoutInfo((int)$ko['away_team_id']);
            }
            if (!empty($ko['home_team_id']) && empty($ko['away_team_id'])) {
                $data[$key]['Home'] = $this->teamKnockoutInfo((int)$ko['home_team_id']);
            }
        }

        $this->set('response', [
            'status'     => 'success',
            'message'    => 'Done',
            'data'       => $data,
            'serverTime' => $now,
        ]);
    }

    private function teamKnockoutInfo(int $teamId): array
    {
        return $this->fetchTable('Teams')->userteamInfoKnockout($teamId);
    }
}
