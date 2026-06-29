<?php
/**
 * Phase D — tactic endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase5_tactic_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase5_tactic_cookies.txt';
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

$res = httpRequest($baseUrl . '/tactic', [], true);
assertTrue($res['code'] === 200, 'tactic HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? null) === 'success', 'tactic success');
assertTrue(isset($json['data']), 'data present');
assertTrue(isset($json['data']['Teamstrategy']), 'data.Teamstrategy key preserved');
assertTrue(isset($json['data']['Userplayer']), 'data.Userplayer key preserved');
assertTrue(!isset($json['data']['TeamStrategy']), 'no TeamStrategy nested key');

if (!empty($json['data']['Userplayer'])) {
    $players = $json['data']['Userplayer'];
    if (isset($players[0]) && !empty($players[0]['Userplayercard'])) {
        assertTrue(true, 'Userplayer.Userplayercard nested key preserved');
    }
}

$strategy = httpRequest($baseUrl . '/teams/teamstrategy', [
    'strategy' => '{"strategy":"default","pressing":15,"plsupport":15,"suprange":10,"defline":8,"attdef":15}',
], true);
$sJson = json_decode($strategy['body'], true);
assertTrue($strategy['code'] === 200 && ($sJson['status'] ?? '') === 'success', 'teamstrategy success');

$list = httpRequest($baseUrl . '/teamstrategies/index', [], true);
$lJson = json_decode($list['body'], true);
assertTrue($list['code'] === 200 && ($lJson['status'] ?? '') === 'success', 'teamstrategies/index success');

assertTrue(stripos($res['body'], 'MissingTableException') === false, 'no missing table error');
assertTrue(stripos($res['body'], 'teamstrategies') === false, 'no legacy teamstrategies in output');
assertTrue(stripos($res['body'], 'userplayercards') === false, 'no legacy userplayercards in output');
assertTrue(stripos($res['body'], 'usertasks') === false, 'no legacy usertasks in output');

echo $failures === 0 ? "\nPhase D tactic API tests passed.\n" : "\n{$failures} Phase D test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
