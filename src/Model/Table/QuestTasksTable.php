<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class QuestTasksTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('quest_tasks'); 

        // Associations from CakePHP 2
        $this->belongsTo('Quests', ['foreignKey' => 'quest_id']);
        $this->hasMany('UserTasks', ['foreignKey' => 'questtask_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('quest_id');
        $validator->allowEmptyString('tutorial_id');
        $validator->allowEmptyString('controller')->maxLength('controller', 50);
        $validator->allowEmptyString('action')->maxLength('action', 50);
        $validator->allowEmptyString('action_id')->maxLength('action_id', 30);
        $validator->allowEmptyString('feature')->maxLength('feature', 20);
        $validator->allowEmptyString('feature_value')->maxLength('feature_value', 20);
        $validator->allowEmptyString('description')->maxLength('description', 255);
        $validator->allowEmptyString('photo')->maxLength('photo', 255);
        $validator->allowEmptyString('precheck')->maxLength('precheck', 60);
        $validator->allowEmptyString('num');
        $validator->allowEmptyString('unique');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['quest_id'], 'Quests'), [
            'errorField' => 'quest_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
