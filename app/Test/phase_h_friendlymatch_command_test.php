<?php
/**
 * Phase H — friendlymatch command smoke (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_friendlymatch_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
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

$cmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' friendlymatch -d persian 2>&1';
$output = shell_exec($cmd);
assertTrue(is_string($output), 'friendlymatch command executed');
assertTrue(
    stripos((string)$output, 'Removed') !== false
    && stripos((string)$output, 'stale friendly match') !== false,
    'friendlymatch output looks valid'
);

$listCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1';
$list = shell_exec($listCmd);
assertTrue(is_string($list) && stripos($list, 'friendlymatch') !== false, 'friendlymatch registered in cake CLI');

$app = new Application($fc5 . '/config');
$app->bootstrap();

$cutoff = time() - 7 * 24 * 3600 - 3600;
$fmTable = TableRegistry::getTableLocator()->get('FriendlyMatches');
$conn = $fmTable->getConnection();

try {
    $conn->begin();
    $entity = $fmTable->newEntity([
        'from_team_id' => 1,
        'to_team_id'   => 2,
        'time'         => $cutoff,
        'state'        => 'pending',
    ]);
    assertTrue((bool)$fmTable->save($entity), 'fixture pending request saved');

    $removed = $fmTable->removeFriendlyMatchRequest('pending', time() - 7 * 24 * 3600, 100);
    assertTrue($removed >= 1, 'removeFriendlyMatchRequest removes old pending rows');

    $conn->rollback();
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo "[FAIL] transactional remove test: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H friendlymatch command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
