<?php
declare(strict_types=1);

namespace App\Lib\Payment;

use Cake\Core\Configure;

class PaymentService
{
    public static function gateways(): array
    {
        return ['zarinpal', 'sep', 'zibal'];
    }

    public static function isWebGateway(?string $name): bool
    {
        return in_array($name, self::gateways(), true);
    }

    public static function defaultGateway(): string
    {
        $name = Configure::read('Payment.defaultGateway');

        return self::isWebGateway($name) ? (string)$name : 'zarinpal';
    }

    public static function pick(?string $name = null): string
    {
        return self::isWebGateway($name) ? (string)$name : self::defaultGateway();
    }

    public static function create(?string $name = null): PaymentGatewayInterface
    {
        $name = self::pick($name);
        if ($name === 'sep') {
            return new Sep();
        }
        if ($name === 'zibal') {
            return new Zibal();
        }

        return new Zarinpal();
    }

    public static function getToken(array $options, ?string $name = null)
    {
        return self::create($name)->getToken($options);
    }

    public static function verify(array $options, ?string $name = null)
    {
        return self::create($name)->verify($options);
    }

    public static function redirectUrl(string $token, ?string $name = null): string
    {
        return self::create($name)->getRedirectUrl($token);
    }
}
