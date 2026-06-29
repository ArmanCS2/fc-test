<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class GroupsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('groups');
        $this->setPrimaryKey('id');
        $this->hasMany('Users', ['foreignKey' => 'group_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('name')->maxLength('name', 100);
        $validator->allowEmptyString('created');
        $validator->allowEmptyString('modified');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {

        return $rules;
    }
}
