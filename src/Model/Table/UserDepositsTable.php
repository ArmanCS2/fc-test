<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserDepositsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('user_deposits');     }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('deposit');
        $validator->allowEmptyString('depperiod');
        $validator->allowEmptyString('profit');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
