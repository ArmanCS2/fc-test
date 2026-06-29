<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class I18nTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('i18n');
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('locale')->maxLength('locale', 6);
        $validator->allowEmptyString('model')->maxLength('model', 255);
        $validator->allowEmptyString('foreign_key');
        $validator->allowEmptyString('field')->maxLength('field', 255);
        $validator->allowEmptyString('content');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
