<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Cache\Cache;

class CsrfTokenService
{
    public function createToken(): string
    {
        $token = md5(uniqid((string)mt_rand(), true));
        Cache::write($token, time() + 3600, 'csrfTocken');

        return $token;
    }

    public function isTokenValid(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        $validUntil = Cache::read($token, 'csrfTocken');

        return $validUntil !== null && (int)$validUntil > time();
    }
}
