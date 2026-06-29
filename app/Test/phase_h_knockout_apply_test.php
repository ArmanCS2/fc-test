<?php
/**
 * Phase H — knockout apply (fc5 MatchApplyService), transactional smoke.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_knockout_apply_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\MatchApplyService;
use Cake\ORM\TableRegistry;

$fc5Root = dirname(__DIR__, 2);
$app = new Application($fc5Root . '/config');
$app->bootstrap();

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

$matchId = 10225;
$childKoId = 619;
$parentKoId = 615;
$expectedWinner = 1437804;

$matchesTable = TableRegistry::getTableLocator()->get('Matches');
$knockoutsTable = TableRegistry::getTableLocator()->get('Knockouts');
$connection = $matchesTable->getConnection();

$matchBefore = $matchesTable->find()
    ->where(['id' => $matchId])
    ->enableHydration(false)
    ->first();
$parentBefore = $knockoutsTable->find()
    ->where(['id' => $parentKoId])
    ->enableHydration(false)
    ->first();

if (!$matchBefore || !$parentBefore) {
    echo "[FAIL] fixture match {$matchId} or parent knockout {$parentKoId} not found\n";
    exit(1);
}

$snapshot = [
    'match'  => $matchBefore,
    'parent' => $parentBefore,
];

try {
    $connection->begin();

    $matchesTable->updateAll([
        'state'        => 1,
        'matchtype'    => 'knockout',
        'league_id'    => 56,
        'season'       => 1,
        'goalshome'    => 2,
        'goalsaway'    => 1,
        'penaltieshome'=> 0,
        'penaltiesaway'=> 0,
        'applytime'    => time() - 60,
        'homespectator'=> 100,
        'awayspectator'=> 50,
    ], ['id' => $matchId]);

    $knockoutsTable->updateAll([
        'home_team_id' => null,
        'away_team_id' => null,
        'home_match_id'=> null,
        'away_match_id'=> null,
    ], ['id' => $parentKoId]);

    $matches = $matchesTable->findCompletedMatches(1, $matchId);
    assertTrue($matches !== [], 'findCompletedMatches returns knockout fixture');

    (new MatchApplyService())->applyMatchResult($matches[0]);

    $matchAfter = $matchesTable->find()
        ->select(['state'])
        ->where(['id' => $matchId])
        ->enableHydration(false)
        ->first();
    assertTrue((int)($matchAfter['state'] ?? 0) === 2, 'knockout match state becomes 2');

    $parentAfter = $knockoutsTable->find()
        ->select(['home_team_id', 'away_team_id', 'home_match_id', 'away_match_id'])
        ->where(['id' => $parentKoId])
        ->enableHydration(false)
        ->first();
    assertTrue(
        (int)($parentAfter['home_team_id'] ?? 0) === $expectedWinner,
        'parent knockout receives winner team on home_team_id'
    );

    $childAfter = $knockoutsTable->find()
        ->select(['id'])
        ->where(['id' => $childKoId])
        ->enableHydration(false)
        ->first();
    assertTrue($childAfter !== null, 'child knockout row still exists');

    $connection->rollback();

    $matchRestored = $matchesTable->find()
        ->select(['state', 'goalshome', 'goalsaway'])
        ->where(['id' => $matchId])
        ->enableHydration(false)
        ->first();
    assertTrue((int)$matchRestored['state'] === (int)$snapshot['match']['state'], 'fixture match rolled back');
} catch (Throwable $e) {
    if ($connection->inTransaction()) {
        $connection->rollback();
    }
    echo "[FAIL] exception: " . $e->getMessage() . "\n";
    $failures++;
}

echo $failures === 0
    ? "\nPhase H knockout apply test passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
