<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class GamePlansTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('game_plans'); 

        // Associations from CakePHP 2
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('placex');
        $validator->allowEmptyString('posx');
        $validator->allowEmptyString('placey');
        $validator->allowEmptyString('posy');
        $validator->allowEmptyString('iscaptain');
        $validator->allowEmptyString('percentage');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
