<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Service\LocaleService;
use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class UserBuildingsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_buildings');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('UserStadiums', ['foreignKey' => 'userstadium_id']);
        $this->belongsTo('TrainingGrounds', ['foreignKey' => 'trainingground_id']);
        $this->belongsTo('TransferBuildings', ['foreignKey' => 'transferbuilding_id']);
        $this->belongsTo('Hospitals', ['foreignKey' => 'hospital_id']);
        $this->belongsTo('Transports', ['foreignKey' => 'transport_id']);
        $this->belongsTo('YouthAcademies', ['foreignKey' => 'youthacademy_id']);
        $this->belongsTo('Rnds', ['foreignKey' => 'rnd_id']);
        $this->belongsTo('ManageBuildings', ['foreignKey' => 'managebuilding_id']);
    }

    public function giveRndPoint(?int $offset = null, ?int $limit = null): int
    {
        $query = $this->find()
            ->select([
                'UserBuildings.user_id',
                'generate_per_day' => 'Rnds.generate_per_day',
            ])
            ->innerJoinWith('Rnds', function ($q) {
                return $q->where(['Rnds.id >' => 0]);
            })
            ->where(['UserBuildings.rnd_id >' => 0])
            ->enableHydration(false);

        if ($offset !== null) {
            $query->offset($offset);
        }
        if ($limit !== null) {
            $query->limit($limit);
        }

        $rows = $query->all()->toList();
        if ($rows === []) {
            return 0;
        }

        $usersTable = $this->fetchTable('Users');
        $conn = $this->getConnection();
        $conn->begin();

        try {
            foreach ($rows as $row) {
                $usersTable->updateUserInfo([
                    'user_id'   => (int)$row['user_id'],
                    'rndpoints' => (int)($row['generate_per_day'] ?? 0),
                ]);
            }
            $conn->commit();

            return count($rows);
        } catch (\Throwable $e) {
            $conn->rollback();
            return 0;
        }
    }

    public function managmentIncome(?int $offset = null, ?int $limit = null): int
    {
        $query = $this->find()
            ->select([
                'UserBuildings.user_id',
                'produce_coin_per_day' => 'ManageBuildings.produce_coin_per_day',
                'level' => 'ManageBuildings.level',
            ])
            ->innerJoinWith('ManageBuildings', function ($q) {
                return $q->where(['ManageBuildings.id >' => 0]);
            })
            ->where(['UserBuildings.managebuilding_id >' => 0])
            ->enableHydration(false);

        if ($offset !== null) {
            $query->offset($offset);
        }
        if ($limit !== null) {
            $query->limit($limit);
        }

        $rows = $query->all()->toList();
        if ($rows === []) {
            return 0;
        }

        $usersTable = $this->fetchTable('Users');
        $processed = 0;

        foreach ($rows as $row) {
            $coin = (int)($row['produce_coin_per_day'] ?? 0);
            if ($coin <= 0) {
                continue;
            }

            $conn = $this->getConnection();
            $conn->begin();
            try {
                $userId = (int)$row['user_id'];
                $level = (string)($row['level'] ?? '');
                $description = LocaleService::withUserLanguage($userId, function () use ($level) {
                    return __('you get this income by managment building level %s', $level);
                });
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'coin'        => $coin,
                    'service'     => 'managment_income',
                    'description' => $description,
                ]);
                $conn->commit();
                $processed++;
            } catch (\Throwable $e) {
                $conn->rollback();
            }
        }

        return $processed;
    }

    public function buildingPromotion(int $userId, int $teamId, string $buildingType, string $buildingId): bool
    {
        $buildingType = ucwords(strtolower($buildingType));
        $mtime = time() + 3600 * 7 * 24;

        $ub = $this->find()->where(['user_id' => $userId])->first();
        if (!$ub) {
            return false;
        }

        if ($buildingType === 'Stadium') {
            $userStadiumId = (int)$ub->get('userstadium_id');
            if ($userStadiumId <= 0) {
                return false;
            }
            return $this->fetchTable('UserStadiums')->updateAll([
                'stadium_id'     => (int)$buildingId,
                'pitchgrass_id'  => null,
                'seat_id'        => null,
                'restaurant_id'  => null,
                'scoreboard_id'  => null,
                'dressing_id'    => null,
                'museum_id'      => null,
                'parking_id'     => null,
            ], ['id' => $userStadiumId]) !== false;
        }

        $colMap = [
            'Hospital'         => 'hospital_id',
            'Transport'        => 'transport_id',
            'Managebuilding'   => 'managebuilding_id',
            'Trainingground'   => 'trainingground_id',
            'Transferbuilding' => 'transferbuilding_id',
            'Youthacademy'     => 'youthacademy_id',
            'Rnd'              => 'rnd_id',
        ];
        $mtimeMap = [
            'Hospital'         => 'hospital_maintenance_time',
            'Transport'        => 'transport_maintenance_time',
            'Managebuilding'   => 'managebuilding_maintenance_time',
            'Trainingground'   => 'trainingground_maintenance_time',
            'Transferbuilding' => 'transferbuilding_maintenance_time',
            'Youthacademy'     => 'youthacademy_maintenance_time',
            'Rnd'              => 'rnd_maintenance_time',
        ];

        if (!isset($colMap[$buildingType])) {
            return false;
        }

        $ub->set([
            $colMap[$buildingType]   => (int)$buildingId,
            $mtimeMap[$buildingType] => $mtime,
        ]);

        return (bool)$this->save($ub);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('userstadium_id');
        $validator->allowEmptyString('userstadium_maintenance_time');
        $validator->allowEmptyString('hospital_id');
        $validator->allowEmptyString('hospital_maintenance_time');
        $validator->allowEmptyString('trainingground_id');
        $validator->allowEmptyString('trainingground_maintenance_time');
        $validator->allowEmptyString('transport_id');
        $validator->allowEmptyString('transport_maintenance_time');
        $validator->allowEmptyString('rnd_id');
        $validator->allowEmptyString('rnd_maintenance_time');
        $validator->allowEmptyString('youthacademy_id');
        $validator->allowEmptyString('youthacademy_maintenance_time');
        $validator->allowEmptyString('managebuilding_id');
        $validator->allowEmptyString('managebuilding_maintenance_time');
        $validator->allowEmptyString('transferbuilding_id');
        $validator->allowEmptyString('transferbuilding_maintenance_time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['userstadium_id'], 'UserStadiums'), [
            'errorField' => 'userstadium_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['trainingground_id'], 'TrainingGrounds'), [
            'errorField' => 'trainingground_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['transferbuilding_id'], 'TransferBuildings'), [
            'errorField' => 'transferbuilding_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['hospital_id'], 'Hospitals'), [
            'errorField' => 'hospital_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['transport_id'], 'Transports'), [
            'errorField' => 'transport_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['youthacademy_id'], 'YouthAcademies'), [
            'errorField' => 'youthacademy_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['rnd_id'], 'Rnds'), [
            'errorField' => 'rnd_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['managebuilding_id'], 'ManageBuildings'), [
            'errorField' => 'managebuilding_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
