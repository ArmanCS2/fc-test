<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserPlayerTrainChartsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_player_train_charts');
    
        // Associations from CakePHP 2
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
}

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('ability')->maxLength('ability', 40);
        $validator->allowEmptyString('newvalue');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
