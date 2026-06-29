<?php
/**
 * Phase B — club management endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_b_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_b_cookies.txt';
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

$dynamic = httpRequest($baseUrl . '/users/dynamicloadingmodels', [], true);
$dynJson = json_decode($dynamic['body'], true);
assertTrue(($dynJson['status'] ?? '') === 'success', 'dynamicLoadingModels success');
assertTrue(isset($dynJson['data']['userBuilding']['Userbuilding']), 'userBuilding.Userbuilding key');
assertTrue(isset($dynJson['data']['userStaff']['Userstaff']), 'userStaff.Userstaff key');
assertTrue(array_key_exists('userSponsor', $dynJson['data']), 'userSponsor key');

$building = httpRequest($baseUrl . '/userbuildings/userbuilding', [], true);
$bJson = json_decode($building['body'], true);
assertTrue(($bJson['status'] ?? '') === 'success', 'userBuilding success');

$staff = httpRequest($baseUrl . '/userstaffs/userstaff', [], true);
$sJson = json_decode($staff['body'], true);
assertTrue(($sJson['status'] ?? '') === 'success', 'userStaff success');

$finance = httpRequest($baseUrl . '/finances/getfinance', [
    'type' => 'all', 'service' => 'all', 'currency' => 'all',
    'startDate' => '0', 'endDate' => (string)time(),
], true);
$fJson = json_decode($finance['body'], true);
assertTrue(in_array($fJson['status'] ?? '', ['success', 'fail'], true), 'getFinance responds');

$sponsors = httpRequest($baseUrl . '/sponsors/index', [], true);
$spJson = json_decode($sponsors['body'], true);
assertTrue(($spJson['status'] ?? '') === 'success', 'sponsors/index success');

$token = httpRequest($baseUrl . '/banks/gatewaytoken', ['storeId' => 'diamond_pack_1'], true);
$tJson = json_decode($token['body'], true);
assertTrue(is_array($tJson), 'gatewayToken JSON');
if (($tJson['status'] ?? '') === 'success') {
    assertTrue(!empty($tJson['data']['token']), 'gatewayToken has authority');
}

echo $failures === 0 ? "\nPhase B API tests passed.\n" : "\n{$failures} Phase B test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
