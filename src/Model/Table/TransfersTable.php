<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class TransfersTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('transfers'); 

        // Associations from CakePHP 2
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
        $this->belongsTo('Players', ['foreignKey' => 'player_id']);
        $this->hasMany('UserAuctions', ['foreignKey' => 'transfer_id']);
        $this->hasMany('UserBids', ['foreignKey' => 'transfer_id']);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('player_id');
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('mindivision');
        $validator->allowEmptyString('maxdivision');
        $validator->allowEmptyString('mincoin');
        $validator->allowEmptyString('mindiamond');
        $validator->allowEmptyString('starttime');
        $validator->allowEmptyString('endtime');
        $validator->allowEmptyString('extratime');
        $validator->allowEmptyString('registered_user');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['player_id'], 'Players'), [
            'errorField' => 'player_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
