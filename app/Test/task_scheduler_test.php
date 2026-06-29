<?php
/**
 * Smoke test for profc/TaskScheduler cron bats + fc5 bin/cake.php wiring.
 * Does NOT run destructive cron jobs (migrate, salary, etc.).
 *
 * Usage:
 *   C:\xampp2\php\php.exe fc5\app\Test\task_scheduler_test.php
 */
declare(strict_types=1);

$fcRoot = dirname(__DIR__, 2);
$profcRoot = dirname($fcRoot);
$taskSchedulerDir = $profcRoot . DIRECTORY_SEPARATOR . 'TaskScheduler';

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

function parseLocalBatPaths(string $localBatPath): array
{
    $content = (string)file_get_contents($localBatPath);
    $paths = [];
    if (preg_match('/set\s+FC_ROOT=(.+)/i', $content, $m)) {
        $paths['FC_ROOT'] = trim($m[1]);
    }
    if (preg_match('/set\s+PHP_BIN=(.+)/i', $content, $m)) {
        $paths['PHP_BIN'] = trim($m[1]);
    }
    if (preg_match('/set\s+LOG_DIR=(.+)/i', $content, $m)) {
        $paths['LOG_DIR'] = trim($m[1]);
    }
    return $paths;
}

function extractCakeCommandFromBat(string $batPath): ?string
{
    $lines = file($batPath, FILE_IGNORE_NEW_LINES);
    foreach ($lines as $line) {
        if (stripos($line, 'bin\cake.php') === false && stripos($line, 'bin/cake.php') === false) {
            continue;
        }
        if (!preg_match('/bin\\\\cake\.php\s+(.+?)(?:\s*-d|\s*>>|\s*$)/i', $line, $m)) {
            continue;
        }
        return trim($m[1]);
    }
    return null;
}

function resolveFc5Command(string $commandLine): array
{
    global $fcRoot;
    $tokens = preg_split('/\s+/', trim($commandLine)) ?: [];
    if ($tokens === []) {
        return ['ok' => false, 'error' => 'empty command'];
    }

    $shellName = array_shift($tokens);
    $class = ucfirst(strtolower($shellName)) . 'Command';
    if ($shellName === 'userplayer') {
        $class = 'UserplayerCommand';
    }
    if ($shellName === 'leaguecreatorfar') {
        $class = 'LeaguecreatorfarCommand';
    }
    if ($shellName === 'matchenginefar') {
        $class = 'MatchenginefarCommand';
    }
    if ($shellName === 'trainedtimeresetfar') {
        $class = 'TrainedtimeresetfarCommand';
    }
    if ($shellName === 'weeklywinnersfar') {
        $class = 'WeeklywinnersfarCommand';
    }
    if ($shellName === 'salarymaintanence') {
        $class = 'SalarymaintanenceCommand';
    }
    if ($shellName === 'managmentincome') {
        $class = 'ManagmentincomeCommand';
    }

    $file = $fcRoot . '/src/Command/' . $class . '.php';
    if (!is_file($file)) {
        return ['ok' => false, 'class' => $class, 'error' => 'command file missing'];
    }

    if (!class_exists('App\\Command\\' . $class)) {
        require_once $fcRoot . '/vendor/autoload.php';
    }
    $fqn = 'App\\Command\\' . $class;
    if (!class_exists($fqn)) {
        return ['ok' => false, 'class' => $class, 'error' => 'command class missing'];
    }

    return ['ok' => true, 'class' => $class, 'args' => $tokens, 'error' => null];
}

echo "TaskScheduler smoke test (fc5)\n";
echo "profc root: {$profcRoot}\n";
echo "fc5 root:   {$fcRoot}\n\n";

assertTrue(is_dir($taskSchedulerDir), 'profc/TaskScheduler directory exists');

$localBat = $taskSchedulerDir . DIRECTORY_SEPARATOR . '_local.bat';
assertTrue(is_file($localBat), '_local.bat exists');

$paths = parseLocalBatPaths($localBat);
assertTrue(!empty($paths['FC_ROOT']), '_local.bat defines FC_ROOT');
assertTrue(!empty($paths['PHP_BIN']), '_local.bat defines PHP_BIN');
assertTrue(!empty($paths['LOG_DIR']), '_local.bat defines LOG_DIR');
assertTrue(is_dir($paths['FC_ROOT']), 'FC_ROOT directory exists: ' . $paths['FC_ROOT']);
assertTrue(is_file($paths['FC_ROOT'] . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'cake.php'), 'bin/cake.php exists under FC_ROOT');
assertTrue(stripos($paths['FC_ROOT'], 'fc5') !== false, 'FC_ROOT points to fc5');

$batFiles = glob($taskSchedulerDir . DIRECTORY_SEPARATOR . 'CronJob*.bat') ?: [];
sort($batFiles);
assertTrue(count($batFiles) === 24, 'found 24 CronJob*.bat files (got ' . count($batFiles) . ')');

foreach ($batFiles as $batFile) {
    $name = basename($batFile);
    $content = (string)file_get_contents($batFile);

    assertTrue(stripos($content, 'call "%~dp0_local.bat"') !== false, "{$name} calls _local.bat");
    assertTrue(stripos($content, 'bin\cake.php') !== false, "{$name} uses bin\\cake.php");
    assertTrue(stripos($content, '-d persian') !== false, "{$name} uses -d persian (Cake2 parity)");

    $cakeLine = extractCakeCommandFromBat($batFile);
    assertTrue($cakeLine !== null, "{$name} contains bin\\cake.php command");

    if ($cakeLine === null) {
        continue;
    }

    $resolved = resolveFc5Command($cakeLine);
    if ($resolved['ok']) {
        $argsText = empty($resolved['args']) ? '' : ' args=' . implode(' ', $resolved['args']);
        assertTrue(true, "{$name} -> {$resolved['class']}{$argsText}");
    } else {
        assertTrue(false, "{$name} -> {$resolved['class']} ({$resolved['error']})");
    }
}

$leagueCreatorBat = $taskSchedulerDir . DIRECTORY_SEPARATOR . 'CronJob3 - leagueCreatorFar.bat';
assertTrue(extractCakeCommandFromBat($leagueCreatorBat) === 'leaguecreatorfar migrate', 'CronJob3 runs leaguecreatorfar migrate');

$salaryBat = $taskSchedulerDir . DIRECTORY_SEPARATOR . 'CronJob4 - salarymaintanence.bat';
assertTrue(extractCakeCommandFromBat($salaryBat) === 'salarymaintanence fa', 'CronJob4 runs salarymaintanence fa');

$phpBin = $paths['PHP_BIN'] ?? 'C:\\xampp2\\php\\php.exe';
$cakeList = shell_exec(
    escapeshellarg($phpBin) . ' ' . escapeshellarg($fcRoot . DIRECTORY_SEPARATOR . 'bin' . DIRECTORY_SEPARATOR . 'cake.php') . ' 2>&1'
);
assertTrue(is_string($cakeList) && $cakeList !== '', 'bin/cake.php command list is readable');

$registeredCommands = [];
if (is_string($cakeList) && preg_match_all('/^\s{2}(\S+)/m', $cakeList, $matches)) {
    $registeredCommands = array_map('strtolower', $matches[1]);
}
assertTrue($registeredCommands !== [], 'parsed registered cake commands (got ' . count($registeredCommands) . ')');

foreach ($batFiles as $batFile) {
    $cakeLine = extractCakeCommandFromBat($batFile);
    if ($cakeLine === null) {
        continue;
    }
    $shellName = strtolower((string)(preg_split('/\s+/', trim($cakeLine))[0] ?? ''));
    assertTrue(
        in_array($shellName, $registeredCommands, true),
        basename($batFile) . " command '{$shellName}' registered in bin/cake.php"
    );
}

echo $failures === 0
    ? "\nAll TaskScheduler tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
