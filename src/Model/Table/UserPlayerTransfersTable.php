<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
use Cake\ORM\Locator\LocatorAwareTrait;
class UserPlayerTransfersTable extends Table
{
    use LocatorAwareTrait;
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_player_transfers');
    
        // Associations from CakePHP 2
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
        $this->belongsTo('BuyerTeams', ['foreignKey' => 'buyer_team_id', 'className' => 'Teams']);
        $this->belongsTo('SellerTeams', ['foreignKey' => 'seller_team_id', 'className' => 'Teams']);
    }

    public function countSeasonTransfers(int $teamId): int
    {
        $settingsTable = $this->fetchTable('Settings');
        $season = $settingsTable->getSetting('season');

        $league = $this->fetchTable('Leagues')->find()
            ->select(['starttime', 'endtime'])
            ->where(['season' => $season])
            ->enableHydration(false)
            ->first();

        $starttime = (int)($league['starttime'] ?? 0);
        $endtime   = (int)($league['endtime'] ?? time());

        return $this->find()
            ->where([
                'OR' => [
                    ['buyer_team_id' => $teamId],
                    ['seller_team_id' => $teamId],
                ],
                'time >=' => $starttime,
                'time <=' => $endtime,
            ])
            ->count();
    }

    public function getFormattedHistory(int $userplayerId): array
    {
        $rows = $this->find()
            ->where(['userplayer_id' => $userplayerId])
            ->contain([
                'BuyerTeams' => [
                    'fields' => ['id', 'user_id'],
                    'Users' => ['fields' => ['teamname', 'hasphoto']],
                ],
                'SellerTeams' => [
                    'fields' => ['id', 'user_id'],
                    'Users' => ['fields' => ['teamname', 'hasphoto']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $transferList = [];
        foreach ($rows as $tr) {
            $buyerUser  = $tr['buyer_team']['user'] ?? $tr['buyer_team']['users'] ?? $tr['buyer_teams']['user'] ?? $tr['buyer_teams']['users'] ?? [];
            $sellerUser = $tr['seller_team']['user'] ?? $tr['seller_team']['users'] ?? $tr['seller_teams']['user'] ?? $tr['seller_teams']['users'] ?? [];
            $transferList[] = [
                'userplayer_id'      => $tr['userplayer_id'],
                'buyer_team_id'      => $tr['buyer_team_id'],
                'seller_team_id'     => $tr['seller_team_id'],
                'age'                => $tr['age'],
                'overall_power'      => $tr['overall_power'],
                'fee_coin'           => $tr['fee_coin'],
                'fee_diamond'        => $tr['fee_diamond'],
                'time'               => $tr['time'],
                'buyerTeam'          => $buyerUser['teamname'] ?? '',
                'BuyerteamHasphoto'  => (int)($buyerUser['hasphoto'] ?? 0),
                'sellerTeam'         => $sellerUser['teamname'] ?? '',
                'SellerteamHasphoto' => (int)($sellerUser['hasphoto'] ?? 0),
            ];
        }

        return $transferList;
    }

    public function getUserplayerTransferredList(array $options): array
    {
        $conditions = [];
        if (!empty($options['buyer_team_id'])) {
            $conditions['buyer_team_id'] = (int)$options['buyer_team_id'];
        }
        if (!empty($options['seller_team_id'])) {
            $conditions['seller_team_id'] = (int)$options['seller_team_id'];
        }
        if ($conditions === []) {
            return [];
        }

        $rows = $this->find()
            ->where($conditions)
            ->contain([
                'UserPlayers' => ['fields' => ['name', 'position']],
                'BuyerTeams'  => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['teamname', 'hasphoto']],
                ],
                'SellerTeams' => [
                    'fields' => ['id', 'user_id'],
                    'Users'  => ['fields' => ['teamname', 'hasphoto']],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $list = [];
        foreach ($rows as $row) {
            $player = $row['user_player'] ?? $row['userplayer'] ?? $row['userplayers'] ?? [];
            $buyerTeamRow = $row['buyer_team'] ?? $row['buyer_teams'] ?? [];
            $sellerTeamRow = $row['seller_team'] ?? $row['seller_teams'] ?? [];
            $buyerUser = $buyerTeamRow['user'] ?? $buyerTeamRow['users'] ?? [];
            $sellerUser = $sellerTeamRow['user'] ?? $sellerTeamRow['users'] ?? [];
            unset($row['user_player'], $row['userplayer'], $row['userplayers'], $row['buyer_team'], $row['seller_team'], $row['buyer_teams'], $row['seller_teams']);
            $list[] = array_merge($row, $player, [
                'buyerTeam'          => $buyerUser['teamname'] ?? '',
                'BuyerteamHasphoto'  => (int)($buyerUser['hasphoto'] ?? 0),
                'sellerTeam'         => $sellerUser['teamname'] ?? '',
                'SellerteamHasphoto' => (int)($sellerUser['hasphoto'] ?? 0),
            ]);
        }

        return $list;
    }

    public function howManyTransferDone(int $teamId): int
    {
        return $this->countSeasonTransfers($teamId);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('buyer_team_id');
        $validator->allowEmptyString('seller_team_id');
        $validator->allowEmptyString('age');
        $validator->allowEmptyString('overall_power');
        $validator->allowEmptyString('fee_coin');
        $validator->allowEmptyString('fee_diamond');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['buyer_team_id'], 'BuyerTeams'), [
            'errorField' => 'buyer_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['seller_team_id'], 'SellerTeams'), [
            'errorField' => 'seller_team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
