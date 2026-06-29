<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class AcosTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('acos');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('parent_id');
        $validator->allowEmptyString('model')->maxLength('model', 255);
        $validator->allowEmptyString('foreign_key');
        $validator->allowEmptyString('alias')->maxLength('alias', 255);
        $validator->allowEmptyString('lft');
        $validator->allowEmptyString('rght');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
