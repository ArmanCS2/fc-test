<?php
/**
 * Audit fc5 Table + Entity coverage and naming standards.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\models_audit_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;
use Cake\Utility\Inflector;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$fc5Root = dirname(__DIR__, 2);
$tableDir = $fc5Root . '/src/Model/Table';
$entityDir = $fc5Root . '/src/Model/Entity';
$migrationsDir = $fc5Root . '/config/Migrations';
$cake2ModelDir = dirname($fc5Root) . '/footballclub/fc/app/Model';

$failures = 0;
$warnings = 0;

function fail(string $message): void
{
    global $failures;
    $failures++;
    echo "[FAIL] {$message}\n";
}

function warn(string $message): void
{
    global $warnings;
    $warnings++;
    echo "[WARN] {$message}\n";
}

function ok(string $message): void
{
    echo "[OK] {$message}\n";
}

function info(string $message): void
{
    echo "[INFO] {$message}\n";
}

/** @return list<string> */
function listPhpBasenames(string $dir, string $suffix): array
{
    $files = glob($dir . '/*' . $suffix . '.php') ?: [];
    $out = [];
    foreach ($files as $file) {
        $out[] = basename($file, '.php');
    }
    sort($out);

    return $out;
}

/** @return array<string, list<string>> */
function parseMigrationTables(string $dir): array
{
    $tables = [];
    foreach (glob($dir . '/*Create*.php') ?: [] as $file) {
        $content = (string)file_get_contents($file);
        if (!preg_match("/->table\('([^']+)'\)/", $content, $m)) {
            continue;
        }
        $tables[$m[1]] = basename($file);
    }

    return $tables;
}

/** @return array<string, string> */
function parseTableSetTables(string $dir): array
{
    $out = [];
    foreach (glob($dir . '/*Table.php') ?: [] as $file) {
        $class = basename($file, '.php');
        $content = (string)file_get_contents($file);
        if (preg_match("/setTable\('([^']+)'\)/", $content, $m)) {
            $out[$class] = $m[1];
        }
    }

    return $out;
}

/** Cake2 legacy model basename → expected fc5 Table class */
function cake2ToTableClass(string $cake2Base): string
{
    $map = [
        'Match' => 'Matches',
        'Stadium' => 'Stadia',
        'Userbuilding' => 'UserBuildings',
        'Usersponsor' => 'UserSponsors',
        'Userstaff' => 'UserStaffs',
        'Teamlogodb' => 'TeamLogoDbs',
        'Teamstrategy' => 'TeamStrategies',
        'Teamlogo' => 'TeamLogos',
        'Trainingground' => 'TrainingGrounds',
        'Teamtrainchart' => 'TeamTrainCharts',
        'Transferbuilding' => 'TransferBuildings',
        'Transfermanager' => 'TransferManagers',
        'Useralert' => 'UserAlerts',
        'Userauction' => 'UserAuctions',
        'Userbid' => 'UserBids',
        'Userdeposit' => 'UserDeposits',
        'Userinfo' => 'UserInfos',
        'Usernotification' => 'UserNotifications',
        'Userplayer' => 'UserPlayers',
        'Userplayeraftermatchcondition' => 'UserPlayerAfterMatchConditions',
        'Userplayercard' => 'UserPlayerCards',
        'Userplayerlogo' => 'UserPlayerLogos',
        'Userplayertrainchart' => 'UserPlayerTrainCharts',
        'Userquestapp' => 'UserQuestApps',
        'Userplayertransfer' => 'UserPlayerTransfers',
        'Userranking' => 'UserRankings',
        'Usertask' => 'UserTasks',
        'Usertaskitem' => 'UserTaskItems',
        'Userstadium' => 'UserStadiums',
        'Usertrophy' => 'UserTrophies',
        'Youthacademy' => 'YouthAcademies',
        'Matchteamstrategy' => 'MatchTeamStrategies',
        'Matchsubistute' => 'MatchSubstitutes',
        'Matchstop' => 'MatchStops',
        'Matchevent' => 'MatchEvents',
        'Matchtuserplayerplace' => 'MatchUserPlayerPlaces',
        'Questgiver' => 'QuestGivers',
        'Playerlogodb' => 'PlayerLogoDbs',
        'Questtask' => 'QuestTasks',
        'Playername' => 'PlayerNames',
        'Messagecontent' => 'MessageContents',
        'Notificationtask' => 'NotificationTasks',
        'Matchaction' => 'MatchActions',
        'Pitchgrass' => 'PitchGrasses',
        'Shopitem' => 'ShopItems',
        'Questprerequisite' => 'QuestPrerequisites',
        'Questreward' => 'QuestRewards',
        'Friendlymatch' => 'FriendlyMatches',
        'Leaguetable' => 'LeagueTables',
        'Managebuilding' => 'ManageBuildings',
        'Issuecategory' => 'IssueCategories',
        'Issuetrack' => 'IssueTracks',
        'Eventplayer' => 'EventPlayers',
        'Eventanimplayer' => 'EventAnimPlayers',
        'Eventreport' => 'EventReports',
        'Buildingshop' => 'BuildingShops',
        'Buildingbank' => 'BuildingBanks',
        'Bodybuildingtrainer' => 'BodybuildingTrainers',
        'Awardgift' => 'AwardGifts',
        'Assistantcoach' => 'AssistantCoaches',
        'Coachacademy' => 'CoachAcademies',
        'Crosspromotiontracker' => 'CrossPromotionTrackers',
        'Gameplan' => 'GamePlans',
        'LogoCatalogSetting' => 'LogoCatalogSettings',
        'LogoAssetItem' => 'LogoAssetItems',
        'LogoAssetBundle' => 'LogoAssetBundles',
    ];

    if (isset($map[$cake2Base])) {
        return $map[$cake2Base] . 'Table';
    }

    $classified = Inflector::classify($cake2Base);

    return Inflector::pluralize($classified) . 'Table';
}

echo "=== fc5 Table + Entity audit ===\n\n";

$tableClasses = listPhpBasenames($tableDir, 'Table');
$entityClasses = listPhpBasenames($entityDir, '');
$migrationTables = parseMigrationTables($migrationsDir);
$tableToDb = parseTableSetTables($tableDir);

ok('Table classes: ' . count($tableClasses));
ok('Entity classes: ' . count($entityClasses));
ok('Migration tables: ' . count($migrationTables));

if (count($tableClasses) === count($entityClasses)) {
    ok('Table count == Entity count (' . count($tableClasses) . ')');
} else {
    fail('Table count ' . count($tableClasses) . ' != Entity count ' . count($entityClasses));
}

// Table ↔ Entity pairing via ORM entity class
$badEntityClass = [];
foreach ($tableClasses as $tableClass) {
    $alias = substr($tableClass, 0, -5);
    try {
        $table = TableRegistry::getTableLocator()->get($alias);
        $entityClass = $table->getEntityClass();
        if (!class_exists($entityClass)) {
            $badEntityClass[] = "{$tableClass} entity class missing: {$entityClass}";
            continue;
        }
        $shortEntity = substr(strrchr($entityClass, '\\') ?: $entityClass, 1) ?: $entityClass;
        if (!in_array($shortEntity, $entityClasses, true)) {
            $badEntityClass[] = "{$tableClass} → {$shortEntity} entity file missing";
        }
    } catch (Throwable $e) {
        fail("TableRegistry load `{$alias}`: " . $e->getMessage());
    }
}
if ($badEntityClass === []) {
    ok('Every Table maps to existing Entity via getEntityClass()');
} else {
    foreach ($badEntityClass as $line) {
        fail($line);
    }
}

// setTable vs migration
$legacyTableNames = [
    'useralerts', 'acos', 'aros', 'aros_acos', 'i18n',
    'users', 'teams', 'banks', 'awards', 'events', 'issues', 'matches', 'messages',
    'groups', 'friends', 'finances', 'factories', 'fairs', 'doctors', 'dressings',
    'hospitals', 'leagues', 'knockouts', 'museums', 'names', 'news', 'parks',
    'parkings', 'players', 'quests', 'rewards', 'restaurants', 'rnds', 'seats',
    'settings', 'sponsors', 'stadia', 'statues', 'trainers', 'transfers', 'transports',
    'scoreboards',
];
$tableMigrationMismatch = [];
$nonSnakeCase = [];
foreach ($tableToDb as $tableClass => $dbTable) {
    if (!isset($migrationTables[$dbTable])) {
        $tableMigrationMismatch[] = "{$tableClass} setTable(`{$dbTable}`) has no Create* migration";
    }
    if (!str_contains($dbTable, '_') && !in_array($dbTable, $legacyTableNames, true)) {
        $nonSnakeCase[] = "{$tableClass} → `{$dbTable}`";
    }
}
if ($tableMigrationMismatch === []) {
    ok('Every setTable() matches a migration');
} else {
    foreach ($tableMigrationMismatch as $line) {
        fail($line);
    }
}
if ($nonSnakeCase === []) {
    ok('setTable() uses snake_case (legacy exceptions only)');
} else {
    foreach ($nonSnakeCase as $line) {
        warn($line . ' — legacy single-word table name');
    }
}

// File/class naming PascalCase
$badFileNames = [];
foreach ($tableClasses as $class) {
    if ($class !== $class || !preg_match('/^[A-Z][A-Za-z0-9]+Table$/', $class)) {
        $badFileNames[] = $class;
    }
}
if ($badFileNames === []) {
    ok('Table file/class names are PascalCase …Table');
} else {
    fail('Non-standard Table names: ' . implode(', ', $badFileNames));
}

// defaultConnectionName game
$missingGameConn = [];
foreach (glob($tableDir . '/*Table.php') ?: [] as $file) {
    $content = (string)file_get_contents($file);
    if (!str_contains($content, "defaultConnectionName(): string")) {
        $missingGameConn[] = basename($file, '.php');
    } elseif (!preg_match("/return\s+'game'\s*;/", $content)) {
        $missingGameConn[] = basename($file, '.php') . ' (not game)';
    }
}
if ($missingGameConn === []) {
    ok('All Tables use defaultConnectionName() = game');
} else {
    foreach ($missingGameConn as $line) {
        warn("Connection: {$line}");
    }
}

// Cake2 model coverage
$cake2Models = [];
foreach (glob($cake2ModelDir . '/*.php') ?: [] as $file) {
    $base = basename($file, '.php');
    if ($base === 'AppModel') {
        continue;
    }
    $cake2Models[] = $base;
}
sort($cake2Models);

$missingFromFc5 = [];
foreach ($cake2Models as $c2) {
    $expectedTable = cake2ToTableClass($c2);
    if (!in_array($expectedTable, $tableClasses, true)) {
        $missingFromFc5[] = "Cake2 {$c2} → missing {$expectedTable}";
    }
}
$fc5Only = [];
foreach ($tableClasses as $tc) {
    $found = false;
    foreach ($cake2Models as $c2) {
        if (cake2ToTableClass($c2) === $tc) {
            $found = true;
            break;
        }
    }
    if (!$found) {
        $fc5Only[] = $tc;
    }
}
if ($missingFromFc5 === []) {
    ok('Every Cake2 app/Model has fc5 Table (' . count($cake2Models) . ' models)');
} else {
    foreach ($missingFromFc5 as $line) {
        fail($line);
    }
}
if ($fc5Only !== []) {
    info('fc5-only Tables (' . count($fc5Only) . '): ' . implode(', ', $fc5Only));
}

// Orphan entities (no Table points to them)
$usedEntities = [];
foreach ($tableClasses as $tableClass) {
    $alias = substr($tableClass, 0, -5);
    $table = TableRegistry::getTableLocator()->get($alias);
    $entityClass = $table->getEntityClass();
    $usedEntities[] = substr(strrchr($entityClass, '\\') ?: $entityClass, 1) ?: $entityClass;
}
$orphanEntities = array_diff($entityClasses, $usedEntities);
if ($orphanEntities === []) {
    ok('No orphan Entity classes');
} else {
    fail('Orphan entities: ' . implode(', ', $orphanEntities));
}

echo "\n";
if ($failures === 0) {
    echo "Models audit passed";
    if ($warnings > 0) {
        echo " ({$warnings} warning(s))";
    }
    echo ".\n";
    exit(0);
}
echo "{$failures} failure(s), {$warnings} warning(s).\n";
exit(1);
