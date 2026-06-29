<?php
/**
 * Userplayer API smoke test (fc5) — read-only / preview, no DB mutations.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\userplayer_api_test.php
 */
$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_userplayer_api_cookies.txt';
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

function httpRequest($url, $fields = [], $useCookie = false, $method = 'POST')
{
    global $cookieFile;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 30,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if (strtoupper($method) === 'POST') {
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
    return ['code' => $code, 'body' => $body];
}

function resolveUserplayerId($teamJson)
{
    $players = $teamJson['data']['Userplayer'] ?? [];
    if (!empty($players[0]['Userplayer']['id'])) {
        return (int)$players[0]['Userplayer']['id'];
    }
    if (!empty($players[0]['id'])) {
        return (int)$players[0]['id'];
    }
    return 0;
}

function assertJsonApi($res, $label, $requireSuccess = true)
{
    assertTrue($res['code'] === 200, "{$label} HTTP 200");
    assertTrue(stripos($res['body'], 'MissingTableException') === false, "{$label} no missing table error");
    assertTrue(stripos($res['body'], 'userplayers') === false, "{$label} no legacy table name in error");

    $json = json_decode($res['body'], true);
    assertTrue(is_array($json) && isset($json['status']), "{$label} valid JSON status");

    if ($requireSuccess) {
        assertTrue(($json['status'] ?? null) === 'success', "{$label} status success");
    } else {
        assertTrue(in_array($json['status'] ?? null, ['success', 'fail'], true), "{$label} status success|fail");
    }

    return $json;
}

@unlink($cookieFile);

$ping = httpRequest($baseUrl . '/users/gettime', [], false, 'POST');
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

$dyn = httpRequest($baseUrl . '/users/dynamicloadingmodels', [], true);
$dynJson = assertJsonApi($dyn, 'dynamicLoadingModels');
assertTrue(isset($dynJson['data']['trainTimeData']['remainTotalTrainTime']), 'trainTimeData.remainTotalTrainTime');

$team = httpRequest($baseUrl . '/teams/getteaminfo', [], true);
$teamJson = assertJsonApi($team, 'teams/getteaminfo');
assertTrue(isset($teamJson['data']['Userplayer']) && is_array($teamJson['data']['Userplayer']), 'getteaminfo Userplayer list');
$userplayerId = resolveUserplayerId($teamJson);
assertTrue($userplayerId > 0, 'userplayerId resolved');

$index = httpRequest($baseUrl . '/userplayers/' . $userplayerId, [], true, 'GET');
$indexJson = assertJsonApi($index, 'userplayers/index');
assertTrue(isset($indexJson['data']['Userplayer']['id']), 'index Userplayer JSON key');
assertTrue((int)$indexJson['data']['Userplayer']['id'] === $userplayerId, 'index id matches');

$info = httpRequest($baseUrl . '/userplayers/userplayerinfo', ['userplayerId' => $userplayerId], true);
$infoJson = assertJsonApi($info, 'userplayers/userPlayerInfo');
assertTrue(isset($infoJson['data']['Userplayer']['id']), 'userPlayerInfo Userplayer key');

$trainPreview = httpRequest($baseUrl . '/userplayers/playertraining', [
    'playerId'      => $userplayerId,
    'ability1'      => 'speed',
    'ability2'      => 'stamina',
    'duration'      => '4',
    'getPointsOnly' => 'true',
], true);
assertJsonApi($trainPreview, 'userplayers/playerTraining preview', false);

$sellPreview = httpRequest($baseUrl . '/userplayers/sellplayer', [
    'userplayerId'      => $userplayerId,
    'minmaxCalculaor' => 'true',
], true);
assertJsonApi($sellPreview, 'userplayers/sellPlayer preview', false);

$search = httpRequest($baseUrl . '/userplayers/searchuserplayer', [
    'name'      => 'a',
    'length'    => '5',
    'start'     => '0',
    'position'  => 'ALL',
    'priceType' => 'coin',
], true);
assertJsonApi($search, 'userplayers/searchUserplayer');

$logo = httpRequest($baseUrl . '/userplayerlogos/getuserplayerlogolayout', ['userplayerId' => $userplayerId], true);
$logoJson = assertJsonApi($logo, 'userplayerlogos/getUserplayerLogoLayout');
assertTrue(isset($logoJson['data']['userplayer_id']), 'logo layout userplayer_id key');

$fixer = httpRequest($baseUrl . '/userplayers/playerlogofixer/' . $userplayerId, [], true, 'GET');
$fixerJson = assertJsonApi($fixer, 'userplayers/playerLogoFixer');
assertTrue(isset($fixerJson['data']['layout_data']), 'playerLogoFixer layout_data');

echo $failures === 0 ? "\nAPI tests passed.\n" : "\n{$failures} API test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
