<?php
/**
 * Verify PascalCase association aliases (internal ORM only; API keys unchanged).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\association_alias_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;

$fc5Root = dirname(__DIR__, 2);
(new Application($fc5Root . '/config'))->bootstrap();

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

$leagues = TableRegistry::getTableLocator()->get('Leagues');
$leagueAssocs = $leagues->associations()->keys();
assertTrue(in_array('LeagueTables', $leagueAssocs, true), 'Leagues has LeagueTables association');
assertTrue(in_array('UserRankings', $leagueAssocs, true), 'Leagues has UserRankings association');
assertTrue(!in_array('Leaguetables', $leagueAssocs, true), 'no legacy Leaguetables alias');

$awards = TableRegistry::getTableLocator()->get('Awards');
$awardAssocs = $awards->associations()->keys();
assertTrue(in_array('AwardGifts', $awardAssocs, true), 'Awards has AwardGifts association');

$award = $awards->getAwardById(1);
assertTrue(array_key_exists('Award', $award), 'getAwardById returns Award key');
assertTrue(array_key_exists('Awardgift', $award), 'getAwardById returns Awardgift key (legacy JSON)');

$questGivers = TableRegistry::getTableLocator()->get('QuestGivers');
assertTrue(in_array('Quests', $questGivers->associations()->keys(), true), 'QuestGivers has Quests association');

$trainers = TableRegistry::getTableLocator()->get('BodybuildingTrainers');
assertTrue(in_array('UserStaffs', $trainers->associations()->keys(), true), 'BodybuildingTrainers has UserStaffs');

$anim = TableRegistry::getTableLocator()->get('EventAnimPlayers');
assertTrue(in_array('EventPlayers', $anim->associations()->keys(), true), 'EventAnimPlayers has EventPlayers');

echo $failures === 0 ? "\nAll association alias tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
