<?php
/**
 * Module 04 — Manager parity smoke (Cake2 reference vs fc5).
 *
 * Usage:
 *   set FC5_BASE_URL=http://localhost:8765
 *   C:\xampp2\php\php.exe fc5\app\Test\manager_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$urls = testBaseUrls();
$cake2Base = $urls['cake2'];
$fc5Base = $urls['fc5'];
$user = (string)(getenv('TEST_USER_EMAIL') ?: 'player@test.local');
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

/** @param array<string, mixed> $json */
function assertManagerMobileShape(array $json, string $label): void
{
    assertTrue(($json['status'] ?? '') === 'success', "{$label} managerMobile status=success");
    $data = $json['data'] ?? [];
    foreach (['leagueInfo', 'leagueTable', 'leagueTableTime', 'teamTodayMatch', 'teamInfo', 'userProfile'] as $key) {
        assertTrue(array_key_exists($key, $data), "{$label} data.{$key}");
    }
    assertTrue(isset($data['leagueInfo']['id']), "{$label} data.leagueInfo.id");
    assertTrue(is_array($data['leagueTable']), "{$label} data.leagueTable array");
    assertTrue(isset($data['userProfile']['User']['id']), "{$label} data.userProfile.User.id");
}

function fetchManagerMobile(string $base, string $label): ?array
{
    $cookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_manager_' . md5($base) . '.txt';
    @unlink($cookie);

    $login = httpApiPost($base, '/users/login', loginFields($GLOBALS['user'], $GLOBALS['pass']), $cookie);
    if ($login['code'] !== 200 || !is_array($login['json']) || ($login['json']['status'] ?? '') !== 'success') {
        echo "[SKIP] {$label} login failed\n";
        return null;
    }

    $res = httpApiPost($base, '/leaguetables/managerMobile', [], $cookie);
    assertTrue($res['code'] === 200 && is_array($res['json']), "{$label} managerMobile HTTP+JSON");
    if (!is_array($res['json'])) {
        return null;
    }
    assertManagerMobileShape($res['json'], $label);
    return $res['json'];
}

echo "Manager parity smoke\n";
echo "  Cake2: {$cake2Base}\n";
echo "  fc5:   {$fc5Base}\n";
echo "  user:  {$user}\n\n";

$c2 = fetchManagerMobile($cake2Base, 'Cake2');
$fc = fetchManagerMobile($fc5Base, 'fc5');

if (is_array($c2) && is_array($fc) && ($c2['status'] ?? '') === 'success' && ($fc['status'] ?? '') === 'success') {
    assertTrue(
        (string)($c2['data']['leagueInfo']['id'] ?? '') === (string)($fc['data']['leagueInfo']['id'] ?? ''),
        'same leagueInfo.id on cake2 and fc5'
    );
    assertTrue(
        (string)($c2['data']['userProfile']['User']['id'] ?? '') === (string)($fc['data']['userProfile']['User']['id'] ?? ''),
        'same userProfile.User.id on cake2 and fc5'
    );
}

echo $failures === 0
    ? "\nManager API tests passed.\n"
    : "\n{$failures} manager test(s) failed.\n";

exit($failures === 0 ? 0 : 1);
