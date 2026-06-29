<?php
declare(strict_types=1);

namespace App\Lib\Payment;

use Cake\Core\Configure;
use Cake\Routing\Router;

class Zibal implements PaymentGatewayInterface
{
    public function getToken(array $options)
    {
        $amount = (int)($options['amount'] ?? 0);
        if ($amount <= 0) {
            return false;
        }

        $res = PaymentGatewayHttp::post('https://gateway.zibal.ir/v1/request', [
            'merchant'    => Configure::read('Zibal.merchantId'),
            'amount'      => $amount,
            'callbackUrl' => $this->callbackUrl(),
        ], true);

        if (empty($res['result']) || (int)$res['result'] !== 100) {
            return false;
        }

        return $res['trackId'];
    }

    public function verify(array $options)
    {
        $trackId = $options['trackId'] ?? '';
        if ($trackId === '' || $trackId === null) {
            return false;
        }

        $res = PaymentGatewayHttp::post('https://gateway.zibal.ir/verify', [
            'merchant' => Configure::read('Zibal.merchantId'),
            'trackId'  => $trackId,
        ], true);

        if ($res === false || !isset($res['result'])) {
            return -1;
        }

        $code = (int)$res['result'];
        if ($code === 100 || $code === 201) {
            return $trackId;
        }
        if ($code === 203) {
            return false;
        }

        return -1;
    }

    public function getRedirectUrl(string $token): string
    {
        return 'https://gateway.zibal.ir/start/' . urlencode($token);
    }

    private function callbackUrl(): string
    {
        $url = Configure::read('Zibal.callbackUrl');
        if (!empty($url)) {
            return (string)$url;
        }

        return Router::url(['controller' => 'Banks', 'action' => 'zibalVerify', '_full' => true]);
    }
}
