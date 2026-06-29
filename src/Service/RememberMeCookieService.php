<?php
declare(strict_types=1);

namespace App\Service;

use App\Model\Table\UsersTable;
use Cake\Controller\Controller;
use Cake\Http\Cookie\Cookie;
use Cake\Http\Response;
use Cake\Http\ServerRequest;
use Cake\ORM\EntityInterface;

/**
 * FCRemember cookie — same format as Cake2 CookieComponent (cipher + Q2FrZQ==. prefix).
 */
class RememberMeCookieService
{
    private const COOKIE_NAME = 'FCRemember';
    private const COOKIE_KEY = 'remember_me_cookie';
    private const ENCRYPTION_KEY = 'qaSI232qs*&sXOw!adre@34SAv!@*(XSL#$%)asGb$@11~_+!@#HKis~#^';
    private const CIPHER_SEED = '7685930965745354243296749683645';

    /**
     * @param array{username: string, password: string, language?: string} $payload password must be hashed
     */
    public static function attachWriteCookie(Controller $controller, array $payload): void
    {
        $encrypted = self::encryptValue(json_encode($payload, JSON_UNESCAPED_UNICODE));
        $cookie = Cookie::create(
            self::COOKIE_NAME . '[' . self::COOKIE_KEY . ']',
            'Q2FrZQ==.' . base64_encode($encrypted),
            [
                'expires' => new \DateTimeImmutable('+2 weeks'),
                'path'    => '/',
                'httpOnly'=> true,
            ]
        );
        $controller->setResponse($controller->getResponse()->withCookie($cookie));
    }

    public static function attachDeleteCookie(Controller $controller): void
    {
        $controller->setResponse(self::attachDeleteCookieOnResponse($controller->getResponse()));
    }

    public static function attachDeleteCookieOnResponse(Response $response): Response
    {
        $cookie = Cookie::create(
            self::COOKIE_NAME . '[' . self::COOKIE_KEY . ']',
            '',
            [
                'expires' => new \DateTimeImmutable('-1 day'),
                'path'    => '/',
                'httpOnly'=> true,
            ]
        );

        return $response->withCookie($cookie);
    }

    public function identityFromRequest(ServerRequest $request, UsersTable $users): ?EntityInterface
    {
        $payload = $this->readPayload($request);
        if ($payload === null) {
            return null;
        }

        $username = (string)($payload['username'] ?? '');
        $password = (string)($payload['password'] ?? '');
        if ($username === '' || $password === '') {
            return null;
        }

        return $users->find()
            ->where(['username' => $username, 'password' => $password])
            ->contain(['Groups', 'Teams'])
            ->first();
    }

    /** @return array<string, mixed>|null */
    private function readPayload(ServerRequest $request): ?array
    {
        $nested = $request->getCookie(self::COOKIE_NAME);
        $raw = null;
        if (is_array($nested) && isset($nested[self::COOKIE_KEY])) {
            $raw = (string)$nested[self::COOKIE_KEY];
        } else {
            $raw = $request->getCookie(self::COOKIE_NAME . '[' . self::COOKIE_KEY . ']');
            if ($raw !== null) {
                $raw = (string)$raw;
            }
        }

        if ($raw === null || $raw === '') {
            return null;
        }

        $plain = self::decodeValue($raw);
        if ($plain === null) {
            return null;
        }

        $decoded = json_decode($plain, true);

        return is_array($decoded) ? $decoded : null;
    }

    private static function decodeValue(string $value): ?string
    {
        $prefix = 'Q2FrZQ==.';
        if (!str_starts_with($value, $prefix)) {
            return $value !== '' ? $value : null;
        }

        $binary = base64_decode(substr($value, strlen($prefix)), true);
        if ($binary === false) {
            return null;
        }

        return self::cipher($binary, self::ENCRYPTION_KEY);
    }

    private static function encryptValue(string $plain): string
    {
        return self::cipher($plain, self::ENCRYPTION_KEY);
    }

    /** CakePHP 2 Security::cipher — symmetric, uses cipherSeed for rand(). */
    private static function cipher(string $text, string $key): string
    {
        if ($key === '') {
            return '';
        }

        mt_srand((int)(float)self::CIPHER_SEED);
        $out = '';
        $keyLength = strlen($key);
        $textLength = strlen($text);
        for ($i = 0; $i < $textLength; $i++) {
            $j = ord($key[$i % $keyLength]);
            while ($j--) {
                mt_rand(0, 255);
            }
            $mask = mt_rand(0, 255);
            $out .= chr(ord($text[$i]) ^ $mask);
        }
        mt_srand();

        return $out;
    }
}
