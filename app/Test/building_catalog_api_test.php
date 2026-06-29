<?php
/**
 * Building catalog getBuildings endpoints (fc5 vs Cake2).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\building_catalog_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_building_catalog_cookies.txt';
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
        CURLOPT_TIMEOUT        => 30,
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

$catalogs = [
    '/stadia/getBuildings'            => 'Stadium',
    '/hospitals/getBuildings'         => 'Hospital',
    '/traininggrounds/getBuildings'   => 'Trainingground',
    '/transports/getBuildings'        => 'Transport',
    '/youthacademies/getBuildings'    => 'Youthacademy',
    '/managebuildings/getBuildings'   => 'Managebuilding',
    '/transferbuildings/getBuildings' => 'Transferbuilding',
    '/rnds/getBuildings'              => 'Rnd',
];

foreach ($catalogs as $path => $legacyKey) {
    $res = httpRequest($baseUrl . $path, [], true);
    $json = json_decode($res['body'], true);
    assertTrue($res['code'] === 200 && ($json['status'] ?? '') === 'success', "{$path} success");
    assertTrue(is_array($json['data'] ?? null), "{$path} has data array");
    if (!empty($json['data'][0])) {
        assertTrue(isset($json['data'][0][$legacyKey]), "{$path} legacy key {$legacyKey}");
    }
    assertTrue(stripos($res['body'], 'MissingController') === false, "{$path} no MissingController");
}

echo $failures === 0 ? "\nBuilding catalog API tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
