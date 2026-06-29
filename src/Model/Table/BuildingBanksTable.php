<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class BuildingBanksTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('building_banks'); 

        // Associations from CakePHP 2
        $this->hasMany('UserBuildings', ['foreignKey' => 'buildingbank_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('coin');
        $validator->allowEmptyString('maxdeposit');
        $validator->allowEmptyString('fee');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
