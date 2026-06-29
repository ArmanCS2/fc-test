<?php
/**
 * Phase H — bot + startengine CLI (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_bot_startengine_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;

$php = 'C:\\xampp2\\php\\php.exe';
$fc5 = dirname(__DIR__, 2);
$profcRoot = dirname($fc5);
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

$list = shell_exec(escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1');
assertTrue(is_string($list) && stripos($list, 'bot') !== false, 'bot registered');
assertTrue(is_string($list) && stripos($list, 'startengine') !== false, 'startengine registered');

$botHelp = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' bot -d persian 2>&1'
);
assertTrue(is_string($botHelp), 'bot help executed');
assertTrue(stripos((string)$botHelp, 'bot create') !== false, 'bot help mentions actions');

$startHelp = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' startengine -d persian 2>&1'
);
assertTrue(is_string($startHelp), 'startengine help executed');
assertTrue(stripos((string)$startHelp, 'matchenginefar launch') !== false, 'startengine points to launch flow');

$invalidEngine = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' startengine 999999999 -d persian 2>&1'
);
assertTrue(is_string($invalidEngine), 'startengine invalid match executed');
assertTrue(
    stripos((string)$invalidEngine, 'not found') !== false
        || stripos((string)$invalidEngine, 'skipped') !== false
        || stripos((string)$invalidEngine, 'failed') !== false,
    'startengine handles missing match'
);

assertTrue(
    (new \ReflectionClass(\App\Service\BotService::class))->hasMethod('creator'),
    'BotService::creator exists'
);
assertTrue(
    (new \ReflectionClass(\App\Service\MatchEngineService::class))->hasMethod('runLaunch'),
    'MatchEngineService::runLaunch exists'
);

foreach ([
    'CronJob6-startengine.bat' => 'startengine',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

$app = new Application($fc5 . '/config');
$app->bootstrap();

echo $failures === 0
    ? "\nPhase H bot/startengine command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
