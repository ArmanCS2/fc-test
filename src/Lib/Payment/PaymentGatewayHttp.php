<?php
declare(strict_types=1);

namespace App\Lib\Payment;

use Cake\Http\Client;
use Cake\Log\Log;

class PaymentGatewayHttp
{
    /**
     * @return array<string, mixed>|false
     */
    public static function post(string $url, array $data, bool $asJson = false)
    {
        $client = new Client(['timeout' => 30]);

        try {
            if ($asJson) {
                $response = $client->post($url, json_encode($data), ['type' => 'json']);
            } else {
                $response = $client->post($url, $data);
            }
        } catch (\Throwable $e) {
            Log::error('PaymentGatewayHttp: ' . $e->getMessage());

            return false;
        }

        if (!$response->isOk()) {
            return false;
        }

        $body = (string)$response->getBody();
        if ($body === '') {
            return false;
        }

        $json = json_decode($body, true);

        return is_array($json) ? $json : false;
    }
}
