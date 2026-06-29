<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserTaskItemsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('user_task_items'); 

        // Associations from CakePHP 2
        $this->belongsTo('UserTasks', ['foreignKey' => 'usertask_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('usertask_id');
        $validator->allowEmptyString('task_unique');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['usertask_id'], 'UserTasks'), [
            'errorField' => 'usertask_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
