<?php
/**
 * Phase H — sponsor + managmentincome cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_sponsor_managment_command_test.php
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
assertTrue(is_string($list) && stripos($list, 'sponsor') !== false, 'sponsor registered');
assertTrue(is_string($list) && stripos($list, 'managmentincome') !== false, 'managmentincome registered');

assertTrue(
    (new \ReflectionClass(\App\Model\Table\UserSponsorsTable::class))->hasMethod('giveSponsorReward'),
    'giveSponsorReward exists'
);
assertTrue(
    (new \ReflectionClass(\App\Model\Table\UserBuildingsTable::class))->hasMethod('managmentIncome'),
    'managmentIncome exists'
);

foreach ([
    'CronJob10- sponsor.bat' => 'sponsor',
    'CronJob11- managmentincome.bat' => 'managmentincome',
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
$sponsorsTable = TableRegistry::getTableLocator()->get('UserSponsors');
$buildingsTable = TableRegistry::getTableLocator()->get('UserBuildings');
$conn = $usersTable->getConnection();

try {
    $conn->begin();

    $user = $usersTable->find()->select(['id', 'diamond', 'coin'])->enableHydration(false)->first();
    if ($user) {
        $userId = (int)$user['id'];
        $beforeDiamond = (int)$user['diamond'];

        $existing = $sponsorsTable->find()->where(['user_id' => $userId])->first();
        if ($existing) {
            $sponsorsTable->updateAll([
                'sponsor_id' => 1,
                'expiretime' => time() + 86400,
            ], ['user_id' => $userId]);
        } else {
            $entity = $sponsorsTable->newEntity([
                'user_id'    => $userId,
                'sponsor_id' => 1,
                'expiretime' => time() + 86400,
            ]);
            $sponsorsTable->save($entity, ['checkRules' => false]);
        }

        $rewarded = $sponsorsTable->giveSponsorReward();
        assertTrue($rewarded >= 1, 'giveSponsorReward credits active sponsors');
        $afterDiamond = (int)($usersTable->find()->select(['diamond'])->where(['id' => $userId])->enableHydration(false)->first()['diamond'] ?? 0);
        assertTrue($afterDiamond > $beforeDiamond, 'sponsor diamond reward applied');
    } else {
        echo "[SKIP] no user for sponsor test\n";
    }

    $manage = TableRegistry::getTableLocator()->get('ManageBuildings')->find()
        ->select(['id', 'produce_coin_per_day', 'level'])
        ->where(['produce_coin_per_day >' => 0])
        ->enableHydration(false)
        ->first();
    $ub = $buildingsTable->find()->select(['id', 'user_id'])->enableHydration(false)->first();

    if ($manage && $ub) {
        $targetUserId = (int)$ub['user_id'];
        $beforeCoin = (int)($usersTable->find()->select(['coin'])->where(['id' => $targetUserId])->enableHydration(false)->first()['coin'] ?? 0);
        $buildingsTable->updateAll(['managebuilding_id' => (int)$manage['id']], ['id' => (int)$ub['id']]);
        $processed = $buildingsTable->managmentIncome(0, 100);
        assertTrue($processed >= 1, 'managmentIncome credits building owners');
        $afterCoin = (int)($usersTable->find()->select(['coin'])->where(['id' => $targetUserId])->enableHydration(false)->first()['coin'] ?? 0);
        assertTrue($afterCoin > $beforeCoin, 'management income coin applied');
    } else {
        echo "[SKIP] no management building fixture\n";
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
    ? "\nPhase H sponsor/managment command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
