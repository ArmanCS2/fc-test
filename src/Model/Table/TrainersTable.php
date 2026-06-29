<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class TrainersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('trainers');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 100);
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('train_time');
        $validator->allowEmptyString('time_per_person')->maxLength('time_per_person', 20);
        $validator->allowEmptyString('time_team')->maxLength('time_team', 20);
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
