<?php
/**
 * Unity JSON compatibility (fc5 vs Cake2 echo / postman/Requests types).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\unity_json_compat_test.php
 */
require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Service\DynamicLogoService;
use App\Service\LegacyJsonService;

$failures = 0;

function ok(bool $cond, string $msg): void
{
    global $failures;
    if ($cond) {
        echo "[OK] {$msg}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$msg}\n";
}

$encoded = LegacyJsonService::encode([
    'friendsList' => [['canApprove' => false, 'state' => 0]],
    'Quest' => ['isinformer' => 0, 'skippable' => 1],
    'Teamlogo' => ['ismobile' => 0],
    'coin' => 100,
]);
$json = json_decode($encoded, true);
ok($json['friendsList'][0]['canApprove'] === false, 'canApprove is JSON false');
ok($json['Quest']['isinformer'] === false, 'isinformer is JSON false');
ok($json['Quest']['skippable'] === true, 'skippable is JSON true');
ok($json['Teamlogo']['ismobile'] === false, 'ismobile is JSON false');
ok($json['coin'] === '100', 'numeric DB fields stay strings');

$validLayout = json_encode(['version' => 1, 'layout_type' => 'team_logo', 'items' => []]);
$b64Valid = base64_encode($validLayout);
ok(
    DynamicLogoService::layoutDataForApi($b64Valid, 'team_logo') === $validLayout,
    'layoutDataForApi decodes base64 DynamicLogoLayout'
);
$legacyB64 = base64_encode('{"0":{"img":"/x.svg"}}');
$fallback = DynamicLogoService::layoutDataForApi($legacyB64, 'team_logo');
ok(str_contains($fallback, 'team_logo'), 'layoutDataForApi legacy base64 returns fallback team logo');

$baseUrl = getenv('FC5_BASE_URL') ?: 'http://127.0.0.1/profc/fc5';
$ch = curl_init($baseUrl . '/users/version');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Accept: application/json'],
    CURLOPT_TIMEOUT        => 15,
]);
$body = curl_exec($ch);
$code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($code === 200) {
    $version = json_decode((string)$body, true);
    ok(!array_key_exists('userInfo', $version ?? []), 'users/version has no userInfo');
    ok(is_int($version['data']['serverversion']['time'] ?? null), 'version time is int in direct envelope');
} else {
    ok(false, "users/version reachable (HTTP {$code})");
}

echo $failures === 0 ? "\nUnity JSON compat test passed.\n" : "\nUnity JSON compat test FAILED ({$failures}).\n";
exit($failures === 0 ? 0 : 1);
