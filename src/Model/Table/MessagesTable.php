<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;

use App\Service\NotificationTextService;

class MessagesTable extends Table
{
    use LocatorAwareTrait;

    private const BAD_WORDS = [
        'تلفن', 'مدیر', 'مدير', 'مشاور', 'سایت', 'جوایز', 'جایزه', '9099070279',
        'سرور', 'ترفند', 'برنده', 'پسورد', 'تبریک', 'ترفندی', 'رمز',
    ];

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('messages');

        $this->belongsTo('SenderUsers', ['foreignKey' => 'sender_user_id', 'className' => 'Users']);
        $this->belongsTo('ReceiverUsers', ['foreignKey' => 'receiver_user_id', 'className' => 'Users']);
        $this->hasMany('MessageContents', ['foreignKey' => 'message_id']);
    }

    public function unreadCount(int $userId): int
    {
        return $this->find()
            ->where([
                'OR' => [
                    ['receiver_user_id' => $userId, 'receiverstate' => 0],
                    ['sender_user_id' => $userId, 'senderstate' => 0],
                ],
            ])
            ->count();
    }

    public function inboxList(
        int $userId,
        int $start,
        int $length,
        int $type,
        int $startDate,
        int $endDate,
        bool $unityAgent
    ): array {
        $conditions = [
            'OR' => [['receiver_user_id' => $userId]],
            'type' => $type,
            'receiverstate IN' => [0, 1],
        ];
        if ($unityAgent) {
            $conditions['OR'][] = ['sender_user_id' => $userId];
        }
        if ($startDate !== 0) {
            $conditions['senddate >='] = $startDate;
            $conditions['senddate <='] = $endDate;
        }

        return $this->fetchMessageRows($conditions, $start, $length);
    }

    public function outboxList(int $userId, int $start, int $length): array
    {
        return $this->fetchMessageRows([
            'sender_user_id' => $userId,
            'senderstate IN' => [0, 1],
        ], $start, $length);
    }

    public function changeState(int $userId, string $messageIds, string $stateAction): void
    {
        $state = ($stateAction === 'delete') ? 2 : 1;
        $ids = array_filter(array_map('intval', explode(',', $messageIds)));

        $rows = $this->find()
            ->select(['id', 'sender_user_id', 'receiver_user_id'])
            ->where([
                'id IN' => $ids,
                'OR' => [
                    ['sender_user_id' => $userId],
                    ['receiver_user_id' => $userId],
                ],
            ])
            ->enableHydration(false)
            ->all();

        foreach ($rows as $row) {
            $entity = $this->get((int)$row['id']);
            if ($state === 2) {
                $entity->senderstate = 2;
                $entity->receiverstate = 2;
            } elseif ((int)$row['sender_user_id'] === $userId) {
                $entity->senderstate = 1;
            } else {
                $entity->receiverstate = 1;
            }
            $this->save($entity);
        }
    }

    public function sendToTeam(
        int $senderUserId,
        int $receiverTeamId,
        string $subject,
        string $content,
        int $replyMessageId = 0
    ): array {
        if (!$this->isContentValid($content)) {
            return ['ok' => false, 'message' => 'Bad words used in content'];
        }

        $teamsTable = $this->fetchTable('Teams');
        $team = $teamsTable->find()
            ->select(['user_id'])
            ->where(['id' => $receiverTeamId])
            ->enableHydration(false)
            ->first();
        if (!$team || empty($team['user_id'])) {
            return ['ok' => false, 'message' => 'User receiver does not exist.'];
        }

        $receiverUserId = (int)$team['user_id'];
        if ($receiverUserId === $senderUserId) {
            return ['ok' => false, 'message' => 'User receiver and User sender are the same !'];
        }
        if ($subject === '' || $content === '') {
            return ['ok' => false, 'message' => 'There is no message content or subject'];
        }

        $content = strip_tags($content, '<html><span><p><a>');
        $now = time();

        if ($replyMessageId > 0) {
            $message = $this->get($replyMessageId);
            $message = $this->patchEntity($message, [
                'sender_user_id'   => $senderUserId,
                'receiver_user_id' => $receiverUserId,
                'subject'          => $subject,
                'receiverstate'    => 0,
                'senderstate'      => 1,
                'senddate'         => $now,
                'type'             => 0,
            ]);
        } else {
            $message = $this->newEntity([
                'sender_user_id'   => $senderUserId,
                'receiver_user_id' => $receiverUserId,
                'subject'          => $subject,
                'receiverstate'    => 0,
                'senderstate'      => 1,
                'senddate'         => $now,
                'type'             => 0,
                'message_contents' => [[
                    'user_id' => $senderUserId,
                    'content' => $content,
                    'date'    => $now,
                ]],
            ]);
        }

        $saved = $this->save($message, ['associated' => ['MessageContents']]);
        if (!$saved) {
            return ['ok' => false, 'message' => 'fail'];
        }

        if ($replyMessageId > 0) {
            $this->fetchTable('MessageContents')->save($this->fetchTable('MessageContents')
                ->newEntity([
                    'message_id' => (int)$message->id,
                    'user_id'    => $senderUserId,
                    'content'    => $content,
                    'date'       => $now,
                ]));
        }

        (new \App\Service\PushNotificationService())->sendNewMessagePush($receiverUserId, $subject, $content);

        return ['ok' => true, 'id' => (int)$message->id];
    }

    public function userCanAccess(int $userId, int $messageId): bool
    {
        return (bool)$this->find()
            ->where([
                'id' => $messageId,
                'OR' => [
                    ['sender_user_id' => $userId, 'senderstate IN' => [0, 1]],
                    ['receiver_user_id' => $userId, 'receiverstate IN' => [0, 1]],
                ],
            ])
            ->count();
    }

    public function updateStatesAfterReply(int $messageId, int $senderState, int $receiverState, int $time): void
    {
        $this->updateAll(
            ['senderstate' => $senderState, 'receiverstate' => $receiverState, 'senddate' => $time],
            ['id' => $messageId]
        );
    }

    private function fetchMessageRows(array $conditions, int $start, int $length): array
    {
        $rows = $this->find()
            ->where($conditions)
            ->contain([
                'SenderUsers'   => ['fields' => ['id', 'teamname']],
                'ReceiverUsers' => ['fields' => ['id', 'teamname']],
                'MessageContents',
            ])
            ->orderBy(['Messages.senddate' => 'DESC', 'Messages.id' => 'DESC'])
            ->offset($start)
            ->limit($length)
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $sender = $row['sender_user'] ?? [];
            $receiver = $row['receiver_user'] ?? [];
            $contents = [];
            foreach ($row['message_contents'] ?? [] as $mc) {
                $contents[] = [
                    'id'         => $mc['id'] ?? null,
                    'user_id'    => $mc['user_id'] ?? null,
                    'message_id' => $mc['message_id'] ?? null,
                    'content'    => $mc['content'] ?? null,
                    'date'       => $mc['date'] ?? null,
                ];
            }
            unset($row['sender_user'], $row['receiver_user'], $row['message_contents']);
            $item = [
                'Message'      => [
                    'id'            => $row['id'],
                    'subject'       => $row['subject'],
                    'senddate'      => $row['senddate'],
                    'senderstate'   => $row['senderstate'],
                    'receiverstate' => $row['receiverstate'],
                ],
                'Senderuser'   => [
                    'id'       => $sender['id'] ?? null,
                    'teamname' => $sender['teamname'] ?? null,
                ],
                'Receiveruser' => [
                    'id'       => $receiver['id'] ?? null,
                    'teamname' => $receiver['teamname'] ?? null,
                ],
            ];
            if ($contents !== []) {
                $item['Messagecontent'] = $contents;
            }
            $result[] = $item;
        }

        return $result;
    }

    private function isContentValid(string $content): bool
    {
        $normalized = str_replace(' ', '', $content);
        foreach (self::BAD_WORDS as $word) {
            if (strpos($normalized, $word) !== false) {
                return false;
            }
        }

        return true;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('sender_user_id');
        $validator->allowEmptyString('receiver_user_id');
        $validator->allowEmptyString('subject')->maxLength('subject', 50);
        $validator->allowEmptyString('senddate');
        $validator->allowEmptyString('readdate');
        $validator->allowEmptyString('senderstate');
        $validator->allowEmptyString('receiverstate');
        $validator->allowEmptyString('type');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['sender_user_id'], 'SenderUsers'), [
            'errorField' => 'sender_user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['receiver_user_id'], 'ReceiverUsers'), [
            'errorField' => 'receiver_user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
