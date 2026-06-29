<?php
/**
 * Phase E — liveReport tutorial + DynamicLogo attach (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_e_live_report_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\DynamicLogoService;
use App\Service\MatchLiveReportService;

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

$staticDir = dirname(__DIR__, 2) . '/webroot/files/matches/staticTutorial';
assertTrue(is_file($staticDir . '/1'), 'staticTutorial replay file exists');
assertTrue(is_file($staticDir . '/cond'), 'staticTutorial cond file exists');

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$service = new MatchLiveReportService();
$reflection = new \ReflectionClass(DynamicLogoService::class);
assertTrue($reflection->hasMethod('getPlayerLogosByUserplayerIds'), 'DynamicLogoService::getPlayerLogosByUserplayerIds exists');

$sampleMatch = [
    'Match' => ['id' => 1],
    'Home'  => [
        'id' => 10,
        'User' => ['id' => 5, 'Userbuilding' => ['Userstadium' => ['id' => 1]]],
        'Userplayer' => [
            ['Userplayer' => ['id' => 101, 'name' => 'A']],
            ['Userplayer' => ['id' => 102, 'name' => 'B']],
        ],
    ],
    'Away' => [
        'id' => 20,
        'Userplayer' => [
            ['Userplayer' => ['id' => 201, 'name' => 'C']],
        ],
    ],
];

$reformed = $service->reFormMatchInfo($sampleMatch);
assertTrue(isset($reformed['homeUserPlayers'][0]['id']), 'reFormMatchInfo flattens home players');
assertTrue(count($service->extractUserplayerIds($reformed['homeUserPlayers'])) === 2, 'extractUserplayerIds works');

$logos = DynamicLogoService::getPlayerLogosByUserplayerIds([]);
assertTrue($logos === [], 'getPlayerLogosByUserplayerIds empty input');

$userPlayersTable = \Cake\ORM\TableRegistry::getTableLocator()->get('UserPlayers');
$teamsTable = \Cake\ORM\TableRegistry::getTableLocator()->get('Teams');
$conn = $userPlayersTable->getConnection();

$botTeam = $teamsTable->find()
    ->select(['Teams.id', 'Teams.user_id'])
    ->contain(['Users'])
    ->where(['Users.group_id' => 6])
    ->enableHydration(false)
    ->first();

try {
    $conn->begin();

    if ($botTeam) {
        $teamId = (int)$botTeam['id'];
        $userId = (int)($botTeam['user_id'] ?? $botTeam['user']['id'] ?? 1);
        $tutorial = $service->buildTutorialPayload($userId, $teamId);
        assertTrue(isset($tutorial['matchInfo']['events']), 'buildTutorialPayload returns events');
        assertTrue(isset($tutorial['condInfo']['Home']), 'buildTutorialPayload returns condInfo');

        $player = $userPlayersTable->newEntity([
            'team_id' => $teamId,
            'name' => 'logo_live_report_' . time(),
            'position' => 'MID',
            'location' => 'bench',
            'isretired' => 0,
        ]);
        assertTrue((bool)$userPlayersTable->save($player, ['checkRules' => false]), 'fixture player saved');
        $playerId = (int)$player->get('id');

        $logoMap = DynamicLogoService::getPlayerLogosByUserplayerIds([$playerId]);
        assertTrue(isset($logoMap[$playerId]['userplayer_id']), 'getPlayerLogosByUserplayerIds returns layout');
    } else {
        echo "[SKIP] no bot team for logo attach test\n";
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
    ? "\nPhase E liveReport tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
