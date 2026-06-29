<?php
/**
 * Smoke test Knockouts::getKnockoutTable ORM contain.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\knockout_table_smoke_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$leagueId = (int)(TableRegistry::getTableLocator()->get('Leagues')->find()
    ->select(['id'])
    ->orderBy(['id' => 'ASC'])
    ->enableHydration(false)
    ->first()['id'] ?? 0);

if ($leagueId <= 0) {
    echo "[SKIP] no league in DB\n";
    exit(0);
}

try {
    $rows = TableRegistry::getTableLocator()->get('Knockouts')->getKnockoutTable($leagueId);
    echo '[OK] getKnockoutTable ORM rows=' . count($rows) . "\n";
} catch (\Throwable $e) {
    echo '[FAIL] getKnockoutTable ORM: ' . $e->getMessage() . "\n";
    exit(1);
}

$baseUrl = 'http://127.0.0.1/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_knockout_smoke_cookies.txt';
@unlink($cookieFile);

$ch = curl_init($baseUrl . '/users/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => [
        'data[User][username]' => 'player@test.local',
        'data[User][password]' => 'Test1234!',
        'data[User][language]'  => 'fa',
    ],
    CURLOPT_HTTPHEADER     => ['PROFCAGENT: 1'],
    CURLOPT_COOKIEJAR      => $cookieFile,
    CURLOPT_COOKIEFILE     => $cookieFile,
]);
curl_exec($ch);
curl_close($ch);

foreach (['/Knockouts/getKnockoutTable', '/knockouts/getknockouttable'] as $path) {
    $ch = curl_init($baseUrl . $path);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => ['leagueId' => (string)$leagueId],
        CURLOPT_HTTPHEADER     => ['PROFCAGENT: 1', 'Accept: application/json'],
        CURLOPT_COOKIEJAR      => $cookieFile,
        CURLOPT_COOKIEFILE     => $cookieFile,
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $json = json_decode((string)$body, true);
    $ok = $code === 200
        && is_array($json)
        && ($json['status'] ?? '') === 'success'
        && stripos((string)$body, 'Unable to load') === false
        && stripos((string)$body, '<!DOCTYPE') === false;

    echo ($ok ? '[OK]' : '[FAIL]') . " {$path} HTTP {$code}\n";
    if (!$ok) {
        echo substr((string)$body, 0, 400) . "\n";
        exit(1);
    }

    foreach ($json['data'] ?? [] as $item) {
        $ko = $item['Knockout'] ?? [];
        if (!empty($ko['home_team_id']) && empty($ko['away_team_id']) && isset($item['Home'])) {
            $userId = $item['Home']['User']['id'] ?? null;
            if ($userId === null || $userId === '') {
                echo "[FAIL] Home winner slot missing User (knockout {$ko['id']})\n";
                exit(1);
            }
        }
        if (!empty($ko['away_team_id']) && empty($ko['home_team_id']) && isset($item['Away'])) {
            $userId = $item['Away']['User']['id'] ?? null;
            if ($userId === null || $userId === '') {
                echo "[FAIL] Away winner slot missing User (knockout {$ko['id']})\n";
                exit(1);
            }
        }
        foreach (['HomeMatch', 'AwayMatch'] as $side) {
            if (empty($item[$side]['id'])) {
                continue;
            }
            foreach (['Home', 'Away'] as $teamSide) {
                $userId = $item[$side][$teamSide]['User']['id'] ?? null;
                if ($userId === null || $userId === '') {
                    echo "[FAIL] {$side}.{$teamSide}.User missing (knockout {$ko['id']})\n";
                    exit(1);
                }
            }
        }
    }
}

echo "Knockout table smoke passed.\n";
exit(0);
