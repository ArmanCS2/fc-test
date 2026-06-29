<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class QuestRewardsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('quest_rewards'); 

        // Associations from CakePHP 2
        $this->belongsTo('Quests', ['foreignKey' => 'quest_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('quest_id');
        $validator->allowEmptyString('reward');
        $validator->allowEmptyString('rewardamount');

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
