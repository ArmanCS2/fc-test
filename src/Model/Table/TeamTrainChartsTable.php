<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class TeamTrainChartsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('team_train_charts');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('ability')->maxLength('ability', 20);
        $validator->allowEmptyString('newvalue');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
