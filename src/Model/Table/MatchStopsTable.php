<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
class MatchStopsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('match_stops'); 

        // Associations from CakePHP 2
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
    }

    public function matchStops(int $matchId): array
    {
        return $this->find()
            ->select(['id', 'time', 'type'])
            ->where(['match_id' => $matchId])
            ->enableHydration(false)
            ->all()
            ->map(fn($row) => ['Matchestop' => $row])
            ->toList();
    }

    public function findStopFromTime(int $matchId, int $roundTime): ?array
    {
        return $this->find()
            ->where(['match_id' => $matchId, 'time >=' => $roundTime])
            ->orderBy(['time' => 'ASC'])
            ->enableHydration(false)
            ->first();
    }

    public function removeForMatch(int $matchId): void
    {
        $this->deleteAll(['match_id' => $matchId]);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('time');
        $validator->allowEmptyString('type')->maxLength('type', 10);
        $validator->allowEmptyString('gamedata');
        $validator->allowEmptyString('matchdata');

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
