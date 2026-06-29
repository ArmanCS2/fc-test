<?php
declare(strict_types=1);

namespace App\Service;

use Cake\ORM\TableRegistry;

class PushNotificationService
{
    public function sendPushNotification(array $data): void
    {
        $userId = (int)($data['user_id'] ?? 0);
        if ($userId <= 0) {
            return;
        }

        $uuid = $this->userUuid($userId);
        if ($uuid === null) {
            return;
        }

        $playerName = h((string)($data['playername'] ?? ''));
        $teamName = h((string)($data['teamname'] ?? ''));
        $event = (string)($data['event'] ?? '');
        $customData = null;

        $pushMessage = LocaleService::withUserLanguage($userId, function () use ($event, $playerName, $teamName, $data, &$customData) {
            return $this->buildPushMessage($event, $playerName, $teamName, $data, $customData);
        });

        if ($pushMessage === null) {
            return;
        }

        (new FcmService())->send(
            [$uuid],
            $pushMessage['title'],
            $pushMessage['content'],
            $pushMessage['type'],
            $customData
        );
    }

    /**
     * @param mixed $customData
     * @return array{type:string,title:string,content:string}|null
     */
    private function buildPushMessage(string $event, string $playerName, string $teamName, array $data, &$customData): ?array
    {
        switch ($event) {
            case '2 yellow cards':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('statsYellowCard'),
                    'content' => __('%s  get 2 yellow cards be careful, try to substitute him.', $playerName),
                ];
            case 'red card':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('statsRedCard'),
                    'content' => __('%s  get red card be careful, you cant use him in this season anymore.', $playerName),
                ];
            case 'energy':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('energyNotificationTitle'),
                    'content' => __('%s  energy is low try to substitute.', $playerName),
                ];
            case 'spirit':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('spiritNotificationTitle'),
                    'content' => __('%s  spirit is low try to substitute.', $playerName),
                ];
            case 'age':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('ageNotificationTitle'),
                    'content' => __('%s  is old, it is a good idea to hire new player', $playerName),
                ];
            case 'injury':
                $customData = ['FcmAnalytic' => 'injury'];
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('injuryNotificationTitle'),
                    'content' => __('%s  is injured, check out the team tactic', $playerName),
                ];
            case 'suspended':
                return [
                    'type'    => 'playerCondition',
                    'title'   => __('suspended'),
                    'content' => __('%s  suspended, you cant use him in next match.', $playerName),
                ];
            case 'friend request':
                return [
                    'type'    => 'friendRequest',
                    'title'   => __('friendRequest'),
                    'content' => __('%s  wants to be friend with you.Do you accept ?', $teamName),
                ];
            case 'friendly match request':
                return [
                    'type'    => 'matchInvite',
                    'title'   => __('request friendly match'),
                    'content' => __('%s  requested friendly match.Do you accept ?', $teamName),
                ];
            case 'transfer player':
                return [
                    'type'    => 'transfer',
                    'title'   => __('transfer_player'),
                    'content' => __('%s  transferred  to team %s successfully', $playerName, $teamName),
                ];
            case 'fans satisfaction':
                return [
                    'type'    => 'manager',
                    'title'   => __('fans satisfaction'),
                    'content' => __('Fans satisfaction is low, try to reduce ticket price and win games.'),
                ];
            case 'economic problem':
                return [
                    'type'    => 'manager',
                    'title'   => __('economic problem'),
                    'content' => __('Please check out finance section.'),
                ];
            case 'won auction':
                $customData = ['FcmAnalytic' => 'won auction'];
                return [
                    'type'    => 'transfer',
                    'title'   => __('Horaaa'),
                    'content' => __('you won the auction'),
                ];
            case 'new bid':
                $customData = isset($data['data']) && is_array($data['data']) ? $data['data'] : null;
                return [
                    'type'    => 'transfer',
                    'title'   => __('new bid'),
                    'content' => __('Please check out transfer section.'),
                ];
        }

        return null;
    }

    public function sendNewMessagePush(int $targetUserId, string $subject, string $content): void
    {
        $uuid = $this->userUuid($targetUserId);
        if ($uuid === null) {
            return;
        }

        (new OneSignalService())->sendDataToUser([$uuid], [
            'type'    => 'newMessage',
            'title'   => $subject,
            'content' => preg_replace('/<[^>]*>/', '', $content),
        ]);
    }

    private function userUuid(int $userId): ?string
    {
        $row = TableRegistry::getTableLocator()->get('Users')->find()
            ->select(['uuid'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        $uuid = trim((string)($row['uuid'] ?? ''));

        return $uuid !== '' ? $uuid : null;
    }
}
