<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Service\NotificationTextService;
use Cake\ORM\Locator\LocatorAwareTrait;

class FriendsTable extends Table
{
    use LocatorAwareTrait;
    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('friends');
        $this->belongsTo('SecondUsers', ['foreignKey' => 'second_user_id', 'className' => 'Users']);
        $this->belongsTo('RequesterUsers', ['foreignKey' => 'requester_user_id', 'className' => 'Users']);
    }

    public function getFriendList(int $userId, int $start, int $length): array
    {
        $rows = $this->find()
            ->where([
                'OR' => [
                    ['requester_user_id' => $userId],
                    ['second_user_id' => $userId],
                ],
            ])
            ->contain([
                'RequesterUsers' => ['fields' => ['id', 'teamname', 'hasphoto']],
                'SecondUsers'    => ['fields' => ['id', 'teamname', 'hasphoto']],
            ])
            ->offset($start)
            ->limit($length)
            ->enableHydration(false)
            ->all()
            ->toList();

        $teamsTable = $this->getTableLocator()->get('Teams');
        $friendsList = [];

        foreach ($rows as $friend) {
            $requester = $friend['requester_user'] ?? [];
            $second = $friend['second_user'] ?? [];
            $friendRow = $friend;
            unset($friendRow['requester_user'], $friendRow['second_user']);

            if ((int)($requester['id'] ?? 0) !== $userId) {
                $temp = $requester;
                if ((int)($friendRow['state'] ?? 0) === 0) {
                    $temp['canApprove'] = true;
                }
                $temp['teamId'] = $teamsTable->teamIdByUserId((int)$requester['id']);
            } else {
                $temp = $second;
                $temp['canApprove'] = false;
                $temp['teamId'] = $teamsTable->teamIdByUserId((int)$second['id']);
            }

            $temp['request_id'] = $friendRow['id'];
            $temp['state'] = $friendRow['state'];
            $friendsList[] = $temp;
        }

        return $friendsList;
    }

    public function countForUser(int $userId): int
    {
        return $this->find()
            ->where([
                'OR' => [
                    ['second_user_id' => $userId],
                    ['requester_user_id' => $userId],
                ],
            ])
            ->count();
    }

    public function findBetweenUsers(int $userId, int $otherUserId): ?array
    {
        return $this->find()
            ->where([
                'OR' => [
                    ['second_user_id' => $userId, 'requester_user_id' => $otherUserId],
                    ['second_user_id' => $otherUserId, 'requester_user_id' => $userId],
                ],
            ])
            ->enableHydration(false)
            ->first();
    }

    public function findAcceptedBetween(int $userId, int $otherUserId): ?array
    {
        return $this->find()
            ->where([
                'OR' => [
                    ['second_user_id' => $userId, 'requester_user_id' => $otherUserId],
                    ['second_user_id' => $otherUserId, 'requester_user_id' => $userId],
                ],
                'state' => 1,
            ])
            ->enableHydration(false)
            ->first();
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('requester_user_id');
        $validator->allowEmptyString('second_user_id');
        $validator->allowEmptyString('date');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['second_user_id'], 'SecondUsers'), [
            'errorField' => 'second_user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['requester_user_id'], 'RequesterUsers'), [
            'errorField' => 'requester_user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
