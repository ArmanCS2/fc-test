<?php
declare(strict_types=1);

/**
 * Shared helpers for fc5 HTTP API smoke tests.
 */
function describeHttpLoginFailure(int $httpCode, string $body, ?array $dbUser = null): string
{
    $parts = ["HTTP {$httpCode}"];

    if (stripos($body, 'Fatal error') !== false) {
        if (preg_match('/Fatal error:<\/b>\s*([^<]+)/i', $body, $match)) {
            $parts[] = 'PHP fatal: ' . trim($match[1]);
        } else {
            $parts[] = 'PHP fatal error in response (see fc5/logs/error.log)';
        }
        return implode(' | ', $parts);
    }

    $json = json_decode($body, true);
    if (is_array($json)) {
        $status = (string)($json['status'] ?? '(missing)');
        $message = (string)($json['message'] ?? '');
        $parts[] = "status={$status}";
        if ($message !== '') {
            $parts[] = "message={$message}";
        }
        if ($status === 'fail' && stripos($message, 'incorrect') !== false) {
            $parts[] = 'hint: password mismatch — Postman "00A - Setup Test Accounts" + postman/setup-test-roles.sql';
        }
        if ($status !== 'success' && ($json['userInfo']['User'] ?? null) === null) {
            $parts[] = 'hint: session not created (no Set-Cookie / identity)';
        }
    } else {
        $snippet = preg_replace('/\s+/', ' ', substr($body, 0, 180)) ?: '(empty body)';
        $parts[] = 'non-JSON: ' . $snippet;
    }

    if ($dbUser !== null) {
        $parts[] = sprintf(
            'DB: id=%s group_id=%s state=%s',
            $dbUser['id'] ?? '?',
            $dbUser['group_id'] ?? '?',
            $dbUser['state'] ?? '?'
        );
        if (isset($dbUser['state']) && (int)$dbUser['state'] === 0) {
            $parts[] = 'hint: state=0 inactive — activate user or re-register';
        }
    }

    return implode(' | ', $parts);
}

function echoHttpLoginSkip(string $username, int $httpCode, string $body, ?array $dbUser = null, string $suffix = ''): void
{
    $detail = describeHttpLoginFailure($httpCode, $body, $dbUser);
    $line = "[SKIP] HTTP login failed for {$username}: {$detail}";
    if ($suffix !== '') {
        $line .= " — {$suffix}";
    }
    echo $line . "\n";
}

/**
 * @return array{code: int, body: string, json: mixed}
 */
function httpApiPost(string $baseUrl, string $path, array $fields = [], ?string $cookieFile = null): array
{
    $ch = curl_init(rtrim($baseUrl, '/') . $path);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($cookieFile !== null) {
        $opts[CURLOPT_COOKIEJAR] = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    curl_setopt_array($ch, $opts);
    $body = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'body' => $body, 'json' => json_decode($body, true)];
}

/**
 * @return array{code: int, body: string, json: mixed}
 */
function httpApiGet(string $baseUrl, string $path, ?string $cookieFile = null): array
{
    $ch = curl_init(rtrim($baseUrl, '/') . $path);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($cookieFile !== null) {
        $opts[CURLOPT_COOKIEJAR] = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    curl_setopt_array($ch, $opts);
    $body = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'body' => $body, 'json' => json_decode($body, true)];
}

function testBaseUrls(): array
{
    return [
        'cake2' => rtrim((string)(getenv('CAKE2_BASE_URL') ?: 'http://localhost/profc/footballclub/fc'), '/'),
        'fc5'   => rtrim((string)(getenv('FC5_BASE_URL') ?: 'http://localhost/profc/fc5'), '/'),
    ];
}
