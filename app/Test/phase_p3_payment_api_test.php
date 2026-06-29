<?php
/**
 * Phase P3 — Payment endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p3_payment_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_p3_cookies.txt';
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

function httpRequest(string $url, array $fields = [], bool $useCookie = false, string $method = 'POST'): array
{
    global $cookieFile;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 60,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($method === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = $fields;
    }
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
    'data[User][password]'  => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
$loginJson = json_decode($login['body'], true);
if (($loginJson['status'] ?? '') !== 'success') {
    echo "[WARN] login failed — run fc5/app/Test/_fix_test_passwords.php first\n";
    exit(1);
}
assertTrue(($loginJson['status'] ?? '') === 'success', 'login success');

$invalidIap = httpRequest($baseUrl . '/banks/submitmobilepayment', [
    'productId'     => 'diamond_pack_1',
    'purchaseToken' => 'fake-token-' . time(),
    'storeName'     => 'cafebazaar',
], true);
$invalidIapJson = json_decode($invalidIap['body'], true);
assertTrue(($invalidIapJson['status'] ?? '') === 'fail', 'submitMobilePayment rejects invalid IAP');
assertTrue(
    in_array($invalidIapJson['message'] ?? '', ['this purchase is not valid', 'rollback'], true),
    'submitMobilePayment invalid message'
);

$shop = httpRequest($baseUrl . '/users/shopMobile', ['storename' => 'zarinpal'], true);
assertTrue($shop['code'] === 200, 'shopMobile HTTP 200');
$shopJson = json_decode($shop['body'], true);
assertTrue(($shopJson['status'] ?? '') === 'success', 'shopMobile success');

$token = httpRequest($baseUrl . '/banks/gatewaytoken', [
    'storeId'        => 'diamond_pack_1',
    'desiredGateway' => 'zarinpal',
], true);
assertTrue($token['code'] === 200, 'gatewayToken HTTP 200');
$tokenJson = json_decode($token['body'], true);
if (($tokenJson['status'] ?? '') === 'success') {
    assertTrue(!empty($tokenJson['data']['token']), 'gatewayToken has token');
    assertTrue(!empty($tokenJson['data']['redirect']), 'gatewayToken has redirect');
    assertTrue(!empty($tokenJson['data']['bankId']), 'gatewayToken has bankId');

    $check = httpRequest($baseUrl . '/banks/checkgetwaytrancaction', [
        'token' => $tokenJson['data']['token'],
    ], true);
    $checkJson = json_decode($check['body'], true);
    assertTrue(($checkJson['status'] ?? '') === 'success', 'checkGetwayTransaction success');
    assertTrue(($checkJson['data']['status'] ?? '') === 'inProgress', 'checkGetwayTransaction inProgress before pay');
} else {
    echo "[WARN] gatewayToken: " . ($tokenJson['message'] ?? 'unknown') . " (sandbox merchant / shop item)\n";
}

$sepBad = httpRequest($baseUrl . '/banks/sepVerify', [
    'State'  => 'FAIL',
    'Token'  => 'x',
    'RefNum' => 'y',
], false);
assertTrue($sepBad['code'] === 200, 'sepVerify HTTP 200');

$zibalBad = httpRequest($baseUrl . '/banks/zibalVerify?trackId=1&success=0&status=1', [], false, 'GET');
assertTrue($zibalBad['code'] === 200, 'zibalVerify HTTP 200');

$zarinpalCancel = httpRequest(
    $baseUrl . '/banks/zarinpalpayment?Authority=cancel-test&Status=NOK',
    [],
    false,
    'GET'
);
assertTrue($zarinpalCancel['code'] === 200, 'zarinpalPayment cancel HTTP 200');
assertTrue(str_contains($zarinpalCancel['body'], 'card-head'), 'zarinpalPayment renders payment card UI');
assertTrue(
    !str_contains($zarinpalCancel['body'], 'online game create your own soccer'),
    'zarinpalPayment is not wrapped in default layout'
);

$pardis = httpRequest($baseUrl . '/pardisavals/mo?MOId=1&Message=1&Address=989121234567&shortCode=983071194', [], false, 'GET');
assertTrue($pardis['code'] === 200, 'pardisavals/mo HTTP 200');

echo $failures === 0 ? "\nPhase P3 tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
