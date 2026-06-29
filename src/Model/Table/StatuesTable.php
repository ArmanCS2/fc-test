<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class StatuesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('statues');
    
        // Associations from CakePHP 2
        $this->hasMany('UserBuildings', ['foreignKey' => 'statue_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('coin');
        $validator->allowEmptyString('reputation');
        $validator->allowEmptyString('fee');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
