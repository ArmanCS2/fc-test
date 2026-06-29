<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class ParkingsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('parkings');
    
        // Associations from CakePHP 2
        $this->belongsTo('Stadiums', ['foreignKey' => 'stadium_id', 'className' => 'Stadia']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('stadium_id');
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('income');
        $validator->allowEmptyString('capacity');
        $validator->allowEmptyString('fee_coin');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['stadium_id'], 'Stadiums'), [
            'errorField' => 'stadium_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
