<?php
declare(strict_types=1);

namespace App\Lib\Payment;

use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\Log\Log;
use Cake\Routing\Router;

class Zarinpal implements PaymentGatewayInterface
{
    public function getToken(array $options)
    {
        $amount = (int)($options['amount'] ?? 0);
        $desc = !empty($options['desc']) ? (string)$options['desc'] : '-';
        $result = $this->requestPayment($amount, $desc);

        return $result['success'] ? $result['authority'] : false;
    }

    public function verify(array $options)
    {
        $amount = (int)($options['amount'] ?? 0);
        $authority = (string)($options['authority'] ?? '');
        if ($amount <= 0 || $authority === '') {
            return false;
        }

        $result = $this->verifyPayment($amount, $authority);
        $code = (int)($result['code'] ?? 0);

        if ($code === 100 || $code === 101) {
            return $result['ref_id'];
        }
        if ($code === 0) {
            return -1;
        }
        if (in_array($code, [-50, -51, -54, -55], true)) {
            return false;
        }

        return -1;
    }

    public function getRedirectUrl(string $authority): string
    {
        $base = $this->isSandbox()
            ? 'https://sandbox.zarinpal.com/pg/StartPay/'
            : 'https://www.zarinpal.com/pg/StartPay/';

        return $base . $authority;
    }

    public function isSandbox(): bool
    {
        return (bool)Configure::read('Zarinpal.sandbox');
    }

    public function requestPayment(int $amount, string $desc, ?string $callbackUrl = null): array
    {
        $raw = $this->sendPost($this->apiUrl('request.json'), [
            'merchant_id' => $this->merchantId(),
            'amount'      => $amount,
            'description' => $desc,
            'callback_url' => $this->callbackUrl($callbackUrl),
        ]);

        if ($raw === false) {
            return ['success' => false, 'message' => 'http error'];
        }

        $response = json_decode($raw, true);
        if (!is_array($response)) {
            return ['success' => false, 'message' => 'invalid json'];
        }

        $code = (int)($response['data']['code'] ?? 0);
        $authority = (string)($response['data']['authority'] ?? '');

        if ($code === 100 && $authority !== '') {
            return ['success' => true, 'authority' => $authority, 'code' => $code];
        }

        $message = (string)($response['errors']['message'] ?? json_encode($response));
        Log::error("Zarinpal request failed code=$code message=$message");

        return ['success' => false, 'message' => $message, 'code' => $code];
    }

    public function verifyPayment(int $amount, string $authority): array
    {
        $raw = $this->sendPost($this->apiUrl('verify.json'), [
            'merchant_id' => $this->merchantId(),
            'amount'      => $amount,
            'authority'   => $authority,
        ]);

        if ($raw === false) {
            return ['code' => 0, 'ref_id' => 0];
        }

        $response = json_decode($raw, true);
        if (!is_array($response)) {
            return ['code' => 0, 'ref_id' => 0];
        }

        return [
            'code'   => (int)($response['data']['code'] ?? 0),
            'ref_id' => $response['data']['ref_id'] ?? 0,
        ];
    }

    private function merchantId(): string
    {
        $merchantId = Configure::read('Zarinpal.merchantId');
        return $merchantId ? (string)$merchantId : 'f195b12f-f414-4a93-b02b-dc2f6107ff70';
    }

    private function callbackUrl(?string $callbackUrl = null): string
    {
        if ($callbackUrl) {
            return $callbackUrl;
        }
        $configured = Configure::read('Zarinpal.callbackUrl');
        if ($configured) {
            return (string)$configured;
        }

        return Router::url(['controller' => 'Banks', 'action' => 'zarinpalPayment', '_full' => true]);
    }

    private function apiUrl(string $path): string
    {
        $host = $this->isSandbox() ? 'sandbox.zarinpal.com' : 'api.zarinpal.com';

        return 'https://' . $host . '/pg/v4/payment/' . $path;
    }

    private function sendPost(string $url, array $data)
    {
        $client = new Client([
            'ssl_verify_peer' => !$this->isSandbox(),
            'ssl_verify_host' => !$this->isSandbox(),
        ]);

        try {
            $response = $client->post($url, json_encode($data), ['type' => 'json']);
        } catch (\Throwable $e) {
            Log::error('Zarinpal sendPost: ' . $e->getMessage());
            return false;
        }

        if (!$response->isOk()) {
            Log::error("Zarinpal HTTP error {$response->getStatusCode()} for URL: {$url}");
            return false;
        }

        $body = (string)$response->getBody();
        return $body !== '' ? $body : false;
    }
}
