<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class ManageBuildingsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('manage_buildings');
    
        // Associations from CakePHP 2
        $this->hasMany('UserBuildings', ['foreignKey' => 'managebuilding_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('reputation');
        $validator->allowEmptyString('capacity');
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('produce_coin_per_day');
        $validator->allowEmptyString('maintenance_coin');
        $validator->allowEmptyString('maintenance_diamond');
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');
        $validator->allowEmptyString('rnd');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
