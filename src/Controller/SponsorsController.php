<?php
declare(strict_types=1);

namespace App\Controller;

class SponsorsController extends AppController
{
    use GameWebTrait;

    public function index()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $userId = $auth['userId'];
        $userSponsor = $this->fetchTable('UserSponsors')->getContract($userId);

        $this->deliverGamePage([
            'sponsor'     => $this->fetchTable('Sponsors')->getSponsor(),
            'userSponsor' => $userSponsor ?? [],
            'serverTime'  => time(),
        ]);
    }
}
