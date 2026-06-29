<?php
/**
 * Phase E — friendly count in dynamicLoadingModels (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\friendlymatch_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_friendlymatch_cookies.txt';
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

$res = httpRequest($baseUrl . '/users/dynamicloadingmodels', [], true);
assertTrue($res['code'] === 200, 'dynamicLoadingModels HTTP 200');
$json = json_decode($res['body'], true);
assertTrue(is_array($json) && ($json['status'] ?? null) === 'success', 'dynamicLoadingModels success');
assertTrue(array_key_exists('countFriendlyRequest', $json['data']), 'data.countFriendlyRequest key preserved');
assertTrue(is_numeric($json['data']['countFriendlyRequest']), 'countFriendlyRequest is numeric');

assertTrue(stripos($res['body'], 'MissingTableException') === false, 'no missing table error');
assertTrue(stripos($res['body'], 'friendlymatches') === false, 'no legacy table name in error output');

echo $failures === 0 ? "\nPhase E friendlymatch API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
