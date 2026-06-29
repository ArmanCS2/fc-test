<?php
/**
 * Phase H — userplayer ageChecker + sellPlayerTimeCheck cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_userplayer_age_sell_command_test.php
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

$help = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' userplayer -d persian 2>&1'
);
assertTrue(is_string($help), 'userplayer help executed');
assertTrue(stripos((string)$help, 'ageChecker') !== false, 'help mentions ageChecker');
assertTrue(stripos((string)$help, 'sellPlayerTimeCheck') !== false, 'help mentions sellPlayerTimeCheck');

$sellCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' userplayer sellPlayerTimeCheck -d persian 2>&1';
$sellOut = shell_exec($sellCmd);
assertTrue(is_string($sellOut), 'sellPlayerTimeCheck executed');
assertTrue(stripos((string)$sellOut, 'sellPlayerTimeCheck updated=') !== false, 'sellPlayerTimeCheck output valid');

$ageCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' userplayer ageChecker -d persian 2>&1';
$ageOut = shell_exec($ageCmd);
assertTrue(is_string($ageOut), 'ageChecker executed');
assertTrue(
    stripos((string)$ageOut, 'ageChecker notified=') !== false
        && stripos((string)$ageOut, 'oldPlayerToYoung=') !== false,
    'ageChecker output valid'
);

foreach ([
    'CronJob14- sellPlayerTimeCheck.bat' => 'sellPlayerTimeCheck',
    'CronJob16-  ageChecker.bat' => 'ageChecker',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

$app = new Application($fc5 . '/config');
$app->bootstrap();

$userPlayersTable = TableRegistry::getTableLocator()->get('UserPlayers');
$conn = $userPlayersTable->getConnection();
$team = TableRegistry::getTableLocator()->get('Teams')->find()
    ->select(['Teams.id', 'Users.id', 'Users.group_id'])
    ->contain(['Users'])
    ->where(['Users.group_id !=' => 6])
    ->enableHydration(false)
    ->first();

if (!$team) {
    echo "[SKIP] no non-bot team for transactional tests\n";
    echo $failures === 0 ? "\nPhase H age/sell tests passed (smoke only).\n" : "\n{$failures} test(s) failed.\n";
    exit($failures === 0 ? 0 : 1);
}

try {
    $conn->begin();
    $teamId = (int)$team['id'];
    $userId = (int)($team['user']['id'] ?? $team['Users']['id'] ?? 0);

    $sellEntity = $userPlayersTable->newEntity([
        'team_id'    => $teamId,
        'name'       => 'test_sell_' . time(),
        'state'      => 2,
        'time'       => time() - 120,
        'location'   => 'out',
        'position'   => 'MID',
        'age'        => 25,
        'talent'     => 5,
        'cond'       => 100,
        'form'       => 3,
        'confidence' => 50,
        'isretired'  => 0,
        'suspended'  => 0,
        'injury'     => 0,
    ]);
    assertTrue((bool)$userPlayersTable->save($sellEntity), 'sell fixture saved');
    $sellId = (int)$sellEntity->get('id');

    $updated = $userPlayersTable->sellPlayerTimeCheck();
    assertTrue($updated >= 1, 'sellPlayerTimeCheck updates expired listings');

    $afterSell = $userPlayersTable->find()
        ->select(['state', 'time'])
        ->where(['id' => $sellId])
        ->enableHydration(false)
        ->first();
    assertTrue(
        $afterSell && (int)$afterSell['state'] === 1 && (int)$afterSell['time'] === 0,
        'expired sell listing reset to state=1'
    );

    $ageEntity = $userPlayersTable->newEntity([
        'team_id'    => $teamId,
        'name'       => 'test_age_' . time(),
        'age'        => 37,
        'agechecker' => 0,
        'state'      => 1,
        'location'   => 'out',
        'position'   => 'DEF',
        'talent'     => 5,
        'cond'       => 100,
        'form'       => 3,
        'confidence' => 50,
        'isretired'  => 0,
        'suspended'  => 0,
        'injury'     => 0,
    ]);
    assertTrue((bool)$userPlayersTable->save($ageEntity), 'age fixture saved');
    $ageId = (int)$ageEntity->get('id');

    $notified = $userPlayersTable->ageChecker(10);
    assertTrue($notified >= 1, 'ageChecker notifies for age > 36');

    $afterAge = $userPlayersTable->find()
        ->select(['agechecker'])
        ->where(['id' => $ageId])
        ->enableHydration(false)
        ->first();
    assertTrue($afterAge && (int)$afterAge['agechecker'] === 1, 'agechecker flag set');

    $notif = TableRegistry::getTableLocator()->get('UserNotifications')->find()
        ->where(['user_id' => $userId, 'userplayer_id' => $ageId, 'event' => 'age'])
        ->count();
    assertTrue($notif >= 1, 'age notification saved');

    $conn->rollback();
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo "[FAIL] transactional tests: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H age/sell command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
