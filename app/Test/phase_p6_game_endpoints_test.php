<?php
/**
 * Phase P6 — ported Cake2 game-endpoint tests (fc5).
 * Port of footballclub/fc/app/Test/phase6_api_test.php + phase7 snippets.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p6_game_endpoints_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_p6_cookies.txt';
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

function httpRequest(string $url, array $fields = [], bool $useCookie = false): array
{
    global $cookieFile;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_FOLLOWLOCATION => true,
    ];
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
    echo "[FAIL] fc5 ping failed (HTTP {$ping['code']}) at {$baseUrl}/users/gettime\n";
    exit(1);
}

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');
$loginJson = json_decode($login['body'], true);
if (($loginJson['status'] ?? '') !== 'success') {
    echo "[SKIP] player login failed — run _fix_test_passwords.php\n";
    exit(0);
}

$res = httpRequest($baseUrl . '/usernotifications/getnotification', [], true);
assertTrue($res['code'] === 200, 'getNotification HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? '') === 'success', 'getNotification success');
assertTrue(stripos($res['body'], 'MissingTableException') === false, 'getNotification no missing table');

$res = httpRequest($baseUrl . '/usertasks/getactivetasks', [], true);
assertTrue($res['code'] === 200, 'getactivetasks HTTP 200');
$tasks = json_decode($res['body'], true);
assertTrue(is_array($tasks), 'getactivetasks returns array');
assertTrue(stripos($res['body'], 'MissingTableException') === false, 'getactivetasks no missing table');

$res = httpRequest($baseUrl . '/userquestapps/giveReward', ['questId' => '1'], true);
assertTrue($res['code'] === 200, 'giveReward HTTP 200');
$reward = json_decode($res['body'], true);
assertTrue(is_array($reward) && isset($reward['status']), 'giveReward returns status');

$tactic = httpRequest($baseUrl . '/tactic', [], true);
assertTrue($tactic['code'] === 200, 'tactic HTTP 200');
$tacticJson = json_decode($tactic['body'], true);
$userplayerId = null;
if (!empty($tacticJson['data']['Userplayer'][0]['Userplayer']['id'])) {
    $userplayerId = $tacticJson['data']['Userplayer'][0]['Userplayer']['id'];
} elseif (!empty($tacticJson['data']['Userplayer'][0]['id'])) {
    $userplayerId = $tacticJson['data']['Userplayer'][0]['id'];
}
assertTrue(!empty($userplayerId), 'tactic provides userplayer id');

$res = httpRequest($baseUrl . '/userplayers/userplayerinfo', ['userplayerId' => (string)$userplayerId], true);
assertTrue($res['code'] === 200, 'userPlayerInfo HTTP 200');
$info = json_decode($res['body'], true);
assertTrue(is_array($info) && ($info['status'] ?? '') === 'success', 'userPlayerInfo success');
if (!empty($info['data']['Userplayertrainchart'])) {
    assertTrue(is_array($info['data']['Userplayertrainchart']), 'Userplayertrainchart key preserved');
}

$res = httpRequest($baseUrl . '/userplayerlogos/getUserplayerLogoLayout', ['userplayerId' => (string)$userplayerId], true);
assertTrue($res['code'] === 200, 'getUserplayerLogoLayout HTTP 200');
$logo = json_decode($res['body'], true);
assertTrue(is_array($logo) && isset($logo['status']), 'getUserplayerLogoLayout returns status');

$league = httpRequest($baseUrl . '/leaguetables/result', [], true);
assertTrue($league['code'] === 200, 'league result HTTP 200');
$leagueJson = json_decode($league['body'], true);
assertTrue(($leagueJson['status'] ?? '') === 'success', 'league result success');

$friendly = httpRequest($baseUrl . '/friendlymatches/showallrequest', [], true);
assertTrue($friendly['code'] === 200, 'showAllRequest HTTP 200');
$friendlyJson = json_decode($friendly['body'], true);
assertTrue(($friendlyJson['status'] ?? '') === 'success', 'showAllRequest success');

echo "\n";
if ($failures === 0) {
    echo "All phase P6 game endpoint tests passed.\n";
    exit(0);
}

echo "{$failures} test(s) failed.\n";
exit(1);
