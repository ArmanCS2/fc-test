<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Log\Log;
use Google\Client as GoogleClient;

class FcmService
{
    private string $projectId = 'api-project-962458765025';
    private string $clientId = '';
    private string $clientEmail = '';
    private string $privateKey = '';

    public function send(array $registrationIds, string $title, string $body, string $type, ?array $data = null): bool
    {
        $registrationIds = array_values(array_filter($registrationIds));
        if ($registrationIds === []) {
            return false;
        }

        if ($this->privateKey === '') {
            Log::debug('FcmService: private_key not configured');
            return false;
        }

        $accessToken = $this->accessToken();
        if ($accessToken === null) {
            return false;
        }

        $url = 'https://fcm.googleapis.com/v1/projects/' . $this->projectId . '/messages:send';
        $ok = true;

        foreach ($registrationIds as $token) {
            $message = [
                'message' => [
                    'token' => $token,
                    'notification' => [
                        'title' => $title,
                        'body'  => $body,
                    ],
                    'android' => [
                        'priority' => 'HIGH',
                        'notification' => [
                            'channel_id' => $type,
                            'sound'      => 'default',
                        ],
                    ],
                ],
            ];

            $stringData = $this->stringifyData($data);
            if ($stringData !== []) {
                $message['message']['data'] = $stringData;
            }

            $ch = curl_init($url);
            curl_setopt_array($ch, [
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => [
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                ],
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POSTFIELDS     => json_encode($message),
                CURLOPT_TIMEOUT        => 15,
            ]);

            $result = curl_exec($ch);
            $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            if ($result === false || $httpCode < 200 || $httpCode >= 300) {
                $ok = false;
                Log::error('FcmService: send failed http=' . $httpCode . ' body=' . substr((string)$result, 0, 300));
            }
            curl_close($ch);
        }

        return $ok;
    }

    private function accessToken(): ?string
    {
        try {
            $client = new GoogleClient();
            $client->setAuthConfig([
                'project_id'   => $this->projectId,
                'client_id'    => $this->clientId,
                'client_email' => $this->clientEmail,
                'private_key'  => $this->privateKey,
            ]);
            $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
            $token = $client->fetchAccessTokenWithAssertion();
            $accessToken = is_array($token) ? (string)($token['access_token'] ?? '') : '';

            return $accessToken !== '' ? $accessToken : null;
        } catch (\Throwable $e) {
            Log::error('FcmService: auth failed: ' . $e->getMessage());

            return null;
        }
    }

    /**
     * @return array<string, string>
     */
    private function stringifyData(?array $data): array
    {
        if ($data === null) {
            return [];
        }

        $out = [];
        foreach ($data as $key => $value) {
            if (is_scalar($value) || $value === null) {
                $out[(string)$key] = (string)$value;
            } else {
                $out[(string)$key] = json_encode($value);
            }
        }

        return $out;
    }
}
