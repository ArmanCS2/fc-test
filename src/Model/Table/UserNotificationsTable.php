<?php
declare(strict_types=1);
namespace App\Model\Table;
use Cake\ORM\Table;
use App\Service\NotificationTextService;

class UserNotificationsTable extends Table
{
    public static function defaultConnectionName(): string { return 'game'; }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_notifications');
    
        // Associations from CakePHP 2
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    public function unreadCount(int $userId): int
    {
        return $this->find()
            ->where(['user_id' => $userId, 'state' => 0])
            ->count();
    }

    public function getRecentRows(int $userId, int $limit = 10): array
    {
        return $this->find()
            ->select(['id', 'playername', 'event', 'teamname', 'userplayer_id', 'time', 'state'])
            ->where(['user_id' => $userId, 'state IN' => [0, 1]])
            ->orderBy(['id' => 'DESC'])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function getNotifications(int $userId): array
    {
        $rows = $this->find()
            ->where(['user_id' => $userId, 'state IN' => [0, 1]])
            ->orderBy(['id' => 'DESC'])
            ->limit(10)
            ->enableHydration(false)
            ->all()
            ->toList();

        return NotificationTextService::formatList($rows);
    }

    public function saveNotification(
        int $userId,
        ?int $userplayerId,
        ?string $playerName,
        ?string $teamName,
        string $event
    ): void {
        $data = [
            'user_id'       => $userId,
            'userplayer_id' => $userplayerId,
            'playername'    => $playerName,
            'teamname'      => $teamName,
            'event'         => $event,
            'time'          => time(),
        ];
        if ($event === 'injury' || $event === 'won auction') {
            $data['push'] = 0;
        }
        $this->save($this->newEntity($data));
    }

    public function changeStateForUser(int $userId, string $ids, int $state): void
    {
        $idList = array_filter(array_map('intval', explode(',', $ids)));
        if ($idList === []) {
            return;
        }
        $this->updateAll(['state' => $state], ['id IN' => $idList, 'user_id' => $userId]);
    }

    public function markAllDeleted(int $userId): void
    {
        $this->updateAll(['state' => 2], ['user_id' => $userId]);
    }

    public function saveTransferNotification(
        int $userId,
        int $userplayerId,
        string $playerName,
        string $teamName
    ): void {
        $this->save($this->newEntity([
            'user_id'       => $userId,
            'userplayer_id' => $userplayerId,
            'playername'    => $playerName,
            'teamname'      => $teamName,
            'event'         => 'transfer player',
            'time'          => time(),
        ]));
    }

    public function deleteNotification(int $userplayerId, string $event): void
    {
        $this->deleteAll(['userplayer_id' => $userplayerId, 'event' => $event]);
    }

    public function removeNotification(int $userId, ?int $userplayerId, string $event, int $time): void
    {
        $this->deleteAll([
            'user_id'       => $userId,
            'userplayer_id' => $userplayerId ?? 0,
            'event'         => $event,
            'time >='       => $time - 5,
            'time <='       => $time + 5,
        ]);
    }

    public function deleteAllNotifications(): void
    {
        $this->deleteAll([
            'userplayer_id >' => 0,
            'event NOT IN'    => ['age', 'injury'],
        ]);
        $this->deleteAll(['time <' => time() - 3600 * 24 * 30]);
    }

    public function pusher(): int
    {
        $rows = $this->find()
            ->where(['push' => 0, 'event' => 'injury'])
            ->limit(100)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $pushService = new \App\Service\PushNotificationService();
        $ids = [];

        foreach ($rows as $row) {
            $pushService->sendPushNotification($row);
            $ids[] = (int)$row['id'];
        }

        if ($ids !== []) {
            $this->updateAll(['push' => 1], ['id IN' => $ids]);
        }

        return count($ids);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('userplayer_id');
        $validator->allowEmptyString('playername')->maxLength('playername', 50);
        $validator->allowEmptyString('teamname')->maxLength('teamname', 30);
        $validator->allowEmptyString('event');
        $validator->allowEmptyString('time');
        $validator->allowEmptyString('push');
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
