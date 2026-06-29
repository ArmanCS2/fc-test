<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class CoachAcademiesTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('coach_academies');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 100);
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('train_person');
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
