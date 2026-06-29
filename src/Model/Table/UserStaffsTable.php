<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserStaffsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_staffs');
    
        // Associations from CakePHP 2
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Trainers', ['foreignKey' => 'trainer_id']);
        $this->belongsTo('TransferManagers', ['foreignKey' => 'transfermanager_id']);
        $this->belongsTo('AssistantCoaches', ['foreignKey' => 'assistantcoach_id']);
        $this->belongsTo('Doctors', ['foreignKey' => 'doctor_id']);
        $this->belongsTo('BodybuildingTrainers', ['foreignKey' => 'bodybuildingtrainer_id']);
        $this->belongsTo('CoachAcademies', ['foreignKey' => 'coachacademy_id']);
    }

    public function getTransferManager(int $userId): ?array
    {
        $staff = $this->find()
            ->select(['transfermanager_id'])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        if (!$staff || empty($staff['transfermanager_id'])) {
            return null;
        }

        return $this->TransferManagers->find()
            ->where(['id' => (int)$staff['transfermanager_id']])
            ->enableHydration(false)
            ->first();
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('trainer_id');
        $validator->allowEmptyString('trainer_salary_time');
        $validator->allowEmptyString('assistantcoach_id');
        $validator->allowEmptyString('assistantcoach_salary_time');
        $validator->allowEmptyString('doctor_id');
        $validator->allowEmptyString('doctor_salary_time');
        $validator->allowEmptyString('bodybuildingtrainer_id');
        $validator->allowEmptyString('bodybuildingtrainer_salary_time');
        $validator->allowEmptyString('transfermanager_id');
        $validator->allowEmptyString('transfermanager_salary_time');
        $validator->allowEmptyString('coachacademy_id');
        $validator->allowEmptyString('coachacademy_salary_time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['trainer_id'], 'Trainers'), [
            'errorField' => 'trainer_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['transfermanager_id'], 'TransferManagers'), [
            'errorField' => 'transfermanager_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['assistantcoach_id'], 'AssistantCoaches'), [
            'errorField' => 'assistantcoach_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['doctor_id'], 'Doctors'), [
            'errorField' => 'doctor_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['bodybuildingtrainer_id'], 'BodybuildingTrainers'), [
            'errorField' => 'bodybuildingtrainer_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['coachacademy_id'], 'CoachAcademies'), [
            'errorField' => 'coachacademy_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
