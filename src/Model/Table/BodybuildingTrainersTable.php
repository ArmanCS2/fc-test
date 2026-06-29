<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class BodybuildingTrainersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('bodybuilding_trainers');
    
        // Associations from CakePHP 2
        $this->hasMany('UserStaffs', ['foreignKey' => 'bodybuildingtrainer_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 50);
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('reduce_injury');
        $validator->allowEmptyString('increase_energy');
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
