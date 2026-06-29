<?php
declare(strict_types=1);

namespace App\Lib;

/**
 * Parse urlencoded POST fields without treating "+" as space (PHP $_POST quirk).
 */
class FormUrlencodedParser
{
    public static function field(?string $rawBody, string $name, mixed $parsedValue = null): mixed
    {
        if ($rawBody === null || $rawBody === '' || $name === '') {
            return $parsedValue;
        }

        $pattern = '/(?:^|&)' . preg_quote($name, '/') . '=([^&]*)/';
        if (!preg_match($pattern, $rawBody, $matches)) {
            return $parsedValue;
        }

        return rawurldecode($matches[1]);
    }
}
