<?php
/**
 * Phase A — base user endpoints (fc5).
 * Usage: c:\xampp2\php fc5\app\Test\phase_a_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_a_cookies.txt';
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

function httpRequest($url, $fields = [], $useCookie = false, $headers = [])
{
    global $cookieFile;
    $ch = curl_init($url);
    $defaultHeaders = ['Accept: application/json', 'PROFCAGENT: 1'];
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_HTTPHEADER     => array_merge($defaultHeaders, $headers),
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FOLLOWLOCATION => false,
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
    echo "[FAIL] fc5 server not reachable at {$baseUrl}\n";
    exit(1);
}

$version = httpRequest($baseUrl . '/users/version');
assertTrue($version['code'] === 200, 'version HTTP 200');
$versionJson = json_decode($version['body'], true);
assertTrue(($versionJson['status'] ?? '') === 'success', 'version success');
assertTrue(
    isset($versionJson['data']['googleplay'], $versionJson['data']['cafebazaar'], $versionJson['data']['serverversion']),
    'version data has store keys'
);

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');
$loginJson = json_decode($login['body'], true);
assertTrue(($loginJson['status'] ?? '') === 'success', 'login success');

$finance = httpRequest($baseUrl . '/finance', [], true);
assertTrue($finance['code'] === 200, 'finance HTTP 200');
$financeJson = json_decode($finance['body'], true);
assertTrue(($financeJson['status'] ?? '') === 'success', 'finance success');
assertTrue(array_key_exists('data', $financeJson) && $financeJson['data'] === '', 'finance data empty string');

$setting = httpRequest($baseUrl . '/setting', [], true);
assertTrue($setting['code'] === 200, 'setting HTTP 200');
$settingJson = json_decode($setting['body'], true);
assertTrue(($settingJson['status'] ?? '') === 'success', 'setting success');

$ranking = httpRequest($baseUrl . '/users/ranking', [], true);
assertTrue($ranking['code'] === 200, 'ranking HTTP 200');
$rankJson = json_decode($ranking['body'], true);
assertTrue(isset($rankJson['data']['total'], $rankJson['data']['weekly']), 'ranking total+weekly');

$help = httpRequest($baseUrl . '/users/helpVersion', [], true);
$helpJson = json_decode($help['body'], true);
assertTrue(($helpJson['data'] ?? null) === 1, 'helpVersion data=1');

$tutorial = httpRequest($baseUrl . '/users/tutorialVersion', [], true);
$tutorialJson = json_decode($tutorial['body'], true);
assertTrue(($tutorialJson['data'] ?? null) === 1, 'tutorialVersion data=1');

$train = httpRequest($baseUrl . '/train', [], true);
assertTrue($train['code'] === 200, 'training HTTP 200');
$trainJson = json_decode($train['body'], true);
assertTrue(isset($trainJson['data']['userPlayer'], $trainJson['data']['trainTimeData']), 'training payload keys');

$ads = httpRequest($baseUrl . '/users/adsAgency', ['storename' => 'cafebazaar']);
$adsJson = json_decode($ads['body'], true);
assertTrue(isset($adsJson['ads']) && is_array($adsJson['ads']), 'adsAgency raw ads array');

$updateInfo = httpRequest($baseUrl . '/userinfos/updateuserinfo', [
    'name' => 'Test', 'family' => 'Player', 'lang' => 'fa',
], true);
$updateJson = json_decode($updateInfo['body'], true);
assertTrue(($updateJson['status'] ?? '') === 'success', 'updateUserInfo success');

echo $failures === 0 ? "\nPhase A API tests passed.\n" : "\n{$failures} Phase A test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
