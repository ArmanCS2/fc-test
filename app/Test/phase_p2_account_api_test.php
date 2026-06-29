<?php
/**
 * Phase P2 — Unity account/settings endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p2_account_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_p2_cookies.txt';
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

function httpRequest(string $url, array $fields = [], bool $useCookie = false, string $method = 'POST'): array
{
    global $cookieFile;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = $fields;
    }
    if ($useCookie) {
        $opts[CURLOPT_COOKIEJAR] = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string)$body];
}

@unlink($cookieFile);

$ping = httpRequest($baseUrl . '/users/gettime');
if ($ping['code'] !== 200) {
    echo "[FAIL] fc5 server not reachable at {$baseUrl}\n";
    exit(1);
}

$help = httpRequest($baseUrl . '/users/help', [], false);
assertTrue($help['code'] === 200, 'help HTTP 200');
$helpJson = json_decode($help['body'], true);
assertTrue(($helpJson['status'] ?? '') === 'success', 'help success');
assertTrue(isset($helpJson['data']['start']['title']), 'help data.start.title');

$helpVer = httpRequest($baseUrl . '/users/helpVersion', [], false);
assertTrue($helpVer['code'] === 200, 'helpVersion HTTP 200');

$badActivate = httpRequest($baseUrl . '/users/emailActivator/invalid-code-xyz', [], false);
assertTrue($badActivate['code'] === 200, 'emailActivator HTTP 200');
$badActivateJson = json_decode($badActivate['body'], true);
assertTrue(($badActivateJson['status'] ?? '') === 'fail', 'emailActivator invalid code fail');

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'player login HTTP 200');
$loginJson = json_decode($login['body'], true);
assertTrue(($loginJson['status'] ?? '') === 'success', 'player login success');

$unlink = httpRequest($baseUrl . '/users/unlinkGoogle', [], true);
assertTrue($unlink['code'] === 200, 'unlinkGoogle HTTP 200');
$unlinkJson = json_decode($unlink['body'], true);
assertTrue(($unlinkJson['status'] ?? '') === 'success', 'unlinkGoogle success');

$wrongPass = httpRequest($baseUrl . '/users/settingChangeUserPassword', [
    'currentPassword' => 'wrong-password',
    'newPassword'     => 'Another1234!',
], true);
$wrongPassJson = json_decode($wrongPass['body'], true);
assertTrue(($wrongPassJson['status'] ?? '') === 'fail', 'settingChangeUserPassword wrong current fails');

$tempPass = 'TempP2Pass99!';
$changePass = httpRequest($baseUrl . '/users/settingChangeUserPassword', [
    'currentPassword' => 'Test1234!',
    'newPassword'     => $tempPass,
], true);
$changePassJson = json_decode($changePass['body'], true);
assertTrue(($changePassJson['status'] ?? '') === 'success', 'settingChangeUserPassword success');

$revertPass = httpRequest($baseUrl . '/users/settingChangeUserPassword', [
    'currentPassword' => $tempPass,
    'newPassword'     => 'Test1234!',
], true);
$revertPassJson = json_decode($revertPass['body'], true);
assertTrue(($revertPassJson['status'] ?? '') === 'success', 'settingChangeUserPassword revert');

$invalidTeam = httpRequest($baseUrl . '/users/settingChangeTeamname', [
    'teamName' => 'ab',
], true);
$invalidTeamJson = json_decode($invalidTeam['body'], true);
assertTrue(($invalidTeamJson['status'] ?? '') === 'fail', 'settingChangeTeamname invalid name fails');

$search = httpRequest($baseUrl . '/users/searchUser', [
    'userIdentifier' => 'test',
    'start'          => '0',
    'length'         => '5',
], true);
assertTrue($search['code'] === 200, 'searchUser HTTP 200');

@unlink($cookieFile);
$adminLogin = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'superadmin@test.local',
    'data[User][password]' => 'Test1234!',
], true);
$adminJson = json_decode($adminLogin['body'], true);
if (($adminJson['status'] ?? '') === 'success') {
    $adminInfo = httpRequest($baseUrl . '/users/getUserInfo', [
        'userIdentifier' => 'player@test.local',
    ], true);
    assertTrue($adminInfo['code'] === 200, 'getUserInfo HTTP 200');
    $adminInfoJson = json_decode($adminInfo['body'], true);
    assertTrue(($adminInfoJson['status'] ?? '') === 'success', 'getUserInfo success');
    assertTrue(isset($adminInfoJson['data']['User']['username']), 'getUserInfo data.User.username');

    $searchIndex = httpRequest(
        $baseUrl . '/users/searchUserIndex?userIdentifier=test',
        [],
        true,
        'GET'
    );
    assertTrue($searchIndex['code'] === 200, 'searchUserIndex HTTP 200');
} else {
    echo "[SKIP] superadmin@test.local not available — getUserInfo/searchUserIndex skipped\n";
}

echo $failures === 0 ? "\nPhase P2 tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
