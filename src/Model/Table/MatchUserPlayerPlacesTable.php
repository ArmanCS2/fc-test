<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class MatchUserPlayerPlacesTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('match_user_player_places');
    
        // Associations from CakePHP 2
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
        $this->belongsTo('UserPlayers', ['foreignKey' => 'userplayer_id']);
    }

    public function removeByMatchId(int $matchId): void
    {
        if ($matchId <= 0) {
            return;
        }

        $this->deleteAll(['match_id' => $matchId]);
    }

    /**
     * @return list<array{Matchtuserplayerplace:array<string,mixed>}>
     */
    public function getPlacesByMatchId(int $matchId): array
    {
        $rows = $this->find()
            ->where(['match_id' => $matchId])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(
            static fn(array $row): array => ['Matchtuserplayerplace' => $row],
            $rows
        );
    }

    public function removePlayerFromPendingMatches(int $teamId, int $userplayerId): void
    {
        $rows = $this->find()
            ->select(['MatchUserPlayerPlaces.id', 'MatchUserPlayerPlaces.match_id'])
            ->matching('Matches', function ($q) use ($teamId) {
                return $q->where([
                    'Matches.state' => 0,
                    'OR' => [
                        ['Matches.home_team_id' => $teamId],
                        ['Matches.away_team_id' => $teamId],
                    ],
                ]);
            })
            ->where(['MatchUserPlayerPlaces.userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return;
        }

        $placeIds = array_column($rows, 'id');
        $matchIds = array_unique(array_column($rows, 'match_id'));

        $this->deleteAll(['id IN' => $placeIds]);
        $this->fetchTable('MatchTeamStrategies')->deleteAll(['match_id IN' => $matchIds]);
    }

    public function mergeMatchPlaces(int $matchId, int $teamId, array $userplayerIds, array $userplayers): array
    {
        $places = $this->find()
            ->where([
                'match_id' => $matchId,
                'team_id' => $teamId,
                'userplayer_id IN' => $userplayerIds,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        foreach ($userplayers as $key => $userplayer) {
            foreach ($places as $place) {
                if ((int)$userplayer['Userplayer']['id'] !== (int)$place['userplayer_id']) {
                    continue;
                }
                $userplayers[$key]['Userplayer']['cond'] = $place['cond'];
                $userplayers[$key]['Userplayer']['confidence'] = $place['confidence'];
                $userplayers[$key]['Userplayer']['form'] = $place['form'];
                $userplayers[$key]['Userplayer']['location'] = $place['location'];
                $userplayers[$key]['Userplayer']['placex'] = $place['placex'];
                $userplayers[$key]['Userplayer']['placey'] = $place['placey'];
                $userplayers[$key]['Userplayer']['iscaptain'] = $place['iscaptain'];
            }
        }

        return $userplayers;
    }

    public function getUserplayerIdsByLocation(int $matchId, int $teamId, string $location): array
    {
        $rows = $this->find()
            ->select(['userplayer_id'])
            ->where(['match_id' => $matchId, 'team_id' => $teamId, 'location' => $location])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => (int)$row['userplayer_id'], $rows);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('cond');
        $validator->allowEmptyString('confidence');
        $validator->allowEmptyString('power');
        $validator->allowEmptyString('form');
        $validator->allowEmptyString('location');
        $validator->allowEmptyString('placex');
        $validator->allowEmptyString('placey');
        $validator->allowEmptyString('iscaptain');
        $validator->allowEmptyString('overall_power');
        $validator->allowEmptyString('setbyengine');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['userplayer_id'], 'UserPlayers'), [
            'errorField' => 'userplayer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
