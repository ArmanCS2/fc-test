<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class UserAuctionsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_auctions');
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
        $this->belongsTo('Transfers', ['foreignKey' => 'transfer_id']);
    }

    public function isUserRegisteredInAuction(int $teamId, int $transferId): bool
    {
        return $this->exists(['team_id' => $teamId, 'transfer_id' => $transferId]);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('transfer_id');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['transfer_id'], 'Transfers'), [
            'errorField' => 'transfer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
