<?php
declare(strict_types=1);

namespace App\Controller;

class UserStadiumsController extends AppController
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
        return ['userId' => $userId, 'teamId' => (int)($userInfo['team_id'] ?? 0)];
    }

    public function upgradeStadiumBuilding()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userId = $auth['userId'];
        $buildingId = (int)$this->request->getData('buildingId');
        $type = strtolower((string)$this->request->getData('buildingType'));
        if ($type === 'pitch') {
            $type = 'pitchgrass';
        }

        $partMap = [
            'pitchgrass' => ['orm' => 'PitchGrasses', 'col' => 'pitchgrass_id'],
            'seat'       => ['orm' => 'Seats',         'col' => 'seat_id'],
            'restaurant' => ['orm' => 'Restaurants',   'col' => 'restaurant_id'],
            'scoreboard' => ['orm' => 'Scoreboards',   'col' => 'scoreboard_id'],
            'dressing'   => ['orm' => 'Dressings',     'col' => 'dressing_id'],
            'museum'     => ['orm' => 'Museums',        'col' => 'museum_id'],
            'parking'    => ['orm' => 'Parkings',       'col' => 'parking_id'],
        ];

        if (!isset($partMap[$type])) {
            $this->jsonFail('invalid building type');
            return;
        }

        $map = $partMap[$type];
        $part = $this->fetchTable($map['orm'])->find()->where(['id' => $buildingId])->enableHydration(false)->first();
        if (!$part) {
            $this->jsonFail('building not found');
            return;
        }

        $feeCoin = (int)($part['fee_coin'] ?? 0);
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $userCoin = (int)($userInfo['coin'] ?? 0);

        if ($feeCoin <= 0 || $feeCoin > $userCoin) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'data'    => json_encode(['resource' => 'coin', 'amount' => $feeCoin - $userCoin]),
                'message' => 'not enough coin',
            ]);
            return;
        }

        $ub = $this->fetchTable('UserBuildings')->find()->where(['user_id' => $userId])->enableHydration(false)->first();
        $userStadiumId = (int)($ub['userstadium_id'] ?? 0);
        if ($userStadiumId <= 0) {
            $this->jsonFail('user stadium not found');
            return;
        }

        $conn = $this->fetchTable('UserStadiums')->getConnection();
        $conn->begin();
        try {
            $this->fetchTable('UserStadiums')->updateAll(
                [$map['col'] => $buildingId],
                ['id' => $userStadiumId]
            );

            $this->fetchTable('Users')->updateUserInfo([
                'user_id'     => $userId,
                'coin'        => -$feeCoin,
                'service'     => 'buy_building',
                'description' => ucfirst($type) . ' upgraded',
            ]);

            $conn->commit();
            $this->jsonSuccess(null);
        } catch (\Throwable $e) {
            $conn->rollback();
            $this->jsonFail('rollback');
        }
    }
}
