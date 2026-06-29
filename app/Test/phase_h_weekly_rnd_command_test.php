<?php
/**
 * Phase H — weeklywinnersfar + rndpoint cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_weekly_rnd_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;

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
assertTrue(is_string($list) && stripos($list, 'weeklywinnersfar') !== false, 'weeklywinnersfar registered');
assertTrue(is_string($list) && stripos($list, 'rndpoint') !== false, 'rndpoint registered');

$tableReflection = new \ReflectionClass(\App\Model\Table\UsersTable::class);
assertTrue($tableReflection->hasMethod('weeklyWinners'), 'UsersTable::weeklyWinners exists');
$buildingsReflection = new \ReflectionClass(\App\Model\Table\UserBuildingsTable::class);
assertTrue($buildingsReflection->hasMethod('giveRndPoint'), 'UserBuildingsTable::giveRndPoint exists');

foreach ([
    'CronJob8- weeklywinnersfar.bat' => 'weeklywinnersfar',
    'CronJob9- rndpoint.bat' => 'rndpoint',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

$app = new Application($fc5 . '/config');
$app->bootstrap();

$usersTable = TableRegistry::getTableLocator()->get('Users');
$buildingsTable = TableRegistry::getTableLocator()->get('UserBuildings');
$conn = $usersTable->getConnection();

try {
    $conn->begin();

    $topUser = $usersTable->find()->select(['id'])->enableHydration(false)->first();
    if ($topUser) {
        $userId = (int)$topUser['id'];
        $beforeDiamond = (int)($usersTable->find()->select(['diamond'])->where(['id' => $userId])->enableHydration(false)->first()['diamond'] ?? 0);
        $usersTable->updateAll(['weeklyscore' => 9999], ['id' => $userId]);
        $rewarded = $usersTable->weeklyWinners();
        assertTrue($rewarded >= 1, 'weeklyWinners rewards top scorers');
        $afterWeekly = $usersTable->find()
            ->select(['weeklyscore', 'diamond'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();
        assertTrue($afterWeekly && (int)$afterWeekly['weeklyscore'] === 0, 'weeklyscore reset after weeklyWinners');
        assertTrue((int)$afterWeekly['diamond'] > $beforeDiamond, 'winner received diamond reward');
    } else {
        echo "[SKIP] no user for weeklyWinners test\n";
    }

    $rnd = TableRegistry::getTableLocator()->get('Rnds')->find()->select(['id', 'generate_per_day'])->enableHydration(false)->first();
    $ub = $buildingsTable->find()->select(['id', 'user_id', 'rnd_id'])->enableHydration(false)->first();
    if ($rnd && $ub && (int)$rnd['generate_per_day'] > 0) {
        $targetUserId = (int)$ub['user_id'];
        $beforeRnd = (int)($usersTable->find()->select(['rndpoints'])->where(['id' => $targetUserId])->enableHydration(false)->first()['rndpoints'] ?? 0);
        $buildingsTable->updateAll(['rnd_id' => (int)$rnd['id']], ['id' => (int)$ub['id']]);
        $processed = $buildingsTable->giveRndPoint(0, 100);
        assertTrue($processed >= 1, 'giveRndPoint credits rnd building owners');
        $afterRnd = (int)($usersTable->find()->select(['rndpoints'])->where(['id' => $targetUserId])->enableHydration(false)->first()['rndpoints'] ?? 0);
        assertTrue($afterRnd > $beforeRnd, 'rndpoints increased');
    } else {
        echo "[SKIP] no rnd building fixture\n";
    }

    $conn->rollback();
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo "[FAIL] transactional tests: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H weekly/rnd command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
