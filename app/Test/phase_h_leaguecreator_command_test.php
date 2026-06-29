<?php
/**
 * Phase H — Leaguecreatorfar cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_leaguecreator_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\LeagueSeasonService;
use Cake\ORM\TableRegistry;

$php = 'C:\\xampp2\\php\\php.exe';
$fc5 = dirname(__DIR__, 2);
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

function tehranTimestamp(string $dateTimeString): int
{
    $tz = new DateTimeZone('Asia/Tehran');
    $dt = new DateTime($dateTimeString, $tz);
    return $dt->getTimestamp();
}

foreach (['leagueFixer', 'knockoutFixer'] as $action) {
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
        . ' leaguecreatorfar ' . $action . ' -d persian 2>&1';
    $output = shell_exec($cmd) ?? '';
    assertTrue(stripos((string)$output, 'Unknown command') === false, "Leaguecreatorfar {$action} executed");
}

$migrateCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' leaguecreatorfar migrate -d persian 2>&1';
$migrateOut = shell_exec($migrateCmd);
assertTrue(is_string($migrateOut), 'leaguecreatorfar migrate executed');
assertTrue(
    stripos((string)$migrateOut, 'some matches in league not done yet') !== false
        || stripos((string)$migrateOut, 'migrate skipped') !== false,
    'migrate skips safely when season invalid or matches remain'
);

$list = shell_exec(escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1');
assertTrue(is_string($list) && stripos($list, 'leaguecreatorfar') !== false, 'leaguecreatorfar registered in cake CLI');

$service = new LeagueSeasonService();
$saturdayIran = tehranTimestamp('2025-06-14 15:00:00');
$expectedSaturday = gmmktime(0, 0, 0, 6, 14, 2025);
assertTrue(
    $service->getNextLeagueStartTime($saturdayIran) === $expectedSaturday,
    'Saturday in Iran uses same Saturday date'
);

$fridayIran = tehranTimestamp('2025-06-13 18:00:00');
assertTrue(
    $service->getNextLeagueStartTime($fridayIran) === $expectedSaturday,
    'Friday in Iran targets next Saturday'
);

$sundayIran = tehranTimestamp('2025-06-15 10:00:00');
$expectedNextSaturday = gmmktime(0, 0, 0, 6, 21, 2025);
assertTrue(
    $service->getNextLeagueStartTime($sundayIran) === $expectedNextSaturday,
    'Sunday in Iran targets next Saturday'
);

$app = new Application($fc5 . '/config');
$app->bootstrap();

$matchesTable = TableRegistry::getTableLocator()->get('Matches');
$settingsTable = TableRegistry::getTableLocator()->get('Settings');
$season = (int)($settingsTable->getSetting('season') ?? 0);
$left = $matchesTable->leftMatches($season);
assertTrue(is_array($left), 'leftMatches() returns array');

$profcRoot = dirname($fc5);
foreach ([
    'CronJob3 - leagueCreatorFar.bat'     => 'leaguecreatorfar migrate',
    'CronJob21- leagueFixer.bat'          => 'leagueFixer',
    'CronJob22-l knockoutFixer.bat'       => 'knockoutFixer',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

echo "\n";
if ($failures === 0) {
    echo "All Leaguecreatorfar phase H tests passed.\n";
    exit(0);
}

echo "{$failures} test(s) failed.\n";
exit(1);
