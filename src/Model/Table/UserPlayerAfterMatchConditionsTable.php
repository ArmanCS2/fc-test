<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class UserPlayerAfterMatchConditionsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string { return 'game'; }
    public function initialize(array $config): void { parent::initialize($config); $this->setTable('user_player_after_match_conditions'); 

        // Associations from CakePHP 2
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
    }

    public function removeByMatchId(int $matchId): void
    {
        if ($matchId <= 0) {
            return;
        }

        $this->deleteAll(['match_id' => $matchId]);
    }

    public function clearAppliedMatchesBeforeSeason(int $currentSeason): bool
    {
        $currentSeason = (int)$currentSeason;
        if ($currentSeason <= 1) {
            return false;
        }

        $table = $this->getTable();
        $sql = "
            DELETE c
            FROM `{$table}` c
            INNER JOIN matches m ON m.id = c.match_id
            WHERE m.state = 2
              AND (
                    (
                        m.season IS NOT NULL
                        AND m.season < {$currentSeason}
                    )
                    OR
                    (
                        m.matchtype = 'friendly'
                        AND m.season IS NULL
                        AND m.matchtime < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))
                    )
              )
        ";

        $this->getConnection()->execute($sql);

        return true;
    }

    /**
     * @return array{Home:list<array<string,mixed>>,Away:list<array<string,mixed>>}
     */
    public function underplayedMatchConditionTeamSeparated(int $matchId, int $homeId, int $awayId): array
    {
        $rows = $this->find()
            ->where(['match_id' => $matchId])
            ->contain(['UserPlayers' => ['fields' => ['id', 'team_id']]])
            ->enableHydration(false)
            ->all()
            ->toList();

        $places = $this->fetchTable('MatchUserPlayerPlaces')->getPlacesByMatchId($matchId);
        $placeByUserplayerId = [];
        foreach ($places as $place) {
            $placeRow = $place['Matchtuserplayerplace'] ?? $place;
            $placeByUserplayerId[(int)($placeRow['userplayer_id'] ?? 0)] = $placeRow;
        }

        $homeCond = [];
        $awayCond = [];

        foreach ($rows as $row) {
            $condition = $row;
            unset($condition['user_player'], $condition['userplayers'], $condition['UserPlayers']);
            $player = $row['user_player'] ?? $row['userplayers'] ?? $row['UserPlayers'] ?? [];
            $userplayerId = (int)($condition['userplayer_id'] ?? 0);
            $place = $placeByUserplayerId[$userplayerId] ?? null;
            if (!$place || ($place['location'] ?? '') !== 'in') {
                continue;
            }

            $teamId = (int)($player['team_id'] ?? 0);
            if ($teamId === $homeId) {
                $homeCond[] = $condition;
            } elseif ($teamId === $awayId) {
                $awayCond[] = $condition;
            }
        }

        return ['Home' => $homeCond, 'Away' => $awayCond];
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('cond');
        $validator->allowEmptyString('teamwork');
        $validator->allowEmptyString('experience');
        $validator->allowEmptyString('confidence');
        $validator->allowEmptyString('injury');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
