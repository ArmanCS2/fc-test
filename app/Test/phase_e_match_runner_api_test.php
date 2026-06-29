<?php
/**
 * Phase E — matchRunner + liveMatchFinished (fc5).
 * Does NOT run engine on real scheduled matches.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_e_match_runner_api_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require __DIR__ . '/http_test_helpers.php';

use App\Application;
use App\Service\MatchApplyService;

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_match_runner_cookies.txt';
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

    return ['code' => $code, 'body' => is_string($body) ? $body : ''];
}

@unlink($cookieFile);

$reflection = new \ReflectionClass(\App\Controller\MatchesController::class);
assertTrue($reflection->hasMethod('liveMatchFinished'), 'liveMatchFinished action exists');
assertTrue($reflection->hasMethod('matchRunnerManualParser'), 'matchRunnerManualParser action exists');
assertTrue($reflection->hasMethod('matchRunnerAdmin'), 'matchRunnerAdmin action exists');
assertTrue($reflection->hasMethod('matchRunnerManual'), 'matchRunnerManual action exists');
assertTrue(
    (new \ReflectionClass(MatchApplyService::class))->hasMethod('applyMatchesByController'),
    'MatchApplyService::applyMatchesByController exists'
);

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();
(new MatchApplyService())->applyMatchesByController(999999999, 1);
assertTrue(true, 'applyMatchesByController no-op for missing match');

$ping = httpRequest($baseUrl . '/users/gettime');
if ($ping['code'] !== 200) {
    echo "[FAIL] fc5 server not reachable\n";
    exit(1);
}

$parser = httpRequest($baseUrl . '/matches/matchrunnermanualparser', ['matchId' => '999999999']);
$pJson = json_decode($parser['body'], true);
assertTrue($parser['code'] === 200, 'matchRunnerManualParser HTTP 200');
assertTrue(is_array($pJson) && ($pJson['status'] ?? '') === 'success', 'matchRunnerManualParser status success');
assertTrue(is_array($pJson) && array_key_exists('data', $pJson), 'matchRunnerManualParser has data key');

$finishedGuest = httpRequest($baseUrl . '/matches/livematchfinished', ['matchId' => '1']);
$fGuestJson = json_decode($finishedGuest['body'], true);
assertTrue(
    is_array($fGuestJson) && ($fGuestJson['status'] ?? '') === 'fail',
    'liveMatchFinished requires login'
);

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'player@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
$loginJson = json_decode($login['body'], true);
assertTrue($login['code'] === 200, 'login HTTP 200');

if (is_array($loginJson) && ($loginJson['status'] ?? '') === 'success') {
    $finished = httpRequest($baseUrl . '/matches/livematchfinished', ['matchId' => '999999999'], true);
    $fJson = json_decode($finished['body'], true);
    assertTrue($finished['code'] === 200, 'liveMatchFinished HTTP 200 when logged in');
    assertTrue(is_array($fJson) && ($fJson['status'] ?? '') === 'success', 'liveMatchFinished status success');

    $adminInvalid = httpRequest($baseUrl . '/matches/matchrunneradmin', ['matchId' => '999999999'], true);
    $aJson = json_decode($adminInvalid['body'], true);
    assertTrue($adminInvalid['code'] === 200 && ($aJson['status'] ?? '') === 'fail', 'matchRunnerAdmin fails for missing match');
} else {
    echoHttpLoginSkip('player@test.local', $login['code'], $login['body'], null, 'skipping authenticated match runner HTTP tests');
}

echo "[SKIP] matchRunnerManual HTTP test (may run real engine on scheduled matches)\n";

echo $failures === 0
    ? "\nPhase E match runner API tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
