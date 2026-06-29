<?php
declare(strict_types=1);

namespace App\Lib\Payment;

interface PaymentGatewayInterface
{
    public function getToken(array $options);

    public function verify(array $options);

    public function getRedirectUrl(string $token): string;
}
