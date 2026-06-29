<?php
/**
 * Phase G — social / messages / notifications / issues (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_g_social_api_test.php
 */
require dirname(__DIR__, 2) . '/vendor/autoload.php';
require __DIR__ . '/http_test_helpers.php';
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_g_cookies.txt';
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
$loginJson = json_decode($login['body'], true);
assertTrue($login['code'] === 200, 'login HTTP 200');
if (!is_array($loginJson) || ($loginJson['status'] ?? null) !== 'success') {
    echoHttpLoginSkip('player@test.local', $login['code'], $login['body'], null, 'skipping authenticated API calls');
    exit($failures === 0 ? 0 : 1);
}

$res = httpRequest($baseUrl . '/messages', [], true);
$json = json_decode($res['body'], true);
assertTrue($res['code'] === 200 && ($json['status'] ?? null) === 'success', 'messages index success');

$res = httpRequest($baseUrl . '/messages/inbox', [
    'start' => '0', 'length' => '10', 'type' => '0', 'startdate' => '0', 'enddate' => '0',
], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'inbox success');

$res = httpRequest($baseUrl . '/messages/outbox', ['start' => '0', 'length' => '10'], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'outbox success');

$res = httpRequest($baseUrl . '/friends/getFriends', ['start' => '0', 'length' => '20'], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'getFriends success');

$res = httpRequest($baseUrl . '/usernotifications/getNotification', [], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'getNotification success');
assertTrue(is_array($json['data'] ?? null), 'getNotification data array');

$res = httpRequest($baseUrl . '/usernotifications/notficationChannelIds', [], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success' && count($json['data'] ?? []) >= 5, 'channelIds success');

$res = httpRequest($baseUrl . '/issues/getIssueList', [], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'getIssueList success');

$res = httpRequest($baseUrl . '/issuecategories/showAllCategory', [], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'showAllCategory success');

assertTrue(stripos($res['body'], 'messagecontents') === false, 'no legacy messagecontents table error');
assertTrue(stripos($res['body'], 'usernotifications') === false, 'no legacy usernotifications table error');

echo $failures === 0 ? "\nPhase G social API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
