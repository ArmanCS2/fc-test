<?php
declare(strict_types=1);

namespace App\Service;

class RecaptchaService
{
    private const SECRET_KEY = '6Le7ohQTAAAAAFgyE6vGpNPUULlQIvPiLmQv2o05';

    public function validateToken(?string $token): bool
    {
        if ($token === null || $token === '') {
            return false;
        }

        $url = 'https://www.google.com/recaptcha/api/siteverify';
        $data = [
            'secret'   => self::SECRET_KEY,
            'response' => $token,
        ];

        $options = [
            'http' => [
                'header'  => "Content-type: application/x-www-form-urlencoded\r\n",
                'method'  => 'POST',
                'content' => http_build_query($data),
                'timeout' => 10,
            ],
        ];

        $context = stream_context_create($options);
        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            return false;
        }

        $res = json_decode($result, true);

        return !empty($res['success']);
    }
}
