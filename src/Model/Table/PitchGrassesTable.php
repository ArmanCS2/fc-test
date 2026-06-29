<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class PitchGrassesTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('pitch_grasses');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('stadium_id');
        $validator->allowEmptyString('level')->maxLength('level', 1);
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('reduce_injury');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
