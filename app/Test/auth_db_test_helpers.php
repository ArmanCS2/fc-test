<?php
declare(strict_types=1);

/**
 * Optional DB helpers for auth parity tests (shared MySQL with Cake2/fc5).
 */
function authTestPdo(): ?PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = (string)(getenv('AUTH_TEST_DB_HOST') ?: '127.0.0.1');
    $db = (string)(getenv('AUTH_TEST_DB_NAME') ?: 'profc');
    $user = (string)(getenv('AUTH_TEST_DB_USER') ?: 'root');
    $pass = (string)(getenv('AUTH_TEST_DB_PASS') ?: '');

    try {
        $pdo = new PDO(
            "mysql:host={$host};dbname={$db};charset=utf8",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    } catch (Throwable $e) {
        return null;
    }

    return $pdo;
}

function authDbEmailValidationCode(string $email): ?string
{
    $pdo = authTestPdo();
    if (!$pdo) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT emailvalidationcode FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$email]);
    $code = $stmt->fetchColumn();

    return is_string($code) && $code !== '' ? $code : null;
}

function authDbUserState(string $email): ?int
{
    $pdo = authTestPdo();
    if (!$pdo) {
        return null;
    }
    $stmt = $pdo->prepare('SELECT state FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$email]);
    $state = $stmt->fetchColumn();

    return $state === false ? null : (int)$state;
}

function authDbSetResetPass(string $email, string $code): bool
{
    $pdo = authTestPdo();
    if (!$pdo) {
        return false;
    }
    $stmt = $pdo->prepare('UPDATE users SET resetpass = ? WHERE username = ? LIMIT 1');
    $stmt->execute([$code, $email]);

    return $stmt->rowCount() > 0;
}

function authDbClearResetPass(string $email): void
{
    $pdo = authTestPdo();
    if (!$pdo) {
        return;
    }
    $stmt = $pdo->prepare('UPDATE users SET resetpass = NULL WHERE username = ? LIMIT 1');
    $stmt->execute([$email]);
}
