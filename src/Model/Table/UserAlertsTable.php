<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserAlertsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('useralerts'); 

        // Associations from CakePHP 2
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('emailsubject');
        $validator->allowEmptyString('emailtemplate');
        $validator->allowEmptyString('sendtype');
        $validator->allowEmptyString('alerttype');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
