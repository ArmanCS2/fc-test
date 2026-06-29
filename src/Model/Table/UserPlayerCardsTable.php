<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class UserPlayerCardsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_player_cards');
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
    }

    public function getAllUserPlayerCardsInfo(int $userplayerId): array
    {
        $rows = $this->find()
            ->where(['userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => ['Userplayercard' => $row], $rows);
    }

    public function deleteUserplayerCard(int $userplayerId): void
    {
        $this->deleteAll(['userplayer_id' => $userplayerId]);
    }

    public function deleteAllUserplayerCards(): void
    {
        $this->deleteAll(['id >' => 0]);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('matchtype');
        $validator->allowEmptyString('card');
        $validator->allowEmptyString('bothcard');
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
