<?php
declare(strict_types=1);

namespace App\Service;

/**
 * Cake2 JSON parity: DB-backed scalars are strings; Unity bool fields stay JSON booleans.
 */
class LegacyJsonService
{
    /** Keys Unity deserializes as bool/bool? (see postman/Requests/*.cs). */
    private const UNITY_BOOL_KEYS = [
        'canApprove',
        'isinformer',
        'skippable',
        'enabled',
        'ismobile',
    ];

    public static function encode(mixed $data): string
    {
        return (string)json_encode(self::stringify($data), JSON_UNESCAPED_UNICODE);
    }

    public static function stringify(mixed $data, mixed $key = null): mixed
    {
        if ($data === null) {
            return null;
        }
        if (is_bool($data)) {
            return $data;
        }
        if (is_string($key) && in_array($key, self::UNITY_BOOL_KEYS, true)) {
            return self::toBool($data);
        }
        if (is_int($data) || is_float($data)) {
            return (string)$data;
        }
        if (!is_array($data)) {
            return $data;
        }

        $isList = $data === [] || array_keys($data) === range(0, count($data) - 1);
        if ($isList) {
            return array_map(static fn(mixed $item): mixed => self::stringify($item), $data);
        }

        $out = [];
        foreach ($data as $field => $value) {
            $out[$field] = self::stringify($value, is_string($field) ? $field : null);
        }

        return $out;
    }

    private static function toBool(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }
        if (is_int($value) || is_float($value)) {
            return (int)$value !== 0;
        }

        return in_array((string)$value, ['1', 'true', 'TRUE'], true);
    }
}
