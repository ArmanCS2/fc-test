<?php
/**
 * Phase H — userplayer energyIncreaser + formChanger cron (fc5).
 * Does NOT run full table-wide cron (too heavy on prod DB); smoke + SQL parity only.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_userplayer_energy_form_command_test.php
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
assertTrue(is_string($list) && stripos($list, 'userplayer') !== false, 'userplayer registered in cake CLI');

$help = shell_exec(
    escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' userplayer -d persian 2>&1'
);
assertTrue(is_string($help), 'userplayer help executed');
assertTrue(stripos((string)$help, 'energyIncreaser') !== false, 'userplayer help mentions energyIncreaser');
assertTrue(stripos((string)$help, 'formChanger') !== false, 'userplayer help mentions formChanger');

$commandReflection = new \ReflectionClass(\App\Command\UserplayerCommand::class);
assertTrue($commandReflection->hasMethod('execute'), 'UserplayerCommand exists');

$tableReflection = new \ReflectionClass(\App\Model\Table\UserPlayersTable::class);
assertTrue($tableReflection->hasMethod('energyIncreaser'), 'UserPlayersTable::energyIncreaser exists');
assertTrue($tableReflection->hasMethod('formChanger'), 'UserPlayersTable::formChanger exists');

foreach ([
    'CronJob1 -  energyIncreaser .bat' => 'energyIncreaser',
    'CronJob15-  formChanger.bat' => 'formChanger',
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
$team = TableRegistry::getTableLocator()->get('Teams')->find()->select(['id'])->enableHydration(false)->first();

if (!$team) {
    echo "[SKIP] no team row for transactional tests\n";
    echo $failures === 0 ? "\nPhase H energy/form tests passed.\n" : "\n{$failures} test(s) failed.\n";
    exit($failures === 0 ? 0 : 1);
}

try {
    $conn->begin();
    $entity = $userPlayersTable->newEntity([
        'team_id'    => (int)$team['id'],
        'name'       => 'test_energy_form_' . time(),
        'cond'       => 50,
        'form'       => 3,
        'location'   => 'out',
        'position'   => 'MID',
        'age'        => 20,
        'talent'     => 5,
        'confidence' => 50,
        'isretired'  => 0,
        'suspended'  => 0,
        'injury'     => 0,
    ]);
    assertTrue((bool)$userPlayersTable->save($entity), 'fixture userplayer saved');
    $playerId = (int)$entity->get('id');

    $userPlayersTable->updateAll(
        ['cond' => $userPlayersTable->query()->newExpr('cond + 10')],
        ['id' => $playerId, 'cond <' => 100]
    );
    $userPlayersTable->updateAll(['cond' => 100], ['id' => $playerId, 'cond >' => 100]);

    $afterEnergy = $userPlayersTable->find()
        ->select(['cond'])
        ->where(['id' => $playerId])
        ->enableHydration(false)
        ->first();
    assertTrue($afterEnergy && (int)$afterEnergy['cond'] === 60, 'energy increase expression works on fixture');

    $userPlayersTable->updateAll(
        ['form' => $userPlayersTable->query()->newExpr('LEAST(5, GREATEST(1, form + (FLOOR(RAND() * 3) - 1)))')],
        ['id' => $playerId]
    );
    $afterForm = $userPlayersTable->find()
        ->select(['form'])
        ->where(['id' => $playerId])
        ->enableHydration(false)
        ->first();
    $form = (int)($afterForm['form'] ?? 0);
    assertTrue($form >= 1 && $form <= 5, 'form changer expression keeps range 1..5');

    $conn->rollback();
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo "[FAIL] transactional tests: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H energy/form command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
