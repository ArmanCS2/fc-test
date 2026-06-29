<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class UserTrophiesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_trophies');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Leagues', ['foreignKey' => 'league_id']);
    }

    public function userTrophySimple(int $userId, int $teamId): array
    {
        $rows = $this->find()
            ->where(['UserTrophies.user_id' => $userId])
            ->contain([
                'Leagues' => [
                    'LeagueTables' => function ($q) use ($teamId) {
                        return $q->select(['points', 'team_id', 'league_id'])
                            ->where(['LeagueTables.team_id' => $teamId]);
                    },
                    'fields' => ['division', 'season', 'id'],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $out = [];
        foreach ($rows as $row) {
            $trophy = $row;
            unset($trophy['league']);
            $league = $row['league'] ?? [];
            $leagueTableRows = $league['league_tables'] ?? $league['leaguetables'] ?? null;
            if ($leagueTableRows !== null) {
                $league['Leaguetable'] = $leagueTableRows;
                unset($league['league_tables'], $league['leaguetables']);
            }
            unset($league['id']);
            $out[] = [
                'Usertrophy' => $trophy,
                'League'     => $league,
            ];
        }

        return $out;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('league_id');
        $validator->allowEmptyString('trophy');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['league_id'], 'Leagues'), [
            'errorField' => 'league_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
