<?php
declare(strict_types=1);

namespace App\Lib\Payment;

use Cake\Core\Configure;
use Cake\Routing\Router;

class Sep implements PaymentGatewayInterface
{
    public function getToken(array $options)
    {
        $amount = (int)($options['amount'] ?? 0);
        $resNum = (string)($options['resNum'] ?? '');
        if ($amount <= 0 || $resNum === '') {
            return false;
        }

        $res = PaymentGatewayHttp::post('https://sep.shaparak.ir/OnlinePG/OnlinePG', [
            'action'      => 'token',
            'TerminalId'  => (int)Configure::read('Sep.terminalId'),
            'Amount'      => $amount,
            'ResNum'      => $resNum,
            'RedirectUrl' => $this->callbackUrl(),
        ]);

        if (empty($res['status']) || (int)$res['status'] !== 1) {
            return false;
        }

        return $res['token'];
    }

    public function verify(array $options)
    {
        $refNum = (string)($options['refNum'] ?? '');
        if ($refNum === '') {
            return false;
        }

        $res = PaymentGatewayHttp::post(
            'https://sep.shaparak.ir/verifyTxnRandomSessionkey/ipg/VerifyTransaction',
            [
                'RefNum'           => $refNum,
                'TerminalNumber'   => (int)Configure::read('Sep.terminalId'),
            ]
        );

        if ($res === false) {
            return -1;
        }

        $code = (int)($res['ResultCode'] ?? -1);
        if ($code === 0) {
            return $res['TransactionDetail']['RRN'] ?? $refNum;
        }
        if (in_array($code, [-2, -6, 2, 5], true)) {
            return false;
        }

        return -1;
    }

    public function getRedirectUrl(string $token): string
    {
        return 'https://sep.shaparak.ir/OnlinePG/SendToken?token=' . urlencode($token);
    }

    private function callbackUrl(): string
    {
        $url = Configure::read('Sep.callbackUrl');
        if (!empty($url)) {
            return (string)$url;
        }

        return Router::url(['controller' => 'Banks', 'action' => 'sepVerify', '_full' => true]);
    }
}
