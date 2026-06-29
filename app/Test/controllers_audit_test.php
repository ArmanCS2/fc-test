<?php
/**
 * Audit fc5 controllers vs Cake2 (naming + coverage).
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\controllers_audit_test.php
 */
declare(strict_types=1);

$fc5Dir = dirname(__DIR__, 2) . '/src/Controller';
$cake2Dir = dirname(__DIR__, 3) . '/footballclub/fc/app/Controller';

$failures = 0;
$warnings = 0;

function fail(string $msg): void
{
    global $failures;
    $failures++;
    echo "[FAIL] {$msg}\n";
}

function warn(string $msg): void
{
    global $warnings;
    $warnings++;
    echo "[WARN] {$msg}\n";
}

function ok(string $msg): void
{
    echo "[OK] {$msg}\n";
}

/** Cake2 filename (no Controller suffix) → expected fc5 class basename */
function cake2ToFc5Controller(string $cake2File): string
{
    $base = basename($cake2File, 'Controller.php');
    $map = [
        'Userstadia'            => 'UserStadiums',
        'Userplayers'           => 'UserPlayers',
        'Userplayerlogos'       => 'UserPlayerLogos',
        'Userplayertransfers'   => 'UserPlayerTransfers',
        'Userbuildings'         => 'UserBuildings',
        'Userstaffs'            => 'UserStaffs',
        'Usersponsors'          => 'UserSponsors',
        'Userinfos'             => 'UserInfos',
        'Usernotifications'     => 'UserNotifications',
        'Userbids'              => 'UserBids',
        'Userquestapps'         => 'UserQuestApps',
        'Usertasks'             => 'UserTasks',
        'Usertrophies'          => 'UserTrophies',
        'Leaguetables'          => 'LeagueTables',
        'Teamlogos'             => 'TeamLogos',
        'Teamlogodbs'           => 'TeamLogoDbs',
        'Teamstrategies'        => 'TeamStrategies',
        'Playerlogodbs'         => 'PlayerLogoDbs',
        'Messagecontents'       => 'MessageContents',
        'Friendlymatches'       => 'FriendlyMatches',
        'Issuecategories'       => 'IssueCategories',
        'Issuetracks'           => 'IssueTracks',
        'Eventanimplayers'      => 'EventAnimPlayers',
        'Eventplayers'          => 'EventPlayers',
        'Crosspromotiontrackers'=> 'CrossPromotionTrackers',
        'Authgoogles'           => 'AuthGoogles',
        'Matchsubistutes'       => 'MatchSubstitutes',
        'Logoassets'            => 'LogoAssets',
        'Traininggrounds'       => 'TrainingGrounds',
        'Transferbuildings'     => 'TransferBuildings',
        'Managebuildings'       => 'ManageBuildings',
        'Youthacademies'        => 'YouthAcademies',
        'Questgivers'           => 'QuestGivers',
        'Questtasks'            => 'QuestTasks',
        'Questprerequisites'    => 'QuestPrerequisites',
        'Questrewards'          => 'QuestRewards',
        'Matchactions'          => 'MatchActions',
    ];

    if (isset($map[$base])) {
        return $map[$base] . 'Controller';
    }

    // Default: classify + pluralize (Users, Teams, Banks, ...)
    $classified = \Cake\Utility\Inflector::classify($base);
    $plural = \Cake\Utility\Inflector::pluralize($classified);

    return $plural . 'Controller';
}

/** Controllers merged into another fc5 controller (intentional). */
function mergedInto(): array
{
    return [];
}

/** Empty / ACL-only shells in Cake2 — no dedicated fc5 controller required. */
function optionalMissing(): array
{
    return [];
}

require dirname(__DIR__, 2) . '/vendor/autoload.php';

$cake2Files = glob($cake2Dir . '/*Controller.php') ?: [];
$fc5Files = glob($fc5Dir . '/*Controller.php') ?: [];
$fc5Names = array_map(static fn(string $f): string => basename($f, '.php'), $fc5Files);
$merged = mergedInto();
$optional = optionalMissing();

echo "=== Controllers audit (Cake2 vs fc5) ===\n\n";
ok('Cake2 controllers: ' . (count($cake2Files) - 1)); // minus AppController
ok('fc5 controllers: ' . (count($fc5Files) - 1));

$missing = [];
$mergedOk = [];
$namedOk = [];

foreach ($cake2Files as $file) {
    $cake2File = basename($file);
    if ($cake2File === 'AppController.php') {
        continue;
    }

    $expected = cake2ToFc5Controller($cake2File);
    if (in_array($expected, $fc5Names, true)) {
        $namedOk[] = $cake2File;
        continue;
    }

    if (isset($merged[$cake2File])) {
        $target = $merged[$cake2File];
        if (in_array($target, $fc5Names, true)) {
            $mergedOk[] = "{$cake2File} → {$target}";
            continue;
        }
        fail("Merged target missing: {$cake2File} → {$target}");
        continue;
    }

    if (in_array($cake2File, $optional, true)) {
        warn("Optional (no fc5 file): {$cake2File} (expected {$expected})");
        continue;
    }

    $missing[] = "{$cake2File} (expected {$expected})";
}

ok('Direct fc5 controller match: ' . count($namedOk));
ok('Merged into existing fc5 controller: ' . count($mergedOk));

if ($missing !== []) {
    foreach ($missing as $m) {
        fail("Missing: {$m}");
    }
}

// PascalCase file names in fc5
foreach ($fc5Files as $file) {
    $name = basename($file, '.php');
    if ($name === 'AppController' || $name === 'ErrorController') {
        continue;
    }
    if (!preg_match('/^[A-Z][a-zA-Z0-9]+Controller$/', $name)) {
        fail("Non-standard fc5 controller class name: {$name}");
    }
}

// fc5-only
$cake2Expected = [];
foreach ($cake2Files as $file) {
    $cake2File = basename($file);
    if ($cake2File === 'AppController.php') {
        continue;
    }
    $cake2Expected[] = cake2ToFc5Controller($cake2File);
    if (isset($merged[$cake2File])) {
        $cake2Expected[] = $merged[$cake2File];
    }
}
$fc5Only = array_diff($fc5Names, $cake2Expected, ['AppController', 'ErrorController']);
if ($fc5Only !== []) {
    echo '[INFO] fc5-only controllers: ' . implode(', ', $fc5Only) . "\n";
}

echo "\n";
if ($failures === 0) {
    echo "Controllers audit passed (warnings: {$warnings}).\n";
    exit(0);
}
echo "Controllers audit FAILED: {$failures} error(s), {$warnings} warning(s).\n";
exit(1);
