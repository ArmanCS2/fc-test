<?php
/**
 * Phase I — Quest API (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_i_quest_api_test.php
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_i_quest_cookies.txt';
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

$tutorial = httpRequest($baseUrl . '/quests/getAllTutorial');
assertTrue($tutorial['code'] === 200, 'getAllTutorial HTTP 200');
$tutorialJson = json_decode($tutorial['body'], true);
assertTrue(is_array($tutorialJson) && ($tutorialJson['status'] ?? '') === 'success', 'getAllTutorial success');
assertTrue(is_array($tutorialJson['data'] ?? null) && $tutorialJson['data'] !== [], 'getAllTutorial has quests');
$firstQuest = $tutorialJson['data'][0] ?? [];
assertTrue(isset($firstQuest['Quest']['id']), 'legacy Quest key in tutorial list');
assertTrue(isset($firstQuest['Questtask']), 'legacy Questtask key in tutorial list');

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
assertTrue($login['code'] === 200, 'login HTTP 200');
$loginJson = json_decode($login['body'], true);
if (!is_array($loginJson) || ($loginJson['status'] ?? '') !== 'success') {
    echoHttpLoginSkip('player@test.local', $login['code'], $login['body']);
    exit(1);
}

$questId = (int)($firstQuest['Quest']['id'] ?? 1);
$desc = httpRequest($baseUrl . '/quests/getDescriptions', ['questid' => $questId], true);
assertTrue($desc['code'] === 200, 'getDescriptions HTTP 200');
$descJson = json_decode($desc['body'], true);
assertTrue(is_array($descJson), 'getDescriptions JSON');
assertTrue(isset($descJson['Quest']['id']), 'getDescriptions Quest key');
assertTrue(isset($descJson['Questtask']), 'getDescriptions Questtask key');
assertTrue(isset($descJson['Usertask']), 'getDescriptions Usertask key');
assertTrue(isset($descJson['userInfo']), 'getDescriptions userInfo appended');

$view = httpRequest($baseUrl . '/quests/viewQuest', ['questid' => $questId], true);
assertTrue($view['code'] === 200, 'viewQuest HTTP 200');
$viewJson = json_decode($view['body'], true);
assertTrue(($viewJson['status'] ?? '') === 'success' || ($viewJson['status'] ?? '') === 'fail', 'viewQuest status field');

$accept = httpRequest($baseUrl . '/quests/acceptQuest', ['questid' => $questId], true);
assertTrue($accept['code'] === 200, 'acceptQuest HTTP 200');
$acceptJson = json_decode($accept['body'], true);
assertTrue(($acceptJson['status'] ?? '') === 'success' || ($acceptJson['status'] ?? '') === 'fail', 'acceptQuest status field');

assertTrue(stripos($desc['body'], 'MissingTableException') === false, 'no missing table error');
assertTrue(stripos($desc['body'], 'Fatal error') === false, 'no PHP fatal in quest responses');

if ($failures > 0) {
    echo "\n{$failures} failure(s)\n";
    exit(1);
}

echo "\nAll phase I quest API checks passed.\n";
exit(0);
