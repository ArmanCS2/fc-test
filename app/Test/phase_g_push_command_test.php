<?php
/**
 * Phase G — push cron + services (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_g_push_command_test.php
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
assertTrue(is_string($list) && stripos($list, 'push') !== false, 'push command registered');

foreach ([
    \App\Service\FcmService::class,
    \App\Service\OneSignalService::class,
    \App\Service\PushNotificationService::class,
] as $class) {
    assertTrue(class_exists($class), $class . ' exists');
}

$tableReflection = new \ReflectionClass(\App\Model\Table\UserNotificationsTable::class);
assertTrue($tableReflection->hasMethod('pusher'), 'UserNotificationsTable::pusher exists');

$batPath = $profcRoot . '\\TaskScheduler\\CronJob23-push.bat';
assertTrue(is_file($batPath), 'CronJob23-push.bat exists');
$bat = (string)file_get_contents($batPath);
assertTrue(stripos($bat, 'bin\\cake.php push') !== false, 'CronJob23 runs fc5 push');

$app = new Application($fc5 . '/config');
$app->bootstrap();

$pushConfig = \Cake\Core\Configure::read('Push');
assertTrue(is_array($pushConfig) && !empty($pushConfig['OneSignal']['appId']), 'Push.OneSignal configured');

$table = \Cake\ORM\TableRegistry::getTableLocator()->get('UserNotifications');
assertTrue(method_exists($table, 'pusher'), 'pusher method callable on table');

echo $failures === 0
    ? "\nPhase G push command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
