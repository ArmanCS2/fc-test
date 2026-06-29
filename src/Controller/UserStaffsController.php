<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\DynamicLoadingService;
use App\Service\StaffCatalogService;
use Cake\Datasource\ConnectionManager;

class UserStaffsController extends AppController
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

    public function index()
    {
        $auth = $this->gameAuth();
        if ($auth === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $userId = $auth['userId'];

        $userStaff = $this->getAllUserStaff($userId);

        // Static staff lists → ORM
        $trainer             = StaffCatalogService::formatList($this->fetchTable('Trainers')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Trainer');
        $assistantcoach      = StaffCatalogService::formatList($this->fetchTable('AssistantCoaches')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Assistantcoach');
        $doctor              = StaffCatalogService::formatList($this->fetchTable('Doctors')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Doctor');
        $bodybuildingtrainer = StaffCatalogService::formatList($this->fetchTable('BodybuildingTrainers')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Bodybuildingtrainer');
        $transfermanager     = StaffCatalogService::formatList($this->fetchTable('TransferManagers')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Transfermanager');
        $coachacademy        = StaffCatalogService::formatList($this->fetchTable('CoachAcademies')->find()->orderBy(['id' => 'ASC'])->enableHydration(false)->all()->toList(), 'Coachacademy');

        $this->deliverGamePage([
            'userStaff' => $userStaff,
            'staff'     => [
                'Trainer'             => $trainer,
                'Assistantcoach'      => $assistantcoach,
                'Doctor'              => $doctor,
                'Bodybuildingtrainer' => $bodybuildingtrainer,
                'Transfermanager'     => $transfermanager,
                'Coachacademy'        => $coachacademy,
            ],
            'servertime' => time(),
        ]);
    }

    public function userStaff()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $conn = ConnectionManager::get('game');
        $this->jsonSuccess([
            'userStaff'  => (new DynamicLoadingService())->getUserStaff($conn, $auth['userId']),
            'servertime' => time(),
        ]);
    }

    public function upgradeStaff()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $userId  = $auth['userId'];
        $staffId = (int)$this->request->getData('staffId');
        $type    = strtolower((string)$this->request->getData('staffType'));

        $tableMap = [
            'trainer'             => ['orm' => 'Trainers',             'col' => 'trainer_id',             'stime_col' => 'trainer_salary_time'],
            'assistantcoach'      => ['orm' => 'AssistantCoaches',     'col' => 'assistantcoach_id',      'stime_col' => 'assistantcoach_salary_time'],
            'doctor'              => ['orm' => 'Doctors',              'col' => 'doctor_id',              'stime_col' => 'doctor_salary_time'],
            'bodybuildingtrainer' => ['orm' => 'BodybuildingTrainers', 'col' => 'bodybuildingtrainer_id', 'stime_col' => 'bodybuildingtrainer_salary_time'],
            'transfermanager'     => ['orm' => 'TransferManagers',     'col' => 'transfermanager_id',     'stime_col' => 'transfermanager_salary_time'],
            'coachacademy'        => ['orm' => 'CoachAcademies',       'col' => 'coachacademy_id',        'stime_col' => 'coachacademy_salary_time'],
        ];

        if (!isset($tableMap[$type])) {
            $this->jsonFail('invalid staff type');
            return;
        }

        $map = $tableMap[$type];

        // Static staff table → ORM
        $staffInfo = $this->fetchTable($map['orm'])->find()
            ->where(['id' => $staffId])
            ->enableHydration(false)->first();
        if (!$staffInfo) {
            $this->jsonFail('staff not found');
            return;
        }

        // user_staffs → ORM (entity for save)
        $usEntity = $this->fetchTable('UserStaffs')->find()->where(['user_id' => $userId])->first();
        if (!$usEntity) {
            $this->jsonFail('user staff record not found');
            return;
        }

        $currentId = (int)($usEntity->get($map['col']) ?? 0);
        if ($currentId === $staffId) {
            $usEntity->set($map['stime_col'], time() + 3600 * 24 * 7);
            $this->fetchTable('UserStaffs')->save($usEntity);
            $this->jsonSuccess(null);
            return;
        }

        $feeCoin    = (int)($staffInfo['fee_coin'] ?? 0);
        $feeDiamond = (int)($staffInfo['fee_diamond'] ?? 0);

        // users read → ORM
        $userRow = $this->fetchTable('Users')->find()
            ->select(['coin', 'diamond'])
            ->where(['id' => $userId])
            ->enableHydration(false)->first();
        $coin    = (int)$userRow['coin'];
        $diamond = (int)$userRow['diamond'];

        $hasEnough = ($feeCoin > 0 && $feeCoin <= $coin)
                  || ($feeDiamond > 0 && $feeDiamond <= $diamond);

        if (!$hasEnough) {
            if ($feeDiamond > 0) {
                $this->set('response', ['status' => 'not enough resource', 'data' => ['resource' => 'diamond', 'amount' => $feeDiamond - $diamond], 'message' => 'not enough diamond']);
            } else {
                $this->set('response', ['status' => 'not enough resource', 'data' => ['resource' => 'coin', 'amount' => $feeCoin - $coin], 'message' => 'not enough coin']);
            }
            return;
        }

        // Salary refund for current staff (half of remaining time)
        if ($currentId > 0) {
            // Static staff table → ORM
            $currentStaff = $this->fetchTable($map['orm'])->find()
                ->where(['id' => $currentId])
                ->enableHydration(false)->first();
            $salaryTime = (int)($usEntity->get($map['stime_col']) ?? 0);
            $remainTime = $salaryTime - time();
            if ($remainTime > 0 && $currentStaff) {
                $refundCoin    = (int)floor($remainTime * (int)$currentStaff['fee_coin']    / (7 * 24 * 3600) / 2);
                $refundDiamond = (int)floor($remainTime * (int)$currentStaff['fee_diamond'] / (7 * 24 * 3600) / 2);
                $usersTable = $this->fetchTable('Users');
                if ($refundCoin > 0)    $usersTable->adjustCoin($userId, $refundCoin);
                if ($refundDiamond > 0) $usersTable->adjustDiamond($userId, $refundDiamond);
            }
        }

        // user_staffs save → ORM
        $usEntity->set($map['col'], $staffId);
        $usEntity->set($map['stime_col'], time() + 3600 * 24 * 7);
        $this->fetchTable('UserStaffs')->save($usEntity);

        $usersTable = $this->fetchTable('Users');
        if ($feeCoin > 0)    $usersTable->adjustCoin($userId, -$feeCoin);
        if ($feeDiamond > 0) $usersTable->adjustDiamond($userId, -$feeDiamond);

        $this->jsonSuccess(null);
    }

    public function fireStaff()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $userId = $auth['userId'];
        $type   = strtolower((string)$this->request->getData('staffType'));

        $tableMap = [
            'doctor'              => ['orm' => 'Doctors',              'col' => 'doctor_id',              'stime_col' => 'doctor_salary_time'],
            'bodybuildingtrainer' => ['orm' => 'BodybuildingTrainers', 'col' => 'bodybuildingtrainer_id', 'stime_col' => 'bodybuildingtrainer_salary_time'],
            'transfermanager'     => ['orm' => 'TransferManagers',     'col' => 'transfermanager_id',     'stime_col' => 'transfermanager_salary_time'],
            'coachacademy'        => ['orm' => 'CoachAcademies',       'col' => 'coachacademy_id',        'stime_col' => 'coachacademy_salary_time'],
        ];

        if (!isset($tableMap[$type])) {
            $this->jsonFail('cannot fire this staff type');
            return;
        }

        $map = $tableMap[$type];

        // user_staffs → ORM (entity for save)
        $usEntity = $this->fetchTable('UserStaffs')->find()->where(['user_id' => $userId])->first();
        if (!$usEntity) {
            $this->jsonFail('user staff record not found');
            return;
        }

        $currentId  = (int)($usEntity->get($map['col']) ?? 0);
        $salaryTime = (int)($usEntity->get($map['stime_col']) ?? 0);

        if ($currentId > 0) {
            // Static staff table → ORM
            $currentStaff = $this->fetchTable($map['orm'])->find()
                ->where(['id' => $currentId])
                ->enableHydration(false)->first();
            $remainTime = $salaryTime - time();
            if ($remainTime > 0 && $currentStaff) {
                $refundCoin    = (int)floor($remainTime * (int)$currentStaff['fee_coin']    / (7 * 24 * 3600) / 2);
                $refundDiamond = (int)floor($remainTime * (int)$currentStaff['fee_diamond'] / (7 * 24 * 3600) / 2);
                $usersTable = $this->fetchTable('Users');
                if ($refundCoin > 0)    $usersTable->adjustCoin($userId, $refundCoin);
                if ($refundDiamond > 0) $usersTable->adjustDiamond($userId, $refundDiamond);
            }
        }

        // user_staffs save → ORM
        $fireValue = $type === 'doctor' ? 0 : null;
        $usEntity->set($map['col'], $fireValue);
        $usEntity->set($map['stime_col'], 0);
        $this->fetchTable('UserStaffs')->save($usEntity);

        $this->jsonSuccess(null);
    }

    private function getAllUserStaff(int $userId): array
    {
        // user_staffs → ORM
        $us = $this->fetchTable('UserStaffs')->find()
            ->where(['user_id' => $userId])
            ->enableHydration(false)->first() ?? [];

        // Static staff lookups → ORM
        $attachments = [
            'trainer_id'             => ['orm' => 'Trainers',             'key' => 'Trainer'],
            'assistantcoach_id'      => ['orm' => 'AssistantCoaches',     'key' => 'Assistantcoach'],
            'doctor_id'              => ['orm' => 'Doctors',              'key' => 'Doctor'],
            'bodybuildingtrainer_id' => ['orm' => 'BodybuildingTrainers', 'key' => 'Bodybuildingtrainer'],
            'transfermanager_id'     => ['orm' => 'TransferManagers',     'key' => 'Transfermanager'],
            'coachacademy_id'        => ['orm' => 'CoachAcademies',       'key' => 'Coachacademy'],
        ];

        $result = ['Userstaff' => $us];
        foreach ($attachments as $col => $def) {
            $id = (int)($us[$col] ?? 0);
            if ($id <= 0) {
                continue;
            }
            $row = $this->fetchTable($def['orm'])->find()->where(['id' => $id])->enableHydration(false)->first();
            if ($row) {
                $result[$def['key']] = $row;
            }
        }

        return StaffCatalogService::formatUserStaff($result);
    }
}
