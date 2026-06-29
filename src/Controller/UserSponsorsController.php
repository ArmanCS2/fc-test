<?php
declare(strict_types=1);

namespace App\Controller;

class UserSponsorsController extends AppController
{
    private function requireUserId(): ?int
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        return (int)$identity->get('id');
    }

    public function signContract()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $sponsorId = (int)$this->request->getData('sponsorId');
        if ($sponsorId <= 0) {
            $this->jsonFail(__('Sponsor not found'));
            return;
        }
        $time = time();

        $sponsorsTable = $this->fetchTable('Sponsors');
        $sponsor = $sponsorsTable->find()->where(['id' => $sponsorId])->enableHydration(false)->first();
        if (!$sponsor) {
            $this->jsonFail(__('Sponsor not found'));
            return;
        }

        $expireTime = $time + (int)$sponsor['contract_period_day'] * 24 * 3600 + 100;
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        if ((int)($userInfo['score'] ?? 0) < (int)$sponsor['minscore']) {
            $this->jsonFail(__('not enough score'));
            return;
        }

        $usTable = $this->fetchTable('UserSponsors');
        $existing = $usTable->find()->where(['user_id' => $userId])->first();

        if ($existing) {
            if ((int)$existing->get('expiretime') >= $time) {
                $this->jsonFail(__('have contract already'));
                return;
            }
            $existing->set(['sponsor_id' => $sponsorId, 'expiretime' => $expireTime]);
            if (!$usTable->save($existing)) {
                $this->jsonFail(__('Failed to update usersponsor'));
                return;
            }
            $saved = $existing->toArray();
        } else {
            $entity = $usTable->newEntity([
                'user_id'    => $userId,
                'sponsor_id' => $sponsorId,
                'expiretime' => $expireTime,
            ]);
            if (!$usTable->save($entity)) {
                $this->jsonFail(__('Failed to create usersponsor'));
                return;
            }
            $saved = $entity->toArray();
        }

        $this->jsonSuccess(['Usersponsor' => $saved]);
    }

    public function getContract()
    {
        $userId = $this->requireUserId();
        if (!$userId) {
            return;
        }

        $time = time();
        $contract = $this->fetchTable('UserSponsors')->getContract($userId);

        $expired = 0;
        if ($contract && isset($contract['Usersponsor']['expiretime'])) {
            $expired = (int)$contract['Usersponsor']['expiretime'] < $time ? 1 : 0;
        }

        $displayPopUp = 0;
        if ($expired) {
            $this->fetchTable('Users')->updateAll(['lastsponsorseen' => $time], ['id' => $userId]);
            $displayPopUp = 1;
        }

        $this->jsonSuccess([
            'contract' => $contract,
            'Expired'  => $expired,
            'Show'     => $displayPopUp,
        ]);
    }
}
