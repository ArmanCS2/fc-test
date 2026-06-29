<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class ArosAcosTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('aros_acos');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('aro_id');
        $validator->allowEmptyString('aco_id');
        $validator->allowEmptyString('_create')->maxLength('_create', 2);
        $validator->allowEmptyString('_read')->maxLength('_read', 2);
        $validator->allowEmptyString('_update')->maxLength('_update', 2);
        $validator->allowEmptyString('_delete')->maxLength('_delete', 2);

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
