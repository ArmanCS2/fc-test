<?php
/**
 * Phase P5 — Admin gameplay endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p5_admin_game_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_p5_cookies.txt';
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
        CURLOPT_TIMEOUT        => 60,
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
    'data[User][username]' => 'admin@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'admin login HTTP 200');
$loginJson = json_decode($login['body'], true);
if (($loginJson['status'] ?? '') !== 'success') {
    echo "[SKIP] admin@test.local login failed — run setup_test_admin_user.php\n";
    echo describeHttpLoginFailure($login['code'], $login['body']) . "\n";
    exit($failures === 0 ? 0 : 1);
}

$structure = httpRequest($baseUrl . '/leagues/showLeagueStructure', [], true);
assertTrue($structure['code'] === 200, 'showLeagueStructure HTTP 200');
$structureJson = json_decode($structure['body'], true);
assertTrue(($structureJson['status'] ?? '') === 'success', 'showLeagueStructure success');
assertTrue(is_array($structureJson['data'] ?? null), 'showLeagueStructure data array');

$setTime = httpRequest($baseUrl . '/matches/setMatchTime', [
    'season' => (string)($structureJson['data'][0]['League']['season'] ?? 1),
    'hour'   => '0',
], true);
assertTrue($setTime['code'] === 200, 'setMatchTime HTTP 200');
$setTimeJson = json_decode($setTime['body'], true);
assertTrue(($setTimeJson['status'] ?? '') === 'success', 'setMatchTime success');

$apply = httpRequest($baseUrl . '/matches/matchApplyManual', [], true);
assertTrue($apply['code'] === 200, 'matchApplyManual HTTP 200');
assertTrue(
    stripos($apply['body'], 'Applying match') !== false
        || stripos($apply['body'], 'There is no match for applying') !== false,
    'matchApplyManual plain-text response'
);

$delete = httpRequest($baseUrl . '/leagues/deleteLeague', ['season' => '99999'], true);
assertTrue($delete['code'] === 200, 'deleteLeague HTTP 200');
$deleteJson = json_decode($delete['body'], true);
assertTrue(($deleteJson['status'] ?? '') === 'fail', 'deleteLeague invalid season returns fail');

$create = httpRequest($baseUrl . '/leagues/createLeague', [], true);
assertTrue($create['code'] === 200, 'createLeague HTTP 200');
$createJson = json_decode($create['body'], true);
assertTrue(
    in_array($createJson['status'] ?? '', ['success', 'fail'], true),
    'createLeague returns success or fail (unfinished matches)'
);

$update = httpRequest($baseUrl . '/matches/matchInfoUpdate', [
    'matchId'   => '1',
    'leagueId'  => '',
    'homeId'    => '1',
    'awayId'    => '2',
    'matchtime' => (string)time(),
    'season'    => '1',
    'matchtype' => 'league',
    'state'     => '0',
], true);
assertTrue($update['code'] === 200, 'matchInfoUpdate HTTP 200');
$updateJson = json_decode($update['body'], true);
assertTrue(isset($updateJson['status']), 'matchInfoUpdate JSON status');

echo "\n";
if ($failures === 0) {
    echo "All phase P5 admin gameplay tests passed.\n";
    exit(0);
}

echo "{$failures} test(s) failed.\n";
exit(1);
