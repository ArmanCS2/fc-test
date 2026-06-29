<?php
/**
 * Module 00 — ACL authorization smoke (fc5).
 *
 * Usage:
 *   set FC5_BASE_URL=http://localhost:8765
 *   C:\xampp2\php\php.exe fc5\app\Test\acl_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$fc5Base = rtrim((string)(getenv('FC5_BASE_URL') ?: 'http://localhost/profc/fc5'), '/');
$player = (string)(getenv('TEST_USER_EMAIL') ?: 'player@test.local');
$pass = (string)(getenv('TEST_USER_PASSWORD') ?: 'Test1234!');
$failures = 0;

function assertTrue(bool $condition, string $message): void
{
    global $failures;
    if ($condition) {
        echo "[OK] {$message}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$message}\n";
}

function loginFields(string $username, string $password): array
{
    return [
        'data[User][username]' => $username,
        'data[User][password]' => $password,
        'data[User][language]'  => 'fa',
    ];
}

echo "ACL authorization smoke\n";
echo "  fc5: {$fc5Base}\n\n";

$playerCookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_acl_player.txt';
@unlink($playerCookie);
$login = httpApiPost($fc5Base, '/users/login', loginFields($player, $pass), $playerCookie);
assertTrue(
    $login['code'] === 200 && is_array($login['json']) && ($login['json']['status'] ?? '') === 'success',
    'player login'
);

$denied = httpApiPost($fc5Base, '/banks/showPaymentList', [], $playerCookie);
if (is_array($denied['json'])) {
    assertTrue(($denied['json']['status'] ?? '') === 'fail', 'player showPaymentList → fail (ACL)');
    assertTrue(
        stripos((string)($denied['json']['message'] ?? ''), 'denied') !== false,
        'player showPaymentList Access denied message'
    );
} else {
    echo "[SKIP] banks/showPaymentList not JSON — is fc5 running?\n";
}

$superEmail = (string)(getenv('TEST_SUPERADMIN_EMAIL') ?: 'superadmin@test.local');
$superCookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_acl_super.txt';
@unlink($superCookie);
$superLogin = httpApiPost($fc5Base, '/users/login', loginFields($superEmail, $pass), $superCookie);
if ($superLogin['code'] === 200 && is_array($superLogin['json']) && ($superLogin['json']['status'] ?? '') === 'success') {
    $superPay = httpApiPost($fc5Base, '/banks/showPaymentList', [], $superCookie);
    if (is_array($superPay['json'])) {
        assertTrue(($superPay['json']['status'] ?? '') === 'success', 'superadmin showPaymentList → success');
    }
} else {
    echo "[SKIP] superadmin@test.local login — run postman/setup-test-roles.sql\n";
}

echo $failures === 0
    ? "\nACL API tests passed.\n"
    : "\n{$failures} ACL test(s) failed.\n";

exit($failures === 0 ? 0 : 1);
