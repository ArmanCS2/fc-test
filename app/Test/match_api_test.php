<?php
/**
 * Phase E — match endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\match_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_match_api_cookies.txt';
$failures = 0;

function assertTrue($condition, $message)
{
    global $failures;
    if ($condition) {
        echo "[OK] {$message}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$message}\n";
}

function httpRequest($url, $fields = [], $useCookie = false)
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
    return ['code' => $code, 'body' => $body];
}

@unlink($cookieFile);

$ping = httpRequest($baseUrl . '/users/gettime');
if ($ping['code'] !== 200) {
    echo "[FAIL] fc5 server not reachable\n";
    exit(1);
}

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');

$manager = httpRequest($baseUrl . '/leaguetables/managermobile', [], true);
$mJson = json_decode($manager['body'], true);
$matchId = null;
if (!empty($mJson['data']['teamTodayMatch'][0]['Match']['id'])) {
    $matchId = (int)$mJson['data']['teamTodayMatch'][0]['Match']['id'];
}
if (!$matchId) {
    $matchesTable = null;
    echo "[SKIP] no matchId from managerMobile — skipping matchInfo/report\n";
} else {
    $info = httpRequest($baseUrl . '/matches/matchinfo', ['matchId' => (string)$matchId], true);
    $iJson = json_decode($info['body'], true);
    assertTrue($info['code'] === 200 && ($iJson['status'] ?? '') === 'success', 'matchInfo success');
    assertTrue(isset($iJson['data']['Match']), 'matchInfo data.Match');

    $report = httpRequest($baseUrl . '/matches/report/' . $matchId, [], true);
    $rJson = json_decode($report['body'], true);
    assertTrue($report['code'] === 200 && ($rJson['status'] ?? '') === 'success', 'report success');
    assertTrue(
        isset($rJson['data']['substitute']) || isset($rJson['data']['matchstop']),
        'report has substitute or matchstop'
    );
}

$knockout = httpRequest($baseUrl . '/Knockouts/getKnockoutTable', [
    'leagueId' => (string)($mJson['data']['leagueInfo']['id'] ?? '1'),
], true);
$kJson = json_decode($knockout['body'], true);
assertTrue($knockout['code'] === 200 && ($kJson['status'] ?? '') === 'success', 'getKnockoutTable responds');

$friendly = httpRequest($baseUrl . '/friendlymatches/getpendingsmatches', [], true);
$fJson = json_decode($friendly['body'], true);
assertTrue($friendly['code'] === 200 && ($fJson['status'] ?? '') === 'success', 'getPendingsMatches success');

$finish = httpRequest($baseUrl . '/matches/reportFinish', ['matchId' => (string)($matchId ?? '0')], true);
$fFinish = json_decode($finish['body'], true);
assertTrue($finish['code'] === 200 && ($fFinish['status'] ?? '') === 'success', 'reportFinish success');

assertTrue(stripos($manager['body'], 'matchteamstrategies') === false, 'no legacy matchteamstrategies error');
assertTrue(stripos($manager['body'], 'friendlymatches') === false, 'no legacy friendlymatches error');

echo $failures === 0 ? "\nPhase E match API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
