<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class MatchEventsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('match_events'); 

        // Associations from CakePHP 2
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('owngoal');
        $validator->allowEmptyString('bothcard');
        $validator->allowEmptyString('duration');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
