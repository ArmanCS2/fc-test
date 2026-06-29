<?php
declare(strict_types=1);

namespace App\Controller;

class MatchSubstitutesController extends AppController
{
    public function matchSubstitute()
    {
        $matchId = (int)$this->request->getData('matchId');
        if ($matchId <= 0) {
            $this->jsonFail('Invalid match');
            return;
        }

        $rows = $this->fetchTable('MatchSubstitutes')->getSubstitute($matchId);
        $this->jsonSuccess($rows);
    }
}
