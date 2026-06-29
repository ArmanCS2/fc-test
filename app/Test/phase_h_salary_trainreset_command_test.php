<?php
/**
 * Phase H — salarymaintanence + Trainedtimeresetfar cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_salary_trainreset_command_test.php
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
assertTrue(is_string($list) && stripos($list, 'salarymaintanence') !== false, 'salarymaintanence registered');
assertTrue(is_string($list) && stripos($list, 'trainedtimeresetfar') !== false, 'trainedtimeresetfar registered');

$trainOut = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' trainedtimeresetfar -d persian 2>&1'
);
assertTrue(is_string($trainOut), 'trainedtimeresetfar executed');
assertTrue(stripos((string)$trainOut, 'Hello, all trained time rested!') !== false, 'trainedtimeresetfar output valid');

foreach ([
    'CronJob4 - salarymaintanence.bat' => 'salarymaintanence fa',
    'CronJob7-trainedtimeresetfar.bat' => 'trainedtimeresetfar',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

$app = new Application($fc5 . '/config');
$app->bootstrap();

$teamsTable = TableRegistry::getTableLocator()->get('Teams');
$userPlayersTable = TableRegistry::getTableLocator()->get('UserPlayers');
$conn = $teamsTable->getConnection();
$team = $teamsTable->find()->select(['id'])->enableHydration(false)->first();

try {
    $conn->begin();

    if ($team) {
        $teamId = (int)$team['id'];
        $teamsTable->updateAll(['player_trained_time' => 12], ['id' => $teamId]);
        $teamsTable->resetTrainedTime();
        $afterTeam = $teamsTable->find()->select(['player_trained_time'])->where(['id' => $teamId])->enableHydration(false)->first();
        assertTrue($afterTeam && (int)$afterTeam['player_trained_time'] === 0, 'resetTrainedTime clears counter');
    } else {
        echo "[SKIP] no team for resetTrainedTime test\n";
    }

    $player = $userPlayersTable->find()->select(['id'])->enableHydration(false)->first();
    if ($player) {
        $playerId = (int)$player['id'];
        $userPlayersTable->updateAll(['istrained' => 1], ['id' => $playerId]);
        $userPlayersTable->resetTrainedUserplayer();
        $afterPlayer = $userPlayersTable->find()->select(['istrained'])->where(['id' => $playerId])->enableHydration(false)->first();
        assertTrue($afterPlayer && (int)$afterPlayer['istrained'] === 0, 'resetTrainedUserplayer clears flag');
    } else {
        echo "[SKIP] no userplayer for resetTrainedUserplayer test\n";
    }

    $teamWithUser = $teamsTable->find()
        ->select(['Teams.id', 'Users.id'])
        ->contain(['Users'])
        ->where(['Users.id IS NOT' => null])
        ->enableHydration(false)
        ->first();
    if ($teamWithUser) {
        $fixture = $userPlayersTable->newEntity([
            'team_id'     => (int)$teamWithUser['id'],
            'name'        => 'test_salary_' . time(),
            'salary'      => 100,
            'salary_time' => time() - 60,
            'location'    => 'out',
            'position'    => 'MID',
            'age'         => 22,
            'talent'      => 5,
            'cond'        => 100,
            'form'        => 3,
            'confidence'  => 50,
            'isretired'   => 0,
            'suspended'   => 0,
            'injury'      => 0,
        ]);
        if ($userPlayersTable->save($fixture)) {
            $fixtureId = (int)$fixture->get('id');
            $userPlayersTable->updateAll(
                ['salary_time' => time() + 86400],
                ['salary_time <=' => time(), 'id !=' => $fixtureId]
            );
            $userPlayersTable->updateAll(['salary_time' => time() - 60], ['id' => $fixtureId]);

            $paid = $userPlayersTable->payUserplayerSalary(10);
            assertTrue($paid >= 1, 'payUserplayerSalary processes due salaries');
            $afterSalary = $userPlayersTable->find()
                ->select(['salary_time'])
                ->where(['id' => $fixtureId])
                ->enableHydration(false)
                ->first();
            assertTrue($afterSalary && (int)$afterSalary['salary_time'] > time(), 'salary_time extended after pay');
        }
    } else {
        echo "[SKIP] no team/user for payUserplayerSalary test\n";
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
    ? "\nPhase H salary/trainreset command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
