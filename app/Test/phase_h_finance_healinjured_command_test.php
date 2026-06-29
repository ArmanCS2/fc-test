<?php
/**
 * Phase H — finance + heal injured cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_finance_healinjured_command_test.php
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

$financeCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' finance -d persian 2>&1';
$financeOut = shell_exec($financeCmd);
assertTrue(is_string($financeOut), 'finance command executed');
assertTrue(stripos((string)$financeOut, 'financeRemover removed=') !== false, 'finance output valid');

$healCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' userplayer healInjured -d persian 2>&1';
$healOut = shell_exec($healCmd);
assertTrue(is_string($healOut), 'userplayer healInjured executed');
assertTrue(stripos((string)$healOut, 'healInjured healed=') !== false, 'healInjured output valid');

$healinjuredCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' healinjured -d persian 2>&1';
$healinjuredOut = shell_exec($healinjuredCmd);
assertTrue(is_string($healinjuredOut), 'healinjured command executed');
assertTrue(stripos((string)$healinjuredOut, 'healInjured healed=') !== false, 'healinjured output valid');

$list = shell_exec(escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1');
assertTrue(is_string($list) && stripos($list, 'finance') !== false, 'finance registered in cake CLI');
assertTrue(is_string($list) && stripos($list, 'healinjured') !== false, 'healinjured registered in cake CLI');
assertTrue(is_string($list) && stripos($list, 'userplayer') !== false, 'userplayer registered in cake CLI');

foreach ([
    'CronJob19- finance.bat' => 'finance',
    'CronJob2 -  healInjured .bat' => 'healInjured',
] as $file => $needle) {
    $path = $profcRoot . '\\TaskScheduler\\' . $file;
    assertTrue(is_file($path), "{$file} exists");
    $content = (string)file_get_contents($path);
    assertTrue(stripos($content, 'bin\\cake.php') !== false, "{$file} uses fc5 bin\\cake.php");
    assertTrue(stripos($content, $needle) !== false, "{$file} runs {$needle}");
}

$app = new Application($fc5 . '/config');
$app->bootstrap();

$financesTable = TableRegistry::getTableLocator()->get('Finances');
$userPlayersTable = TableRegistry::getTableLocator()->get('UserPlayers');
$conn = $financesTable->getConnection();

try {
    $conn->begin();

    $oldFinance = $financesTable->newEntity([
        'user_id' => 1,
        'time'    => time() - 31 * 24 * 3600,
        'type'    => 'test',
        'amount'  => 1,
        'balance' => 0,
    ]);
    if ($financesTable->save($oldFinance)) {
        $removed = $financesTable->financeRemover(100);
        assertTrue($removed >= 1, 'financeRemover deletes rows older than 30 days');
    } else {
        echo "[SKIP] finance fixture save failed (schema may differ)\n";
    }

    $team = TableRegistry::getTableLocator()->get('Teams')->find()
        ->select(['id'])
        ->enableHydration(false)
        ->first();
    if ($team) {
        $injured = $userPlayersTable->newEntity([
            'team_id'        => (int)$team['id'],
            'name'           => 'test_injured_' . time(),
            'injury'         => 1,
            'endinjurytime'  => time() - 60,
            'location'       => 'out',
            'position'       => 'MID',
            'age'            => 20,
            'talent'         => 5,
            'cond'           => 100,
            'form'           => 3,
            'confidence'     => 50,
            'isretired'      => 0,
            'suspended'      => 0,
        ]);
        if ($userPlayersTable->save($injured)) {
            $healed = $userPlayersTable->healInjured();
            assertTrue($healed >= 1, 'healInjured clears expired injuries');
            $check = $userPlayersTable->find()
                ->select(['injury', 'endinjurytime'])
                ->where(['id' => (int)$injured->get('id')])
                ->enableHydration(false)
                ->first();
            assertTrue(
                $check && (int)$check['injury'] === 0 && (int)$check['endinjurytime'] === 0,
                'healed player injury fields reset'
            );
        } else {
            echo "[SKIP] userplayer fixture save failed\n";
        }
    } else {
        echo "[SKIP] no team row for heal test\n";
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
    ? "\nPhase H finance + healinjured command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
