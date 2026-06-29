<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class TeamStrategiesTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('team_strategies');
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
    }

    public function resetTeamStrategy(int $teamId, int $oldUserPlayerId): void
    {
        $strategy = $this->find()
            ->where(['team_id' => $teamId])
            ->enableHydration(false)
            ->first();

        if (!$strategy) {
            return;
        }

        $updated = [];
        foreach (['RC', 'LC', 'LFK', 'SFK', 'PK', 'ATT'] as $field) {
            if ((int)($strategy[$field] ?? 0) === $oldUserPlayerId) {
                $this->updateAll([$field => null], ['team_id' => $teamId]);
                $updated[] = $field;
            }
        }

        if ($updated === []) {
            return;
        }

        $matchesTable = $this->fetchTable('Matches');
        $matchIds = $matchesTable->find()
            ->select(['id'])
            ->where([
                'state' => 0,
                'OR' => [
                    ['home_team_id' => $teamId],
                    ['away_team_id' => $teamId],
                ],
            ])
            ->enableHydration(false)
            ->all()
            ->extract('id')
            ->map(fn($id) => (int)$id)
            ->toList();

        if ($matchIds === []) {
            return;
        }

        $matchStrategiesTable = $this->fetchTable('MatchTeamStrategies');
        foreach ($updated as $field) {
            $matchStrategiesTable->updateAll([$field => null], ['match_id IN' => $matchIds]);
        }
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('strategy');
        $validator->allowEmptyString('RC');
        $validator->allowEmptyString('LC');
        $validator->allowEmptyString('LFK');
        $validator->allowEmptyString('SFK');
        $validator->allowEmptyString('PK');
        $validator->allowEmptyString('ATT');
        $validator->allowEmptyString('pressing');
        $validator->allowEmptyString('plsupport');
        $validator->allowEmptyString('suprange');
        $validator->allowEmptyString('defline');
        $validator->allowEmptyString('attdef');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
