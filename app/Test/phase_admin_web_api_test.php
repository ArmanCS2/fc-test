<?php
declare(strict_types=1);

/**
 * Admin + manager web API smoke (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_admin_web_api_test.php [baseUrl]
 */
$baseUrl = rtrim($argv[1] ?? 'http://localhost:8888', '/');

function httpPost(string $url, array $body, ?string $cookieJar = null): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query($body),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_TIMEOUT        => 120,
    ]);
    if ($cookieJar) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookieJar);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookieJar);
    }
    $raw = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    $parts = explode("\r\n\r\n", (string)$raw, 2);

    return ['code' => $code, 'body' => $parts[1] ?? ''];
}

function assertTrue(bool $cond, string $msg): void
{
    if (!$cond) {
        throw new RuntimeException($msg);
    }
}

$jar = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'fc5_admin_web_test_cookie.txt';
@unlink($jar);

$login = httpPost($baseUrl . '/users/login', [
    'data[User][username]' => 'superadmin@test.local',
    'data[User][password]' => 'Test1234!',
], $jar);
assertTrue($login['code'] === 200, 'login HTTP 200');
$loginJson = json_decode($login['body'], true);
if (($loginJson['status'] ?? '') !== 'success') {
    echo "[SKIP] superadmin@test.local not available — run setup_test_superadmin_user.php\n";
    exit(0);
}

$tests = [
    ['Banks showPaymentList', $baseUrl . '/banks/showPaymentList', ['starttime' => 0, 'endtime' => time(), 'state' => 'all']],
    ['Banks changeState', $baseUrl . '/banks/changeState', ['id' => 1, 'state' => 1]],
    ['Banks buyReport', $baseUrl . '/banks/buyReport', []],
    ['Users acoSync', $baseUrl . '/users/acoSync', []],
    ['Users resetRanking', $baseUrl . '/users/resetRanking', []],
    ['UserPlayers deletuserplayer', $baseUrl . '/userplayers/deletuserplayer', ['id' => 999999999]],
];

$failures = 0;
foreach ($tests as [$label, $url, $body]) {
    $useJar = $label !== 'Users acoSync' && $label !== 'Users resetRanking';
    $r = httpPost($url, $body, $useJar ? $jar : null);
    $json = json_decode($r['body'], true);
    if ($label === 'Users acoSync') {
        assertTrue(trim($r['body']) === 'Synced', "$label body Synced");
        echo "[OK] $label\n";
        continue;
    }
    if ($label === 'Users resetRanking') {
        assertTrue($r['code'] === 200, "$label HTTP 200");
        echo "[OK] $label\n";
        continue;
    }
    if (!is_array($json)) {
        echo "[FAIL] $label: not JSON (HTTP {$r['code']})\n";
        $failures++;
        continue;
    }
    if ($label === 'Banks showPaymentList' && ($json['status'] ?? '') === 'fail' && ($json['message'] ?? '') === 'no payment with this condition') {
        echo "[OK] $label (empty list)\n";
        continue;
    }
    if (($json['status'] ?? '') !== 'success' && $label !== 'Banks changeState') {
        echo "[FAIL] $label: status=" . ($json['status'] ?? '') . "\n";
        $failures++;
        continue;
    }
    echo "[OK] $label\n";
}

$pages = [
    'Admin index' => $baseUrl . '/admins/index',
    'Admin paymentlist' => $baseUrl . '/admins/paymentlist',
    'Events index' => $baseUrl . '/events/index',
    'Manager web' => $baseUrl . '/managment',
];
foreach ($pages as $label => $url) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_COOKIEJAR      => $jar,
        CURLOPT_COOKIEFILE     => $jar,
        CURLOPT_TIMEOUT        => 60,
    ]);
    $body = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($code !== 200 || stripos($body, '<html') === false) {
        echo "[FAIL] $label: HTTP $code\n";
        $failures++;
        continue;
    }
    echo "[OK] $label HTML\n";
}

@unlink($jar);
echo $failures ? "{$failures} failed.\n" : "All admin web API tests passed.\n";
exit($failures ? 1 : 0);
