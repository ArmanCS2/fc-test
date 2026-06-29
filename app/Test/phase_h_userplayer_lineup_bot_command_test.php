<?php
/**
 * Phase H — userplayer lineup fix + bot weaken cron (fc5).
 * Does NOT run full cron on prod DB (lineup fixer mutates teams).
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_userplayer_lineup_bot_command_test.php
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
assertTrue(stripos((string)$help, 'lessThanOrMoreThanElevenPlayer') !== false, 'help mentions lessThanOrMoreThanElevenPlayer');
assertTrue(stripos((string)$help, 'makeBotUserplayerWeak') !== false, 'help mentions makeBotUserplayerWeak');
assertTrue(stripos((string)$help, 'fixLineups') !== false, 'help mentions fixLineups');

$tableReflection = new \ReflectionClass(\App\Model\Table\UserPlayersTable::class);
assertTrue($tableReflection->hasMethod('createUserplayer'), 'createUserplayer exists');
assertTrue($tableReflection->hasMethod('lessThanOrMoreThanElevenPlayer'), 'lessThanOrMoreThanElevenPlayer exists');
assertTrue($tableReflection->hasMethod('makeBotUserplayerWeak'), 'makeBotUserplayerWeak exists');
assertTrue($tableReflection->hasMethod('fixLineups'), 'fixLineups exists');
assertTrue(
    (new \ReflectionClass(\App\Service\MatchEngineService::class))->hasMethod('runLaunch'),
    'MatchEngineService::runLaunch exists'
);

foreach ([
    'CronJob12- lessThanOrMoreThanElevenPlayer.bat' => 'lessThanOrMoreThanElevenPlayer',
    'CronJob13- makeBotUserplayerWeak.bat' => 'makeBotUserplayerWeak',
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

$botTeam = TableRegistry::getTableLocator()->get('Teams')->find()
    ->select(['Teams.id'])
    ->contain(['Users'])
    ->where(['Users.group_id' => 6])
    ->enableHydration(false)
    ->first();

try {
    $conn->begin();

    if ($botTeam) {
        $botPlayer = $userPlayersTable->newEntity([
            'team_id'    => (int)$botTeam['id'],
            'name'       => 'test_bot_weak_' . time(),
            'accuracy'   => 50,
            'location'   => 'out',
            'position'   => 'MID',
            'age'        => 22,
            'talent'     => 5,
            'cond'       => 100,
            'form'       => 3,
            'confidence' => 50,
            'isretired'  => 0,
            'suspended'  => 0,
            'injury'     => 0,
        ]);
        assertTrue((bool)$userPlayersTable->save($botPlayer), 'bot fixture saved');
        $botPlayerId = (int)$botPlayer->get('id');

        $weakened = $userPlayersTable->makeBotUserplayerWeak(1000);
        assertTrue($weakened >= 1, 'makeBotUserplayerWeak updates bot players');

        $afterWeak = $userPlayersTable->find()
            ->select(['accuracy'])
            ->where(['id' => $botPlayerId])
            ->enableHydration(false)
            ->first();
        assertTrue($afterWeak && (int)$afterWeak['accuracy'] <= 35, 'bot player accuracy reduced');
    } else {
        echo "[SKIP] no bot team for weaken test\n";
    }

    $pickMethod = new \ReflectionMethod($userPlayersTable, 'pickEmergencyLineup');
    $pickMethod->setAccessible(true);
    $picked = $pickMethod->invoke(
        $userPlayersTable,
        [
            ['id' => 1, 'position' => 'GK'],
            ['id' => 2, 'position' => 'DEF'],
            ['id' => 3, 'position' => 'MID'],
        ],
        ['GK', 'DEF', 'MID']
    );
    assertTrue(count($picked) === 3, 'pickEmergencyLineup fills slots by position');

    $newId = $userPlayersTable->createUserplayer((int)($botTeam['id'] ?? 1), 'ATT', 30, 70);
    assertTrue($newId > 0, 'createUserplayer returns new id');

    if ($botTeam) {
        $brokenTeamId = (int)$botTeam['id'];
        $userPlayersTable->updateAll(
            ['location' => 'out', 'placex' => 0, 'placey' => 0, 'iscaptain' => 0],
            ['team_id' => $brokenTeamId, 'isretired' => 0]
        );

        $fixturePlayers = [];
        $slots = [
            ['GK', 1, 3],
            ['DEF', 2, 2],
            ['DEF', 2, 4],
            ['DEF', 3, 1],
            ['DEF', 3, 5],
            ['MID', 5, 2],
            ['MID', 5, 4],
            ['MID', 6, 1],
            ['MID', 6, 5],
            ['ATT', 8, 2],
            ['ATT', 8, 4],
        ];
        foreach ($slots as $index => [$position, $placeX, $placeY]) {
            $entity = $userPlayersTable->newEntity([
                'team_id'    => $brokenTeamId,
                'name'       => 'fix_lineup_' . $index . '_' . time(),
                'position'   => $position,
                'location'   => 'in',
                'placex'     => $placeX,
                'placey'     => $placeY,
                'age'        => 22,
                'talent'     => 5,
                'cond'       => 100,
                'form'       => 3,
                'confidence' => 50,
                'isretired'  => 0,
                'suspended'  => 0,
                'injury'     => 0,
            ]);
            assertTrue((bool)$userPlayersTable->save($entity, ['checkRules' => false]), 'fixLineups fixture player saved');
            $fixturePlayers[] = (int)$entity->get('id');
        }

        $report = $userPlayersTable->fixLineups($brokenTeamId);
        assertTrue($report['skipped'] >= 1, 'valid lineup team is skipped by fixLineups');

        $userPlayersTable->updateAll(
            ['location' => 'out', 'placex' => 0, 'placey' => 0],
            ['id IN' => $fixturePlayers]
        );
        $userPlayersTable->updateAll(
            ['location' => 'in', 'placex' => 99, 'placey' => 99, 'iscaptain' => 0],
            ['id' => $fixturePlayers[0]]
        );

        $brokenReport = $userPlayersTable->fixLineups($brokenTeamId);
        assertTrue($brokenReport['fixed'] >= 1, 'fixLineups repairs broken lineup');

        $inCount = (int)$userPlayersTable->find()
            ->where(['team_id' => $brokenTeamId, 'location' => 'in', 'isretired' => 0])
            ->count();
        assertTrue($inCount === 11, 'fixLineups leaves exactly 11 starters');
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
    ? "\nPhase H lineup/bot command tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
