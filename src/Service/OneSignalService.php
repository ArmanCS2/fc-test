<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;
use Cake\Log\Log;

class OneSignalService
{
    public function sendDataToUser(array $playerIds, array $message): bool
    {
        $playerIds = array_values(array_filter($playerIds));
        if ($playerIds === []) {
            return false;
        }

        $appId = (string)Configure::read('Push.OneSignal.appId');
        $authKey = (string)Configure::read('Push.OneSignal.authKey');
        if ($appId === '' || $authKey === '') {
            Log::debug('OneSignalService: credentials not configured');
            return false;
        }

        $nav = '';
        $navSub = -1;
        $type = (string)($message['type'] ?? '');

        if (in_array($type, ['manager', 'friend', 'friendRequest'], true)) {
            $nav = 'Manager';
            $navSub = 3;
        } elseif (in_array($type, ['matchInvite', 'matchAccepted'], true)) {
            $nav = 'Friendly';
        } elseif ($type === 'buildingDowngrade') {
            $nav = 'Buildings';
        } elseif ($type === 'staffDowngrade') {
            $nav = 'Karkonan';
        } elseif ($type === 'newNotification') {
            $nav = 'Notification';
        } elseif ($type === 'newMessage') {
            $nav = 'Messages';
        } elseif ($type === 'playerCondition') {
            $nav = 'Tactics';
        }

        $fields = [
            'app_id'              => $appId,
            'include_player_ids'  => $playerIds,
            'contents'            => ['en' => (string)($message['content'] ?? '')],
            'headings'            => ['en' => (string)($message['title'] ?? '')],
            'data'                => ['update' => true],
        ];

        if ($nav !== '') {
            $fields['data']['navigation'] = $nav;
            $fields['data']['navigationSubNumber'] = $navSub;
        }

        $ch = curl_init('https://onesignal.com/api/v1/notifications');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'Authorization: Basic ' . $authKey,
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => json_encode($fields),
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $result = curl_exec($ch);
        if ($result === false) {
            Log::error('OneSignalService: curl failed');
        }
        curl_close($ch);

        return $result !== false;
    }
}
