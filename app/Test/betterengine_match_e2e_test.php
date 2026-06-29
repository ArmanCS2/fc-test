<?php
/**
 * betterEngine end-to-end: create friendly match, run engine, verify output.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\betterengine_match_e2e_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\MatchEngineService;
use Cake\ORM\TableRegistry;

$fc5Root = dirname(__DIR__, 2);
$app = new Application($fc5Root . '/config');
$app->bootstrap();
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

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

function ensureTeamStrategy(int $teamId): void
{
    $table = TableRegistry::getTableLocator()->get('TeamStrategies');
    if ($table->exists(['team_id' => $teamId])) {
        return;
    }
    $entity = $table->newEntity([
        'team_id'   => $teamId,
        'strategy'  => 'default',
        'pressing'  => 14,
        'plsupport' => 15,
        'suprange'  => 16,
        'defline'   => 17,
        'attdef'    => 5,
    ]);
    $table->saveOrFail($entity, ['checkRules' => false]);
}

/**
 * @return array{0: int, 1: int}|null
 */
function pickTwoTeams(): ?array
{
    $conn = TableRegistry::getTableLocator()->get('UserPlayers')->getConnection();
    $rows = $conn->execute(
        'SELECT team_id, COUNT(*) AS c
         FROM user_players
         WHERE isretired = 0 AND location = :loc
         GROUP BY team_id
         HAVING c >= 11
         ORDER BY c DESC
         LIMIT 30',
        ['loc' => 'in']
    )->fetchAll('assoc');

    $picked = [];
    foreach ($rows as $row) {
        $teamId = (int)$row['team_id'];
        if ($teamId <= 0) {
            continue;
        }
        ensureTeamStrategy($teamId);
        $picked[] = $teamId;
        if (count($picked) === 2) {
            break;
        }
    }

    return count($picked) === 2 ? [$picked[0], $picked[1]] : null;
}

function cleanupEngineTest(int $matchId, int $season, string $matchType): void
{
    $locator = TableRegistry::getTableLocator();
    $locator->get('MatchEvents')->deleteAll(['match_id' => $matchId]);
    $locator->get('MatchSubstitutes')->deleteAll(['match_id' => $matchId]);
    $locator->get('MatchStops')->deleteAll(['match_id' => $matchId]);
    $locator->get('UserPlayerAfterMatchConditions')->deleteAll(['match_id' => $matchId]);
    $locator->get('MatchTeamStrategies')->deleteAll(['match_id' => $matchId]);
    $locator->get('Matches')->deleteAll(['id' => $matchId]);

    $replayPath = WWW_ROOT . 'files' . DS . 'matches' . DS . $season . DS . $matchType . DS . $matchId;
    if (is_file($replayPath)) {
        @unlink($replayPath);
    }
}

$teams = pickTwoTeams();
if ($teams === null) {
    echo "[FAIL] need two teams with at least 11 starters (location=in)\n";
    exit(1);
}

[$homeTeamId, $awayTeamId] = $teams;
echo "Using teams home={$homeTeamId} away={$awayTeamId}\n";

$userPlayers = TableRegistry::getTableLocator()->get('UserPlayers');
$userPlayers->fixLineups($homeTeamId);
$userPlayers->fixLineups($awayTeamId);

$settings = TableRegistry::getTableLocator()->get('Settings');
$season = (int)($settings->getSetting('season') ?? 1);
$matchesTable = TableRegistry::getTableLocator()->get('Matches');

$matchId = (int)($matchesTable->createNewMatch([
    'home_team_id' => $homeTeamId,
    'away_team_id' => $awayTeamId,
    'season'       => $season,
    'matchType'    => 'friendly',
    'matchTime'    => time() - 120,
    'state'        => 0,
    'weather'      => 'sunny',
]) ?? 0);

if ($matchId <= 0) {
    echo "[FAIL] could not create test match\n";
    exit(1);
}

echo "Created friendly match id={$matchId}\n";

try {
    $loader = new \App\Service\MatchEngineLoaderService();
    $payload = $loader->loadForEngine($matchId);
    assertTrue($payload !== null && !empty($payload['Home']['Userplayer']), 'engine payload loads with home players');
    assertTrue(!empty($payload['Away']['Userplayer']), 'engine payload loads with away players');
    assertTrue(isset($payload['Home']['Teamstrategy']['attdef']), 'home team strategy present');

    $ok = (new MatchEngineService())->runLaunch($matchId);
    assertTrue($ok, 'MatchEngineService::runLaunch returns true');

    $matchAfter = $matchesTable->find()
        ->where(['id' => $matchId])
        ->enableHydration(false)
        ->first();

    assertTrue((int)($matchAfter['state'] ?? -1) === 1, 'match state becomes 1 (played)');
    assertTrue(
        $matchAfter['goalshome'] !== null && $matchAfter['goalsaway'] !== null,
        'goals home/away are set'
    );

    $eventCount = (int)TableRegistry::getTableLocator()->get('MatchEvents')->find()
        ->where(['match_id' => $matchId])
        ->count();
    assertTrue($eventCount > 0, 'match events saved (count > 0)');

    $replayPath = WWW_ROOT . 'files' . DS . 'matches' . DS . $season . DS . 'friendly' . DS . $matchId;
    assertTrue(is_file($replayPath), 'replay JSON file written');

    $replayJson = json_decode((string)file_get_contents($replayPath), true);
    assertTrue(is_array($replayJson) && !empty($replayJson['events']), 'replay JSON has events array');

    echo sprintf(
        "[OK] result %d : %d | events=%d | replay=%s\n",
        (int)$matchAfter['goalshome'],
        (int)$matchAfter['goalsaway'],
        $eventCount,
        $replayPath
    );
} catch (Throwable $e) {
    $failures++;
    echo '[FAIL] engine exception: ' . $e->getMessage() . "\n";
} finally {
    cleanupEngineTest($matchId, $season, 'friendly');
    echo "Cleaned up test match {$matchId}\n";
}

echo $failures === 0
    ? "\nbetterEngine match e2e test passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
