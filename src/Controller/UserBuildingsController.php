<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLoadingService;
use Cake\Datasource\ConnectionManager;

class UserBuildingsController extends AppController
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

    private function loadingService(): DynamicLoadingService
    {
        return new DynamicLoadingService();
    }

    public function index()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $userId = $auth['userId'];
        $conn = ConnectionManager::get('game');
        $userBuilding = $this->loadingService()->getUserBuilding($conn, $userId);

        $this->deliverGamePage([
            'userBuilding' => $userBuilding,
            'building'     => [
                'Stadium'          => $this->getStadiumBuildings(),
                'Hospital'         => $this->fetchTable('Hospitals')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Transport'        => $this->fetchTable('Transports')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Youthacademy'     => $this->fetchTable('YouthAcademies')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Rnd'              => $this->fetchTable('Rnds')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Managebuilding'   => $this->fetchTable('ManageBuildings')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Transferbuilding' => $this->fetchTable('TransferBuildings')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
                'Trainingground'   => $this->fetchTable('TrainingGrounds')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(),
            ],
            'servertime' => time(),
        ]);
    }

    public function userBuilding()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $conn = ConnectionManager::get('game');
        $this->jsonSuccess([
            'userBuilding' => $this->loadingService()->getUserBuilding($conn, $auth['userId']),
            'servertime'   => time(),
        ]);
    }

    public function buildingExplainState()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $response = ['status' => 'success', 'message' => 'Done', 'data' => null];
        $tasksTable = $this->fetchTable('UserTasks');
        $task = $tasksTable->hasTask('UserBuildings', 'buildingexplainstate', -1, $auth['userId']);
        if ($task && $tasksTable->taskDone(['usertask_id' => $task['Usertask']['id']])) {
            $response['tasks'] = $tasksTable->getActiveTaskOfUser($auth['userId'], 0, 1);
        }
        $this->set('response', $response);
    }

    public function upgradeBuilding()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userId = $auth['userId'];
        $teamId = $auth['teamId'];
        $buildingId = (int)$this->request->getData('buildingId');
        $typeRaw = strtolower((string)$this->request->getData('buildingType'));

        $tableMap = [
            'hospital'         => ['orm' => 'Hospitals',         'col' => 'hospital_id',         'mtime' => 'hospital_maintenance_time',         'key' => 'Hospital'],
            'transport'        => ['orm' => 'Transports',        'col' => 'transport_id',         'mtime' => 'transport_maintenance_time',        'key' => 'Transport'],
            'youthacademy'     => ['orm' => 'YouthAcademies',    'col' => 'youthacademy_id',      'mtime' => 'youthacademy_maintenance_time',     'key' => 'Youthacademy'],
            'rnd'              => ['orm' => 'Rnds',              'col' => 'rnd_id',               'mtime' => 'rnd_maintenance_time',              'key' => 'Rnd'],
            'managebuilding'   => ['orm' => 'ManageBuildings',   'col' => 'managebuilding_id',    'mtime' => 'managebuilding_maintenance_time',   'key' => 'Managebuilding'],
            'transferbuilding' => ['orm' => 'TransferBuildings', 'col' => 'transferbuilding_id',  'mtime' => 'transferbuilding_maintenance_time', 'key' => 'Transferbuilding'],
            'trainingground'   => ['orm' => 'TrainingGrounds',   'col' => 'trainingground_id',    'mtime' => 'trainingground_maintenance_time',   'key' => 'Trainingground'],
        ];

        $usersTable = $this->fetchTable('Users');
        $ubTable = $this->fetchTable('UserBuildings');
        $ubEntity = $ubTable->find()->where(['user_id' => $userId])->first();
        if (!$ubEntity) {
            $this->jsonFail('user building not found');
            return;
        }

        $userInfo = $usersTable->getUserInfo($userId);
        $userCoin = (int)($userInfo['coin'] ?? 0);
        $userDiamond = (int)($userInfo['diamond'] ?? 0);
        $userRnd = (int)($userInfo['rndpoints'] ?? 0);

        if ($typeRaw === 'stadium') {
            $buildingInfo = $this->fetchTable('Stadia')->find()->where(['id' => $buildingId])->enableHydration(false)->first();
            if (!$buildingInfo) {
                $this->jsonFail('building not found');
                return;
            }

            $userStadiumId = (int)$ubEntity->get('userstadium_id');
            $currentStadium = $this->fetchTable('UserStadiums')->find()
                ->where(['id' => $userStadiumId])
                ->contain(['Stadiums'])
                ->enableHydration(false)
                ->first();
            $currentId = (int)($currentStadium['stadium_id'] ?? 0);
            $currentBuilding = $currentStadium['stadium'] ?? $currentStadium['stadia'] ?? [];
            $mtimeCol = 'userstadium_maintenance_time';
            $buildingName = 'Stadium ' . ($buildingInfo['level'] ?? '');
            $buildingNameRefund = 'Stadium ' . ($currentBuilding['level'] ?? '');
        } else {
            if (!isset($tableMap[$typeRaw])) {
                $this->jsonFail('invalid building type');
                return;
            }
            $map = $tableMap[$typeRaw];
            $buildingInfo = $this->fetchTable($map['orm'])->find()->where(['id' => $buildingId])->enableHydration(false)->first();
            if (!$buildingInfo) {
                $this->jsonFail('building not found');
                return;
            }
            $currentId = (int)($ubEntity->get($map['col']) ?? 0);
            $currentBuilding = $currentId > 0
                ? $this->fetchTable($map['orm'])->find()->where(['id' => $currentId])->enableHydration(false)->first()
                : [];
            $mtimeCol = $map['mtime'];
            $buildingName = ($map['key']) . ' ' . ($buildingInfo['level'] ?? '');
            $buildingNameRefund = ($map['key']) . ' ' . ($currentBuilding['level'] ?? '');
        }

        if ($currentId === $buildingId) {
            $this->jsonFail('same building');
            return;
        }

        $mtime = (int)($ubEntity->get($mtimeCol) ?? 0);
        $remain = $mtime - time();
        $refundCoin = 0;
        $refundDiamond = 0;
        if ($currentId > 0 && $remain > 0 && $currentBuilding) {
            $refundCoin = (int)floor($remain / (7 * 24 * 3600) * (int)($currentBuilding['fee_coin'] ?? 0));
            $refundDiamond = (int)floor($remain / (7 * 24 * 3600) * (int)($currentBuilding['fee_diamond'] ?? 0));
        }

        $feeCoin = (int)($buildingInfo['fee_coin'] ?? 0);
        $feeDiamond = (int)($buildingInfo['fee_diamond'] ?? 0);
        $feeRnd = (int)($buildingInfo['rnd'] ?? 0);

        $canPay = ($feeCoin > 0 && $feeCoin <= $userCoin)
            || ($feeDiamond > 0 && $feeDiamond <= $userDiamond)
            || ($feeCoin === 0 && $feeDiamond === 0);

        if (!$canPay) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'data'    => json_encode(['resource' => 'coin', 'amount' => $feeCoin - $userCoin]),
                'message' => 'not enough coin',
            ]);
            return;
        }

        if ($feeRnd > $userRnd) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'data'    => json_encode(['resource' => 'rnd', 'amount' => $feeRnd - $userRnd]),
                'message' => 'not enough rnd',
            ]);
            return;
        }

        $conn = $ubTable->getConnection();
        $conn->begin();
        try {
            if ($typeRaw === 'stadium') {
                $this->fetchTable('UserStadiums')->updateAll([
                    'stadium_id'    => $buildingId,
                    'pitchgrass_id' => null,
                    'seat_id'       => null,
                    'restaurant_id' => null,
                    'scoreboard_id' => null,
                    'dressing_id'   => null,
                    'museum_id'     => null,
                    'parking_id'    => null,
                ], ['id' => $userStadiumId]);
                $ubEntity->set('userstadium_maintenance_time', time() + 3600 * 7 * 24);
            } else {
                $ubEntity->set($map['col'], $buildingId);
                $ubEntity->set($mtimeCol, time() + 3600 * 7 * 24);
            }
            $ubTable->save($ubEntity);

            if ($refundCoin > 0 || $refundDiamond > 0) {
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'coin'        => $refundCoin,
                    'diamond'     => $refundDiamond,
                    'service'     => 'refund_building',
                    'description' => $buildingNameRefund,
                ]);
            }

            $usersTable->updateUserInfo([
                'user_id'     => $userId,
                'coin'        => -$feeCoin,
                'diamond'     => -$feeDiamond,
                'rndpoints'   => -$feeRnd,
                'service'     => 'buy_building',
                'description' => $buildingName,
            ]);

            $conn->commit();
            $this->jsonSuccess(null);
        } catch (\Throwable $e) {
            $conn->rollback();
            $this->jsonFail('rollback');
        }
    }

    private function getStadiumBuildings(): array
    {
        $stadia = $this->fetchTable('Stadia')->find()
            ->orderBy(['id' => 'ASC'])
            ->enableHydration(false)->all()->toList();

        $subTableMap = [
            'Pitchgrass' => 'PitchGrasses',
            'Seat'       => 'Seats',
            'Restaurant' => 'Restaurants',
            'Scoreboard' => 'Scoreboards',
            'Dressing'   => 'Dressings',
            'Museum'     => 'Museums',
            'Parking'    => 'Parkings',
        ];

        $allSubs = [];
        foreach ($subTableMap as $key => $orm) {
            $allSubs[$key] = $this->fetchTable($orm)->find()
                ->orderBy(['id' => 'ASC'])
                ->enableHydration(false)->all()->toList();
        }

        foreach ($stadia as &$stadium) {
            foreach ($allSubs as $key => $rows) {
                $stadium[$key] = array_values(array_filter($rows, fn($r) => (int)($r['stadium_id'] ?? 0) === (int)$stadium['id']));
            }
        }
        unset($stadium);

        return \App\Service\StadiumCatalogService::wrapRows($stadia);
    }
}
