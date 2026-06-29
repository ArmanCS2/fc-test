<?php
/**
 * Phase H — transfer auction cron (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_transfer_command_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\TransferAuctionService;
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

foreach (['applyAuction', 'createAuction'] as $action) {
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
        . ' transfer ' . $action . ' -d persian 2>&1';
    $output = shell_exec($cmd);
    assertTrue(is_string($output), "transfer {$action} executed");
    assertTrue(stripos((string)$output, $action) !== false, "transfer {$action} output valid");
}

$list = shell_exec(escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1');
assertTrue(is_string($list) && stripos($list, 'transfer') !== false, 'transfer registered in cake CLI');

$app = new Application($fc5 . '/config');
$app->bootstrap();

$service = new TransferAuctionService();
$transfersTable = TableRegistry::getTableLocator()->get('Transfers');
$bidsTable = TableRegistry::getTableLocator()->get('UserBids');
$playersCatalog = TableRegistry::getTableLocator()->get('Players');
$conn = $transfersTable->getConnection();

$player = $playersCatalog->find()->select(['id'])->enableHydration(false)->first();
if (!$player) {
    echo "[FAIL] no catalog player for auction winner test\n";
    exit(1);
}

try {
    $conn->begin();
    $past = time() - 60;
    $entity = $transfersTable->newEntity([
        'player_id'       => (int)$player['id'],
        'type'            => 'auction',
        'mindivision'     => 1,
        'maxdivision'     => 1,
        'mincoin'         => 10000,
        'mindiamond'      => 1,
        'starttime'       => $past - 3600,
        'endtime'         => $past,
        'extratime'       => $past,
        'state'           => 0,
        'registered_user' => 1,
    ]);
    assertTrue((bool)$transfersTable->save($entity), 'fixture auction saved');
    $transferId = (int)$entity->get('id');

    $team = TableRegistry::getTableLocator()->get('Teams')->find()
        ->select(['id', 'user_id'])
        ->where(['user_id IS NOT' => null])
        ->enableHydration(false)
        ->first();
    assertTrue($team !== null, 'team row found for bid');

    $bidsTable->save($bidsTable->newEntity([
        'transfer_id' => $transferId,
        'user_id'     => (int)$team['user_id'],
        'coin'        => 20000,
        'diamond'     => 2,
        'time'        => time(),
    ]));

    $service->whoIsAuctionWinner($transferId);

    $after = $transfersTable->find()
        ->select(['state'])
        ->where(['id' => $transferId])
        ->enableHydration(false)
        ->first();
    assertTrue((int)($after['state'] ?? 0) === 2, 'auction state closed after winner');

    $conn->rollback();
} catch (Throwable $e) {
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    echo "[FAIL] whoIsAuctionWinner transactional test: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H transfer command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
