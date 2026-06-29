<?php
/**
 * Compare Cake2 model associations vs fc5 Table associations.
 *
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\associations_audit_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;
use Cake\Utility\Inflector;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$fc5Root = dirname(__DIR__, 2);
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
function fc5TableAliases(): array
{
    static $aliases = null;
    if ($aliases !== null) {
        return $aliases;
    }
    $aliases = [];
    foreach (glob(dirname(__DIR__, 2) . '/src/Model/Table/*Table.php') ?: [] as $file) {
        $aliases[] = substr(basename($file, '.php'), 0, -5);
    }
    sort($aliases);

    return $aliases;
}

function cake2ModelToFc5Alias(string $cake2Base): string
{
    static $map = [
        'Match' => 'Matches', 'Stadium' => 'Stadia', 'Userbuilding' => 'UserBuildings',
        'Usersponsor' => 'UserSponsors', 'Userstaff' => 'UserStaffs', 'Teamlogodb' => 'TeamLogoDbs',
        'Teamstrategy' => 'TeamStrategies', 'Teamlogo' => 'TeamLogos', 'Trainingground' => 'TrainingGrounds',
        'Teamtrainchart' => 'TeamTrainCharts', 'Transferbuilding' => 'TransferBuildings',
        'Transfermanager' => 'TransferManagers', 'Useralert' => 'UserAlerts', 'Userauction' => 'UserAuctions',
        'Userbid' => 'UserBids', 'Userdeposit' => 'UserDeposits', 'Userinfo' => 'UserInfos',
        'Usernotification' => 'UserNotifications', 'Userplayer' => 'UserPlayers',
        'Userplayeraftermatchcondition' => 'UserPlayerAfterMatchConditions', 'Userplayercard' => 'UserPlayerCards',
        'Userplayerlogo' => 'UserPlayerLogos', 'Userplayertrainchart' => 'UserPlayerTrainCharts',
        'Userquestapp' => 'UserQuestApps', 'Userplayertransfer' => 'UserPlayerTransfers',
        'Userranking' => 'UserRankings', 'Usertask' => 'UserTasks', 'Usertaskitem' => 'UserTaskItems',
        'Userstadium' => 'UserStadiums', 'Usertrophy' => 'UserTrophies', 'Youthacademy' => 'YouthAcademies',
        'Matchteamstrategy' => 'MatchTeamStrategies', 'Matchsubistute' => 'MatchSubstitutes',
        'Matchstop' => 'MatchStops', 'Matchevent' => 'MatchEvents', 'Matchtuserplayerplace' => 'MatchUserPlayerPlaces',
        'Questgiver' => 'QuestGivers', 'Playerlogodb' => 'PlayerLogoDbs', 'Questtask' => 'QuestTasks',
        'Playername' => 'PlayerNames', 'Messagecontent' => 'MessageContents', 'Notificationtask' => 'NotificationTasks',
        'Matchaction' => 'MatchActions', 'Pitchgrass' => 'PitchGrasses', 'Shopitem' => 'ShopItems',
        'Questprerequisite' => 'QuestPrerequisites', 'Questreward' => 'QuestRewards', 'Friendlymatch' => 'FriendlyMatches',
        'Leaguetable' => 'LeagueTables', 'Managebuilding' => 'ManageBuildings', 'Issuecategory' => 'IssueCategories',
        'Issuetrack' => 'IssueTracks', 'Eventplayer' => 'EventPlayers', 'Eventanimplayer' => 'EventAnimPlayers',
        'Eventreport' => 'EventReports', 'Buildingshop' => 'BuildingShops', 'Buildingbank' => 'BuildingBanks',
        'Bodybuildingtrainer' => 'BodybuildingTrainers', 'Awardgift' => 'AwardGifts', 'Assistantcoach' => 'AssistantCoaches',
        'Coachacademy' => 'CoachAcademies', 'Crosspromotiontracker' => 'CrossPromotionTrackers', 'Gameplan' => 'GamePlans',
        'LogoCatalogSetting' => 'LogoCatalogSettings', 'LogoAssetItem' => 'LogoAssetItems', 'LogoAssetBundle' => 'LogoAssetBundles',
        'Issuecategory' => 'IssueCategories', 'Awardgift' => 'AwardGifts', 'Friend' => 'Friends', 'Message' => 'Messages',
        'Finance' => 'Finances', 'Bank' => 'Banks', 'Award' => 'Awards', 'Team' => 'Teams', 'User' => 'Users',
        'Group' => 'Groups', 'League' => 'Leagues', 'Knockout' => 'Knockouts', 'Transfer' => 'Transfers',
        'Quest' => 'Quests', 'Issue' => 'Issues', 'Player' => 'Players', 'Event' => 'Events',
    ];

    if (isset($map[$cake2Base])) {
        return $map[$cake2Base];
    }

    $classified = Inflector::classify($cake2Base);
    $plural = Inflector::pluralize($classified);

    return $plural;
}

function cake2ClassToFc5Alias(string $className): string
{
    return cake2ModelToFc5Alias($className);
}

function assocKey(array $a): string
{
    return $a['type'] . '|' . $a['source'] . '|' . $a['target'] . '|' . strtolower($a['fk']);
}

function extractAssociationBlock(string $content, string $type): ?string
{
    if (!preg_match('/\$' . $type . '\s*=\s*array\s*\(/s', $content, $m, PREG_OFFSET_CAPTURE)) {
        return null;
    }
    $start = $m[0][1] + strlen($m[0][0]);
    $depth = 1;
    $len = strlen($content);
    for ($i = $start; $i < $len; $i++) {
        $c = $content[$i];
        if ($c === '(') {
            $depth++;
        } elseif ($c === ')') {
            $depth--;
            if ($depth === 0) {
                return substr($content, $start, $i - $start);
            }
        }
    }

    return null;
}

/** @return list<array{type:string,source:string,target:string,fk:string}> */
function parseCake2Associations(string $file, string $modelBase): array
{
    $content = (string)file_get_contents($file);
    $content = preg_replace('#/\*.*?\*/#s', '', $content) ?? $content;

    $validTargets = fc5TableAliases();
    $out = [];

    foreach (['belongsTo', 'hasMany', 'hasOne'] as $type) {
        $body = extractAssociationBlock($content, $type);
        if ($body === null) {
            continue;
        }
        if (!preg_match_all(
            "/'([A-Za-z][A-Za-z0-9_]*)'\s*=>\s*array\s*\((.*?)\)(?=\s*,\s*'|\s*\))/s",
            $body,
            $matches,
            PREG_SET_ORDER
        )) {
            continue;
        }
        foreach ($matches as $m) {
            $inner = $m[2];
            if (!preg_match("/'foreignKey'\s*=>\s*'([^']+)'/", $inner, $fm)) {
                continue;
            }
            $className = $m[1];
            if (preg_match("/'className'\s*=>\s*'([^']+)'/", $inner, $cm)) {
                $className = $cm[1];
            }
            $target = cake2ClassToFc5Alias($className);
            if (!in_array($target, $validTargets, true)) {
                continue;
            }
            $out[] = [
                'type' => $type,
                'source' => cake2ModelToFc5Alias($modelBase),
                'target' => $target,
                'fk' => strtolower($fm[1]),
            ];
        }
    }

    return $out;
}

function fc5TargetAliasFromClass(string $targetClass): string
{
    $short = strrchr($targetClass, '\\');
    $name = $short ? substr($short, 1) : $targetClass;
    if (substr($name, -5) === 'Table') {
        $name = substr($name, 0, -5);
    }

    return $name;
}

/** @return list<array{type:string,source:string,target:string,fk:string}> */
function parseFc5Associations(string $alias): array
{
    $table = TableRegistry::getTableLocator()->get($alias);
    $out = [];
    foreach ($table->associations() as $association) {
        $assocType = $association->type();
        switch ($assocType) {
            case 'manyToOne':
                $type = 'belongsTo';
                break;
            case 'oneToMany':
                $type = 'hasMany';
                break;
            case 'oneToOne':
                $type = 'hasOne';
                break;
            case 'manyToMany':
                $type = 'hasAndBelongsToMany';
                break;
            default:
                $type = $assocType;
        }
        $targetAlias = fc5TargetAliasFromClass($association->getClassName());
        $out[] = [
            'type' => $type,
            'source' => $alias,
            'target' => $targetAlias,
            'fk' => strtolower((string)$association->getForeignKey()),
        ];
    }

    return $out;
}

echo "=== Associations audit (Cake2 vs fc5) ===\n\n";

$cake2All = [];
$fc5All = [];

foreach (glob($cake2ModelDir . '/*.php') ?: [] as $file) {
    $base = basename($file, '.php');
    if ($base === 'AppModel') {
        continue;
    }
    foreach (parseCake2Associations($file, $base) as $assoc) {
        $cake2All[assocKey($assoc)] = $assoc;
    }
}

foreach (fc5TableAliases() as $alias) {
    try {
        foreach (parseFc5Associations($alias) as $assoc) {
            $fc5All[assocKey($assoc)] = $assoc;
        }
    } catch (Throwable $e) {
        fail("fc5 load {$alias}: " . $e->getMessage());
    }
}

ok('Cake2 associations parsed: ' . count($cake2All));
ok('fc5 associations loaded: ' . count($fc5All));

$missingInFc5 = array_diff_key($cake2All, $fc5All);
$extraInFc5 = array_diff_key($fc5All, $cake2All);

$optionalMissing = [
    'belongsTo|UserAlerts|Users|user_id',
];

if ($missingInFc5 === []) {
    ok('All Cake2 associations exist in fc5');
} else {
    $realMissing = [];
    foreach ($missingInFc5 as $key => $assoc) {
        if (in_array($key, $optionalMissing, true)) {
            warn("optional missing: {$key}");
            continue;
        }
        $realMissing[$key] = $assoc;
    }
    if ($realMissing === []) {
        ok('All required Cake2 associations exist in fc5');
    } else {
        foreach ($realMissing as $assoc) {
            fail("missing in fc5: {$assoc['type']} {$assoc['source']} → {$assoc['target']} (fk {$assoc['fk']})");
        }
    }
}

// fc5-only: ACL + acceptable alias splits (Home/Away same target as Cake2)
$acceptableExtraPrefixes = ['Acos', 'Aros', 'ArosAcos', 'I18n', 'Rewards'];
$unexpectedExtra = [];
foreach ($extraInFc5 as $key => $assoc) {
    if (in_array($assoc['source'], $acceptableExtraPrefixes, true)
        || in_array($assoc['target'], $acceptableExtraPrefixes, true)) {
        continue;
    }
    // same source+target+fk+type might exist in cake2 under different alias - already in extra means not exact key match
    $hasCake2Equivalent = false;
    foreach ($cake2All as $c2) {
        if ($c2['type'] === $assoc['type']
            && $c2['source'] === $assoc['source']
            && $c2['target'] === $assoc['target']
            && $c2['fk'] === $assoc['fk']) {
            $hasCake2Equivalent = true;
            break;
        }
    }
    if (!$hasCake2Equivalent) {
        $unexpectedExtra[$key] = $assoc;
    }
}

if ($unexpectedExtra === []) {
    ok('No unexpected fc5-only associations (beyond ACL/new tables)');
} else {
    info('fc5-only associations not in Cake2 (' . count($unexpectedExtra) . '):');
    foreach ($unexpectedExtra as $assoc) {
        info("  {$assoc['type']} {$assoc['source']} → {$assoc['target']} (fk {$assoc['fk']})");
    }
}

$critical = ['Users', 'Teams', 'UserPlayers', 'Matches', 'Transfers', 'UserBuildings', 'Leagues', 'Knockouts'];
echo "\n--- Critical models ---\n";
foreach ($critical as $alias) {
    $c2 = array_filter($cake2All, fn($a) => $a['source'] === $alias);
    $f5 = array_filter($fc5All, fn($a) => $a['source'] === $alias);
    $c2keys = array_map('assocKey', $c2);
    $f5keys = array_map('assocKey', $f5);
    $miss = array_diff($c2keys, $f5keys);
    if ($miss === []) {
        ok("{$alias}: " . count($f5) . ' associations — full Cake2 parity');
    } else {
        warn("{$alias}: fc5=" . count($f5) . ' Cake2=' . count($c2) . ' missing=' . count($miss));
        foreach ($miss as $k) {
            $a = $cake2All[$k];
            info("  missing: {$a['type']} → {$a['target']} ({$a['fk']})");
        }
    }
}

echo "\n";
if ($failures === 0) {
    echo "Associations audit passed";
    if ($warnings > 0) {
        echo " ({$warnings} warning(s))";
    }
    echo ".\n";
    exit(0);
}
echo "{$failures} failure(s), {$warnings} warning(s).\n";
exit(1);
