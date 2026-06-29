<?php
/**
 * Phase E — managerMobile (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase5_manager_mobile_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_manager_mobile_cookies.txt';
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

$res = httpRequest($baseUrl . '/leaguetables/managermobile', [], true);
assertTrue($res['code'] === 200, 'managerMobile HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? null) === 'success', 'managerMobile success');
assertTrue(isset($json['data']['leagueTable']), 'data.leagueTable present');
assertTrue(isset($json['data']['userProfile']), 'data.userProfile present');

if (!empty($json['data']['userProfile']['Userranking'])) {
    assertTrue(is_array($json['data']['userProfile']['Userranking']), 'userProfile.Userranking key preserved');
}
if (!empty($json['data']['teamTodayMatch'])) {
    foreach ($json['data']['teamTodayMatch'] as $row) {
        if (!empty($row['Matchevent'])) {
            assertTrue(is_array($row['Matchevent']), 'teamTodayMatch Matchevent key preserved');
            break;
        }
    }
}

assertTrue(stripos($res['body'], 'MissingTableException') === false, 'no missing table error');
assertTrue(stripos($res['body'], 'userrankings') === false, 'no legacy userrankings in output');
assertTrue(stripos($res['body'], 'matchevents') === false, 'no legacy matchevents in output');

echo $failures === 0 ? "\nPhase E managerMobile API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
