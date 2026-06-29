<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\Cache\Cache;
use Cake\ORM\Table;


class TeamsTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('teams');
        $this->setPrimaryKey('id');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);

        // Associations from CakePHP 2
        $this->hasMany('LeagueTables', ['foreignKey' => 'team_id']);
        $this->hasMany('HomeMatches', ['foreignKey' => 'home_team_id', 'className' => 'Matches']);
        $this->hasMany('MatchActions', ['foreignKey' => 'team_id']);
        $this->hasMany('UserPlayers', ['foreignKey' => 'team_id']);
        $this->hasMany('BuyerUserPlayerTransfers', ['foreignKey' => 'buyer_team_id', 'className' => 'UserPlayerTransfers']);
        $this->hasMany('SellerUserPlayerTransfers', ['foreignKey' => 'seller_team_id', 'className' => 'UserPlayerTransfers']);
        $this->hasMany('MatchUserPlayerPlaces', ['foreignKey' => 'team_id']);
        $this->hasMany('MatchTeamStrategies', ['foreignKey' => 'team_id']);
        $this->hasMany('TeamTrainCharts', ['foreignKey' => 'team_id']);
        $this->hasOne('TeamStrategies', ['foreignKey' => 'team_id']);
    }

    public function getInfoSimple(int $teamId): ?array
    {
        $cacheKey = 'TeamInfoSimple_' . $teamId;
        $cached = Cache::read($cacheKey, 'long');
        if (is_array($cached)) {
            return $cached;
        }

        $row = $this->find()
            ->where(['id' => $teamId])
            ->enableHydration(false)
            ->first();
        if ($row) {
            // Cake2 Team JSON (cached userteamInfoSimple) omits this internal column.
            unset($row['team_trained_time']);
            Cache::write($cacheKey, $row, 'long');
        }

        return $row ?: null;
    }

    /**
     * Knockout bracket winner slot — flat MatchTeamData shape (Home.User / Away.User).
     * Same fields as HomeMatch.Home: team row + User (id, hasphoto, teamname).
     */
    public function userteamInfoKnockout(int $teamId): array
    {
        $row = $this->find()
            ->where(['Teams.id' => $teamId])
            ->contain([
                'Users' => ['fields' => ['id', 'hasphoto', 'teamname']],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return [];
        }

        $user = $row['user'] ?? $row['users'] ?? [];
        unset($row['user'], $row['users']);

        return array_merge($row, ['User' => $user]);
    }

    public function updateHomekit(int $teamId, string $homekit): void
    {
        $this->updateAll(['homekit' => $homekit], ['id' => $teamId]);
    }

    public function incrementPlayerTransfers(int $teamId): void
    {
        $this->updateAll(
            ['player_transfers' => $this->query()->newExpr('player_transfers + 1')],
            ['id' => $teamId]
        );
    }

    public function setTeamTrainedTime(int $teamId, int $duration): void
    {
        $this->updateAll(['team_trained_time' => $duration], ['id' => $teamId]);
    }

    public function applyPlayerTrainTimeUsage(int $teamId, int $duration, int $remainBought): void
    {
        if ($remainBought >= $duration) {
            $this->updateAll(
                ['used_bought_trained_time' => $this->query()->newExpr('used_bought_trained_time + ' . (int)$duration)],
                ['id' => $teamId]
            );
            return;
        }

        if ($remainBought > 0) {
            $this->updateAll(
                [
                    'used_bought_trained_time' => $this->query()->newExpr('used_bought_trained_time + ' . (int)$remainBought),
                    'player_trained_time'      => $this->query()->newExpr('player_trained_time + ' . (int)($duration - $remainBought)),
                ],
                ['id' => $teamId]
            );
            return;
        }

        $this->updateAll(
            ['player_trained_time' => $this->query()->newExpr('player_trained_time + ' . (int)$duration)],
            ['id' => $teamId]
        );
    }

    public function teamIdByUserId(int $userId): ?int
    {
        $row = $this->find()
            ->select(['id'])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        return $row ? (int)$row['id'] : null;
    }

    public function teamPower(int $teamId): array
    {
        $playersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('UserPlayers');
        $rows = $playersTable->getAllUserplayerInfo($teamId);

        $teamPower = 0;
        $teamCond = 0;
        $teamForm = 0;
        $count = 0;

        foreach ($rows as $row) {
            $player = $row['Userplayer'];
            if (($player['location'] ?? '') === 'out') {
                continue;
            }
            $position = (string)($player['position'] ?? '');
            $teamPower += $playersTable->calcOverallPower($player, $position);
            $teamCond += (int)($player['cond'] ?? 0);
            $teamForm += (int)($player['form'] ?? 0);
            $count++;
        }

        if ($count === 0) {
            return ['teamPower' => 0, 'teamCond' => 0, 'teamForm' => 0];
        }

        return [
            'teamPower' => (int)($teamPower / $count),
            'teamCond'  => (int)($teamCond / $count),
            'teamForm'  => (int)($teamForm / $count),
        ];
    }

    public function resetTrainedTime(): int
    {
        return $this->updateAll(['player_trained_time' => 0], ['player_trained_time !=' => 0]);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('name')->maxLength('name', 250);
        $validator->allowEmptyString('fanclub');
        $validator->allowEmptyString('fanhappiness');
        $validator->allowEmptyString('sponsor_id');
        $validator->allowEmptyString('homekit')->maxLength('homekit', 15);
        $validator->allowEmptyString('awaykit')->maxLength('awaykit', 15);
        $validator->allowEmptyString('hasphoto');
        $validator->allowEmptyString('used_bought_trained_time');
        $validator->allowEmptyString('player_trained_time');
        $validator->allowEmptyString('player_transfers');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
