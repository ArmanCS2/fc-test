<?php
/**
 * Phase P4 — Cron / league ops commands (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p4_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\LeagueSeasonOpsService;
use App\Service\MatchEngineDispatchService;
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

function runCake(string $args): string
{
    global $php, $fc5;
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' ' . $args . ' 2>&1';

    return (string)(shell_exec($cmd) ?? '');
}

$list = runCake('');
foreach (['leaguecreatorfar', 'teamnamefixer', 'aclsub', 'matchenginefar'] as $command) {
    assertTrue(stripos($list, $command) !== false, "{$command} registered in cake CLI");
}

assertTrue(!is_file($fc5 . '\\src\\Service\\LegacyEngineBridge.php'), 'LegacyEngineBridge removed');
assertTrue(class_exists(MatchEngineDispatchService::class), 'MatchEngineDispatchService exists');
assertTrue(class_exists(LeagueSeasonOpsService::class), 'LeagueSeasonOpsService exists');

$helpOut = runCake('leaguecreatorfar');
assertTrue(
    stripos($helpOut, 'removeSeason') !== false
        && stripos($helpOut, 'rollbackCurrentSeason') !== false
        && stripos($helpOut, 'scheduleNextSeasonOnly') !== false,
    'Leaguecreatorfar help lists phase-4 ops'
);

$teamnameOut = runCake('teamnamefixer -d persian');
assertTrue(stripos($teamnameOut, 'teamNameFixer updated') !== false, 'teamnamefixer runs');

$aclOut = runCake('aclsub applyRules -d persian');
assertTrue(stripos($aclOut, 'ACL default rules applied') !== false, 'aclsub applyRules runs');

$engineOut = runCake('matchenginefar -d persian');
assertTrue(
    stripos($engineOut, 'There is no match for running') !== false
        || stripos($engineOut, 'Dispatching') !== false,
    'matchenginefar main still works without legacy bridge'
);

$app = new Application($fc5 . '/config');
$app->bootstrap();

$leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
assertTrue(method_exists($leaguesTable, 'leagueIdFinder'), 'LeaguesTable::leagueIdFinder');
assertTrue(method_exists($leaguesTable, 'deleteLeague'), 'LeaguesTable::deleteLeague');
assertTrue(method_exists($leaguesTable, 'rollbackSeasonStructure'), 'LeaguesTable::rollbackSeasonStructure');
assertTrue(method_exists($leaguesTable, 'createLeagueStructure'), 'LeaguesTable::createLeagueStructure');
assertTrue(method_exists(TableRegistry::getTableLocator()->get('Users'), 'teamNameFixer'), 'UsersTable::teamNameFixer');

$season = (int)(TableRegistry::getTableLocator()->get('Settings')->getSetting('season') ?? 0);
$leagueIds = $leaguesTable->leagueIdFinder($season);
assertTrue(is_array($leagueIds), 'leagueIdFinder returns array');

echo "\n";
if ($failures === 0) {
    echo "All phase P4 command tests passed.\n";
    exit(0);
}

echo "{$failures} test(s) failed.\n";
exit(1);
