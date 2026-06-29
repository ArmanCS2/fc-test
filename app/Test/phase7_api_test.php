<?php
/**
 * Phase F — transfers / auction (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase7_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase7_cookies.txt';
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

$res = httpRequest($baseUrl . '/transfer/buy', [], true);
assertTrue($res['code'] === 200, 'transfer/buy HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? null) === 'success', 'transfer/buy success');
assertTrue(isset($json['data']['userplayerTransferList']), 'userplayerTransferList present');
assertTrue(stripos($res['body'], 'MissingTableException') === false, 'transfer/buy no missing table');
assertTrue(stripos($res['body'], 'userplayertransfers') === false, 'transfer/buy no legacy transfers table');

$res = httpRequest($baseUrl . '/transfer/sell', [], true);
$sJson = json_decode($res['body'], true);
assertTrue($res['code'] === 200 && ($sJson['status'] ?? '') === 'success', 'transfer/sell success');
assertTrue(
    stripos($res['body'], '"BuyerteamHasphoto":null') === false
    && stripos($res['body'], '"SellerteamHasphoto":null') === false,
    'transfer/sell Hasphoto fields never null (Unity Int32)'
);

$res = httpRequest($baseUrl . '/transfers/userauction', [], true);
assertTrue($res['code'] === 200, 'userAuction HTTP 200');
$auction = json_decode($res['body'], true);
assertTrue(is_array($auction) && isset($auction['status']), 'userAuction returns status');
assertTrue(stripos($res['body'], 'MissingTableException') === false, 'userAuction no missing table');
assertTrue(stripos($res['body'], 'userauctions') === false, 'userAuction no legacy userauctions table');
assertTrue(stripos($res['body'], 'userbids') === false, 'userAuction no legacy userbids table');

$res = httpRequest($baseUrl . '/userbids/bid', ['transferId' => '1'], true);
assertTrue($res['code'] === 200, 'userbids/bid HTTP 200');
$bid = json_decode($res['body'], true);
assertTrue(is_array($bid) && isset($bid['status']), 'userbids/bid returns status');
assertTrue(stripos($res['body'], 'MissingTableException') === false, 'userbids/bid no missing table');
assertTrue(stripos($res['body'], 'userbids') === false, 'userbids/bid no legacy userbids table');

echo $failures === 0 ? "\nPhase F API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
