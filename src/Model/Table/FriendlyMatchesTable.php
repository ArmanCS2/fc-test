<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\ORM\Locator\LocatorAwareTrait;

class FriendlyMatchesTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('friendly_matches');
        $this->belongsTo('FromTeams', ['foreignKey' => 'from_team_id', 'className' => 'Teams']);
        $this->belongsTo('ToTeams', ['foreignKey' => 'to_team_id', 'className' => 'Teams']);
        $this->belongsTo('Matches', ['foreignKey' => 'match_id']);
    }

    public function getPendingMatches(int $teamId): array
    {
        return $this->findRequests($teamId, true);
    }

    public function showAllRequest(int $teamId, int $startTime, int $endTime): array
    {
        $pending = $this->findRequests($teamId, true);
        $approved = $this->findRequests($teamId, false, $startTime, $endTime + 14 * 24 * 3600);

        return array_merge($approved, $pending);
    }

    private function findRequests(int $teamId, bool $pendingOnly, ?int $startTime = null, ?int $endTime = null): array
    {
        $conditions = [
            'OR' => [
                ['from_team_id' => $teamId],
                ['to_team_id' => $teamId],
            ],
        ];

        if ($pendingOnly) {
            $conditions['FriendlyMatches.state'] = 'pending';
            $query = $this->find()->where($conditions)->contain(['FromTeams', 'ToTeams']);
        } else {
            $conditions['FriendlyMatches.state <>'] = 'pending';
            $query = $this->find()
                ->where($conditions)
                ->matching('Matches', function ($q) use ($startTime, $endTime) {
                    return $q->where([
                        'Matches.matchtime >=' => (int)$startTime,
                        'Matches.matchtime <=' => (int)$endTime,
                    ]);
                })
                ->contain(['FromTeams', 'ToTeams', 'Matches']);
        }

        $rows = $query->enableHydration(false)->all()->toList();
        $result = [];
        foreach ($rows as $row) {
            $from = $row['from_team'] ?? $row['from_teams'] ?? null;
            $to = $row['to_team'] ?? $row['to_teams'] ?? null;
            if (is_array($from)) {
                unset($from['team_trained_time']);
            }
            if (is_array($to)) {
                unset($to['team_trained_time']);
            }
            $match = $row['match'] ?? $row['matchs'] ?? null;
            unset($row['from_team'], $row['from_teams'], $row['to_team'], $row['to_teams'], $row['match'], $row['matchs']);
            $item = [
                'Friendlymatch' => $row,
                'FromTeam'      => $from,
                'ToTeam'        => $to,
            ];
            if ($match !== null) {
                $item['Match'] = $match;
            }
            $result[] = $item;
        }

        return $result;
    }

    public function getPendingFriendlyRequest(int $teamId): int
    {
        return $this->find()
            ->where(['to_team_id' => $teamId, 'state' => 'pending'])
            ->count();
    }

    public function removeFriendlyMatchRequest(string $state, int $beforeTime, int $limit = 100): int
    {
        $rows = $this->find()
            ->select(['id', 'to_team_id', 'time'])
            ->where([
                'time <' => $beforeTime,
                'state'  => $state,
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $teamsTable = $this->fetchTable('Teams');
        $notificationsTable = $this->fetchTable('UserNotifications');
        $removed = 0;

        foreach ($rows as $row) {
            $requestTime = (int)$row['time'];
            $requestId = (int)$row['id'];
            if (!$this->deleteAll(['id' => $requestId])) {
                continue;
            }

            $invitedTeamId = (int)$row['to_team_id'];
            $team = $teamsTable->getInfoSimple($invitedTeamId);
            $targetUserId = (int)($team['user_id'] ?? 0);
            if ($targetUserId > 0) {
                $notificationsTable->removeNotification(
                    $targetUserId,
                    0,
                    'friendly match request',
                    $requestTime
                );
            }

            $removed++;
        }

        return $removed;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('from_team_id');
        $validator->allowEmptyString('to_team_id');
        $validator->allowEmptyString('match_id');
        $validator->allowEmptyString('time');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['from_team_id'], 'FromTeams'), [
            'errorField' => 'from_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['to_team_id'], 'ToTeams'), [
            'errorField' => 'to_team_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['match_id'], 'Matches'), [
            'errorField' => 'match_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
