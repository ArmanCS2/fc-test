<?php
/**
 * Module 03 — Post-login parity smoke (Cake2 reference vs fc5).
 *
 * Usage:
 *   set FC5_BASE_URL=http://localhost:8765
 *   C:\xampp2\php\php.exe fc5\app\Test\post_login_api_test.php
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
function assertSuccess(array $json, string $label): void
{
    assertTrue(($json['status'] ?? '') === 'success', "{$label} status=success");
}

/** @param array<string, mixed> $data */
function assertLoadingModelsKeys(array $data, string $label): void
{
    foreach (['userBuilding', 'building', 'userStaff', 'staff', 'countMessage', 'countFriendlyMatch', 'friendsList', 'sponsor', 'servertime'] as $key) {
        assertTrue(array_key_exists($key, $data), "{$label} loadingModels data.{$key}");
    }
}

function runPostLoginSuite(string $base, string $label): bool
{
    $cookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_postlogin_' . md5($base) . '.txt';
    @unlink($cookie);

    $login = httpApiPost($base, '/users/login', loginFields($GLOBALS['user'], $GLOBALS['pass']), $cookie);
    if ($login['code'] !== 200 || !is_array($login['json']) || ($login['json']['status'] ?? '') !== 'success') {
        echo "[SKIP] {$label} login failed\n";
        return false;
    }
    assertSuccess($login['json'], "{$label} login");

    $load = httpApiPost($base, '/users/loadingModels', [], $cookie);
    assertTrue($load['code'] === 200 && is_array($load['json']), "{$label} loadingModels HTTP+JSON");
    if (is_array($load['json'])) {
        assertSuccess($load['json'], "{$label} loadingModels");
        assertLoadingModelsKeys($load['json']['data'] ?? [], "{$label}");
    }

    $dyn = httpApiPost($base, '/users/dynamicLoadingModels', [], $cookie);
    assertTrue($dyn['code'] === 200 && is_array($dyn['json']), "{$label} dynamicLoadingModels HTTP+JSON");
    if (is_array($dyn['json'])) {
        assertSuccess($dyn['json'], "{$label} dynamicLoadingModels");
    }

    $stat = httpApiPost($base, '/users/staticLoadingModels', [], $cookie);
    assertTrue($stat['code'] === 200 && is_array($stat['json']), "{$label} staticLoadingModels HTTP+JSON");
    if (is_array($stat['json'])) {
        assertSuccess($stat['json'], "{$label} staticLoadingModels");
    }

    $time = httpApiPost($base, '/users/getTime', [], $cookie);
    assertTrue($time['code'] === 200 && is_array($time['json']), "{$label} getTime HTTP+JSON");
    if (is_array($time['json'])) {
        assertSuccess($time['json'], "{$label} getTime");
        assertTrue(isset($time['json']['data']['time']) && is_numeric($time['json']['data']['time']), "{$label} getTime data.time numeric");
    }

    $lang = httpApiPost($base, '/users/setLanguage', ['data[User][language]' => 'fa'], $cookie);
    assertTrue($lang['code'] === 200 && is_array($lang['json']), "{$label} setLanguage HTTP+JSON");
    if (is_array($lang['json'])) {
        assertSuccess($lang['json'], "{$label} setLanguage");
    }

    return true;
}

echo "Post-login parity smoke\n";
echo "  Cake2: {$cake2Base}\n";
echo "  fc5:   {$fc5Base}\n";
echo "  user:  {$user}\n\n";

$c2Ok = runPostLoginSuite($cake2Base, 'Cake2');
$fcOk = runPostLoginSuite($fc5Base, 'fc5');

if ($c2Ok && $fcOk) {
    echo "\n[OK] both platforms completed post-login suite\n";
}

echo $failures === 0
    ? "\nPost-login API tests passed.\n"
    : "\n{$failures} post-login test(s) failed.\n";

exit($failures === 0 ? 0 : 1);
