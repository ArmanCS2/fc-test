<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;


class MatchSubstitutesTable extends Table
{
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('match_substitutes');

        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
    }

    public function getSubstitute(int $matchId, ?int $teamId = null): array
    {
        $conditions = ['match_id' => $matchId];
        if ($teamId) {
            $conditions['team_id'] = $teamId;
        }

        return $this->find()
            ->where($conditions)
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function saveSubstitutes(array $rows): void
    {
        foreach ($rows as $row) {
            $this->save($this->newEntity($row));
        }
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('userplayer_id_bench');
        $validator->allowEmptyString('userplayer_id_in');
        $validator->allowEmptyString('side')->maxLength('side', 4);
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
