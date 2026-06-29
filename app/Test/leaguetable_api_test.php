<?php
/**
 * Phase E — match schedule (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\leaguetable_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_leaguetable_cookies.txt';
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

$res = httpRequest($baseUrl . '/leaguetables/matchschedulenotification', [], true);
assertTrue($res['code'] === 200, 'matchScheduleNotification HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? null) === 'success', 'matchScheduleNotification success');
assertTrue(isset($json['data']) && is_array($json['data']), 'data is array');

if (!empty($json['data'])) {
    assertTrue(isset($json['data'][0]['Match']), 'data[].Match key preserved');
    assertTrue(isset($json['data'][0]['Home']), 'data[].Home key preserved');
    assertTrue(isset($json['data'][0]['Away']), 'data[].Away key preserved');
    assertTrue(!isset($json['data'][0]['LeagueTable']), 'no LeagueTable key exposed');
} else {
    echo "[SKIP] no matches in current season for player@test.local\n";
}

assertTrue(stripos($res['body'], 'MissingTableException') === false, 'no missing table error');
assertTrue(stripos($res['body'], 'leaguetables') === false, 'no legacy table name in error output');

echo $failures === 0 ? "\nPhase E leaguetable API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
