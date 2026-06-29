<?php
/**
 * Phase I — mobile content + tail endpoints (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_i_mobile_content_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_i_content_cookies.txt';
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

function httpRequest(string $url, array $fields = [], bool $useCookie = false): array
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
    return ['code' => $code, 'body' => (string)$body];
}

@unlink($cookieFile);

$ping = httpRequest($baseUrl . '/users/gettime');
if ($ping['code'] !== 200) {
    echo "[FAIL] fc5 server not reachable\n";
    exit(1);
}

$news = httpRequest($baseUrl . '/news/getnews', [
    'storename' => 'google',
    'version'   => '999',
]);
assertTrue($news['code'] === 200, 'getnews HTTP 200');
$newsJson = json_decode($news['body'], true);
assertTrue(is_array($newsJson) && ($newsJson['status'] ?? '') === 'success', 'getnews success');
assertTrue(array_key_exists('data', $newsJson), 'getnews data key');

$awards = httpRequest($baseUrl . '/awards/index');
assertTrue($awards['code'] === 200, 'awards/index HTTP 200');
$awardsJson = json_decode($awards['body'], true);
assertTrue(is_array($awardsJson) && ($awardsJson['status'] ?? '') === 'success', 'awards/index success');
assertTrue(isset($awardsJson['data']['allAwards']), 'awards allAwards key');
assertTrue(isset($awardsJson['data']['awardInfo']), 'awards awardInfo key');

$awardDetail = httpRequest($baseUrl . '/awards/getAward', ['id' => '1']);
assertTrue($awardDetail['code'] === 200, 'getAward HTTP 200');
$awardJson = json_decode($awardDetail['body'], true);
assertTrue(is_array($awardJson) && ($awardJson['status'] ?? '') === 'success', 'getAward success');
assertTrue(isset($awardJson['data']['Awardgift']), 'getAward Awardgift key');

$events = httpRequest($baseUrl . '/events/getEventsList');
assertTrue($events['code'] === 200, 'getEventsList HTTP 200');
$eventsJson = json_decode($events['body'], true);
assertTrue(is_array($eventsJson) && ($eventsJson['status'] ?? '') === 'success', 'getEventsList success');
assertTrue(is_array($eventsJson['data'] ?? null), 'getEventsList data array');

$anim = httpRequest($baseUrl . '/events/animationList', ['type' => 'all']);
assertTrue($anim['code'] === 200, 'animationList HTTP 200');
$animJson = json_decode($anim['body'], true);
assertTrue(is_array($animJson) && ($animJson['status'] ?? '') === 'success', 'animationList success');

$version = httpRequest($baseUrl . '/events/versionCheck/test_event');
assertTrue($version['code'] === 200, 'versionCheck HTTP 200');
$versionJson = json_decode($version['body'], true);
assertTrue(is_array($versionJson) && ($versionJson['status'] ?? '') === 'success', 'versionCheck success');
assertTrue(array_key_exists('found', $versionJson['data'] ?? []), 'versionCheck found key');

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');

$tasks = httpRequest($baseUrl . '/usertasks/getactivetasks', [], true);
assertTrue($tasks['code'] === 200, 'getactivetasks HTTP 200');
$tasksJson = json_decode($tasks['body'], true);
assertTrue(is_array($tasksJson), 'getactivetasks JSON object');
assertTrue(
    array_key_exists('assigned', $tasksJson)
    || array_key_exists('viewed', $tasksJson)
    || $tasksJson === [],
    'getactivetasks legacy task buckets'
);

$trophies = httpRequest($baseUrl . '/usertrophies/getTrophies', [], true);
assertTrue($trophies['code'] === 200, 'getTrophies HTTP 200');
$trophyJson = json_decode($trophies['body'], true);
assertTrue(is_array($trophyJson) && ($trophyJson['status'] ?? '') === 'success', 'getTrophies success');
assertTrue(is_array($trophyJson['data'] ?? null), 'getTrophies data array');

$reward = httpRequest($baseUrl . '/userquestapps/giveReward', ['questId' => '1'], true);
assertTrue($reward['code'] === 200, 'giveReward HTTP 200');
$rewardJson = json_decode($reward['body'], true);
assertTrue(
    is_array($rewardJson)
    && in_array($rewardJson['status'] ?? '', ['success', 'fail'], true),
    'giveReward status field'
);

$selection = httpRequest($baseUrl . '/events/getSelection', ['id' => '1'], true);
assertTrue($selection['code'] === 200, 'getSelection HTTP 200');
$selJson = json_decode($selection['body'], true);
assertTrue(is_array($selJson) && ($selJson['status'] ?? '') === 'success', 'getSelection success');

assertTrue(stripos($awards['body'], 'Fatal error') === false, 'no PHP fatal in content APIs');

if ($failures > 0) {
    echo "\n{$failures} failure(s)\n";
    exit(1);
}

echo "\nAll phase I mobile content API checks passed.\n";
exit(0);
