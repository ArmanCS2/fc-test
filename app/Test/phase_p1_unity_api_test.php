<?php
/**
 * Phase P1 — Unity game-logic endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p1_unity_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_p1_cookies.txt';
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
    echo "[FAIL] fc5 server not reachable at {$baseUrl}\n";
    exit(1);
}

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');
$loginJson = json_decode($login['body'], true);
assertTrue(($loginJson['status'] ?? '') === 'success', 'login success');

$load = httpRequest($baseUrl . '/users/loadingModels', [], true);
assertTrue($load['code'] === 200, 'loadingModels HTTP 200');
$loadJson = json_decode($load['body'], true);
assertTrue(($loadJson['status'] ?? '') === 'success', 'loadingModels success');
$data = $loadJson['data'] ?? [];
foreach (['userBuilding', 'building', 'userStaff', 'staff', 'countMessage', 'countFriendlyMatch', 'friendsList', 'sponsor', 'servertime'] as $key) {
    assertTrue(array_key_exists($key, $data), "loadingModels data.{$key}");
}

$map = httpRequest($baseUrl . '/map', [], true);
assertTrue($map['code'] === 200, 'map HTTP 200');
$mapJson = json_decode($map['body'], true);
assertTrue(isset($mapJson['data']['userBuilding'], $mapJson['data']['servertime']), 'map userBuilding+servertime');

$uuid = httpRequest($baseUrl . '/users/setUuid', ['uuid' => 'test-uuid-p1'], true);
assertTrue($uuid['code'] === 200, 'setUuid HTTP 200');

$cp = httpRequest($baseUrl . '/crosspromotiontrackers/crossPromotion', [
    'packageName' => 'com.NoaGames.ShadowRacer',
]);
assertTrue($cp['code'] === 200, 'crossPromotion HTTP 200');
$cpJson = json_decode($cp['body'], true);
assertTrue(($cpJson['status'] ?? '') === 'success', 'crossPromotion success');

$tactic = httpRequest($baseUrl . '/teams/tacticexplainstate', [], true);
assertTrue($tactic['code'] === 200, 'tacticexplainstate HTTP 200');
$tacticJson = json_decode($tactic['body'], true);
assertTrue(($tacticJson['status'] ?? '') === 'success', 'tacticexplainstate success');

$aliases = httpRequest($baseUrl . '/userplayerlogos/getUserplayerFace', ['userplayerId' => '1'], true);
assertTrue(in_array($aliases['code'], [200, 404], true), 'getUserplayerFace alias reachable');

echo $failures === 0 ? "\nPhase P1 tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
