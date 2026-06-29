<?php
/**
 * Phase E — league manager endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase5_league_manager_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_league_mgr_cookies.txt';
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

$mobile = httpRequest($baseUrl . '/leaguetables/managermobile', [], true);
$mobileJson = json_decode($mobile['body'], true);
assertTrue(($mobileJson['status'] ?? null) === 'success', 'managerMobile success');
$leagueId = (int)($mobileJson['data']['leagueInfo']['id'] ?? 0);
$matchId = 0;
if (!empty($mobileJson['data']['teamTodayMatch'][0]['Match']['id'])) {
    $matchId = (int)$mobileJson['data']['teamTodayMatch'][0]['Match']['id'];
}
$teamId = (int)($mobileJson['userInfo']['User']['team_id'] ?? 0);

$res = httpRequest($baseUrl . '/leaguetables/matchResults', [], true);
assertTrue($res['code'] === 200, 'matchResults HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'matchResults success');
assertTrue(isset($json['data']['leagueTableTime']), 'matchResults leagueTableTime');

$res = httpRequest($baseUrl . '/leaguetables/result', [], true);
assertTrue($res['code'] === 200, 'result HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'result success');
assertTrue(array_key_exists('leagueSeason', $json['data'] ?? []), 'result leagueSeason');

if ($leagueId > 0) {
    $res = httpRequest($baseUrl . '/leaguetables/resultSeasonInfo', ['leagueId' => $leagueId], true);
    assertTrue($res['code'] === 200, 'resultSeasonInfo HTTP 200');
    $json = json_decode($res['body'], true);
    assertTrue(($json['status'] ?? null) === 'success', 'resultSeasonInfo success');
}

if ($teamId > 0) {
    $res = httpRequest($baseUrl . '/leaguetables/currentLeagueTableInfo', ['teamId' => $teamId], true);
    assertTrue($res['code'] === 200, 'currentLeagueTableInfo HTTP 200');
    $json = json_decode($res['body'], true);
    assertTrue(($json['status'] ?? null) === 'success', 'currentLeagueTableInfo success');
}

if ($leagueId > 0 && $matchId > 0) {
    $res = httpRequest($baseUrl . '/leaguetables/refreshManager', [
        'leagueId' => $leagueId,
        'matchId'  => $matchId,
    ], true);
    assertTrue($res['code'] === 200, 'refreshManager HTTP 200');
    $json = json_decode($res['body'], true);
    assertTrue(($json['status'] ?? null) === 'success', 'refreshManager success');
    assertTrue(isset($json['data']['leagueRank']), 'refreshManager leagueRank');
} else {
    echo "[SKIP] refreshManager — no leagueId/matchId from managerMobile\n";
}

$res = httpRequest($baseUrl . '/matches/coachOrder', [
    'matchId'   => $matchId > 0 ? $matchId : 1,
    'lineUp'    => '{}',
    'subAction' => '[]',
    'strategy'  => '{"strategy":"default","pressing":15,"plsupport":15,"suprange":10,"defline":8,"attdef":15}',
    'changed'   => 'true',
    'roundTime' => '45',
    'now'       => (string)time(),
], true);
assertTrue($res['code'] === 200, 'coachOrder HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(isset($json['status']), 'coachOrder returns status');
if (($json['status'] ?? '') === 'fail') {
    echo "[OK] coachOrder fail expected without live match (message: " . ($json['message'] ?? '') . ")\n";
}

echo $failures === 0 ? "\nPhase E league manager API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
