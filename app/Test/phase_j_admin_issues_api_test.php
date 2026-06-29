<?php
/**
 * Phase J — admin issues API (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_j_admin_issues_api_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require __DIR__ . '/http_test_helpers.php';

use App\Application;
use Cake\ORM\TableRegistry;

$baseUrl = 'http://localhost/profc/fc5';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_phase_j_cookies.txt';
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

function httpRequest(string $url, array $fields = [], bool $useCookie = false): array
{
    global $cookieFile;
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => $fields,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($useCookie) {
        $opts[CURLOPT_COOKIEJAR] = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    curl_setopt_array($ch, $opts);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string)$body];
}

@unlink($cookieFile);

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$issuesTable = TableRegistry::getTableLocator()->get('Issues');
$usersTable = TableRegistry::getTableLocator()->get('Users');
$admin = $usersTable->find()
    ->select(['id', 'group_id', 'state'])
    ->where(['username' => 'admin@test.local'])
    ->enableHydration(false)
    ->first();

if (!$admin) {
    echo "[FAIL] admin@test.local not found in DB\n";
    exit(1);
}

$adminId = (int)$admin['id'];
$conn = $issuesTable->getConnection();

try {
    $conn->begin();

    $issueId = $issuesTable->submitAdminNewIssue($adminId, [
        'userid'       => $adminId,
        'teamname'     => 'Phase J Table Test',
        'explaination' => 'CLI admin issue',
    ]);
    assertTrue($issueId !== null && $issueId > 0, 'submitAdminNewIssue saves row');

    $detail = $issuesTable->getIssueDetail((int)$issueId);
    assertTrue($detail !== null, 'getIssueDetail returns data');
    assertTrue(($detail['Issue']['issuecategory_id'] ?? 0) === 6, 'admin issue category 6');
    assertTrue(isset($detail['Issuetrack'][0]['content']), 'getIssueDetail has track content');
    assertTrue(isset($detail['Issuetrack'][0]['User']['teamname']), 'getIssueDetail track has User.teamname');

    $requestId = $issuesTable->submitAdminChangeRequest($adminId, [
        'userid'         => $adminId,
        'teamname'       => 'Phase J Table Test',
        'userstate'      => 1,
        'newcoin'        => 100,
        'newdiamond'     => 5,
        'newscore'       => 0,
        'newweeklyscore' => 0,
        'newrndpoints'   => 0,
        'explaination'   => 'CLI change request',
    ]);
    assertTrue($requestId !== null && $requestId > 0, 'submitAdminChangeRequest saves row');

    $requestDetail = $issuesTable->getIssueDetail((int)$requestId);
    assertTrue((int)($requestDetail['Issue']['coin'] ?? 0) === 100, 'change request stores coin');
    assertTrue((int)($requestDetail['Issue']['diamond'] ?? 0) === 5, 'change request stores diamond');

    $conn->rollback();
} catch (Throwable $e) {
    $conn->rollback();
    echo '[FAIL] table test exception: ' . $e->getMessage() . "\n";
    exit(1);
}

$ping = httpRequest($baseUrl . '/users/gettime');
if ($ping['code'] !== 200) {
    echo "[SKIP] fc5 HTTP not reachable — table tests passed only\n";
    exit($failures === 0 ? 0 : 1);
}

$login = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'admin@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
$loginJson = json_decode($login['body'], true);
if ($login['code'] !== 200 || ($loginJson['status'] ?? null) !== 'success') {
    echoHttpLoginSkip('admin@test.local', $login['code'], $login['body'], $admin, 'table tests passed');
    exit($failures === 0 ? 0 : 1);
}

$targetUserId = (int)($loginJson['userInfo']['User']['id'] ?? $adminId);
$res = httpRequest($baseUrl . '/issues/submitNewIssue', [
    'userid'       => (string)$targetUserId,
    'teamname'     => 'Phase J HTTP Test',
    'explaination' => 'HTTP admin issue',
], true);
$json = json_decode($res['body'], true);
assertTrue($res['code'] === 200 && ($json['status'] ?? null) === 'success', 'HTTP submitNewIssue success');

$httpIssueId = (int)($json['data'] ?? 0);
$res = httpRequest($baseUrl . '/issues/getIssue', ['issueId' => (string)$httpIssueId], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success' && isset($json['data']['Issue']), 'HTTP getIssue success');

$res = httpRequest($baseUrl . '/issues/submitrequsest', [
    'userid'         => (string)$targetUserId,
    'teamname'       => 'Phase J HTTP Test',
    'userstate'      => '1',
    'newcoin'        => '0',
    'newdiamond'     => '0',
    'newscore'       => '0',
    'newweeklyscore' => '0',
    'newrndpoints'   => '0',
    'explaination'   => 'HTTP change request',
], true);
$json = json_decode($res['body'], true);
assertTrue(($json['status'] ?? null) === 'success', 'HTTP submitrequsest success');

$reply = httpRequest($baseUrl . '/issuetracks/saveReply', [
    'issueId'      => (string)$httpIssueId,
    'replycontent' => 'Admin reply phase J',
    'state'        => '2',
], true);
$replyJson = json_decode($reply['body'], true);
assertTrue($reply['code'] === 200 && ($replyJson['status'] ?? null) === 'success', 'HTTP saveReply success');

$detailAfter = httpRequest($baseUrl . '/issues/getIssue', ['issueId' => (string)$httpIssueId], true);
$detailAfterJson = json_decode($detailAfter['body'], true);
$tracks = $detailAfterJson['data']['Issuetrack'] ?? [];
assertTrue(is_array($tracks) && count($tracks) >= 2, 'saveReply added issuetrack row');

function httpGet(string $url): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
    ]);
    $body = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return ['code' => $code, 'body' => (string)$body];
}

$catalog = httpGet($baseUrl . '/logoassets/catalog?platform=android');
$catalogJson = json_decode($catalog['body'], true);
assertTrue($catalog['code'] === 200 && ($catalogJson['status'] ?? '') === 'success', 'logoassets/catalog success');
assertTrue(isset($catalogJson['data']['logo_items']), 'catalog logo_items key');

$balance = httpRequest($baseUrl . '/admins/balance', [], true);
$balanceJson = json_decode($balance['body'], true);
assertTrue($balance['code'] === 200 && ($balanceJson['status'] ?? '') === 'success', 'admins/balance success');
assertTrue(isset($balanceJson['data']['userBuildings']), 'admins balance userBuildings');

$categories = httpRequest($baseUrl . '/issuecategories/showAllCategory', [], true);
$catJson = json_decode($categories['body'], true);
assertTrue($categories['code'] === 200 && ($catJson['status'] ?? '') === 'success', 'showAllCategory success');
assertTrue(is_array($catJson['data'] ?? null), 'showAllCategory data array');

$settings = httpRequest($baseUrl . '/settings/getSetting', ['title' => 'season'], true);
$settingsJson = json_decode($settings['body'], true);
assertTrue($settings['code'] === 200 && ($settingsJson['status'] ?? '') === 'success', 'settings/getSetting success');
assertTrue(array_key_exists('value', $settingsJson['data'] ?? []), 'settings value key');

@unlink($cookieFile);
$superLogin = httpRequest($baseUrl . '/users/login', [
    'data[User][username]' => 'superadmin@test.local',
    'data[User][password]' => 'Test1234!',
    'data[User][language]'  => 'fa',
], true);
$superJson = json_decode($superLogin['body'], true);
$hasSuperadmin = ($superLogin['code'] === 200 && ($superJson['status'] ?? '') === 'success');

$initAcl = httpRequest($baseUrl . '/users/initAcosDB', [], $hasSuperadmin);
assertTrue($initAcl['code'] === 200, 'initAcosDB HTTP 200');
if ($hasSuperadmin) {
    assertTrue(trim($initAcl['body']) === 'all done', 'initAcosDB all done for superadmin');
} else {
    echo "[SKIP] superadmin@test.local not available — run setup_test_superadmin_user.php\n";
}

$roleData = httpRequest($baseUrl . '/issuecategories/adminRoleData', [], $hasSuperadmin);
$roleJson = json_decode($roleData['body'], true);
if ($hasSuperadmin) {
    assertTrue(($roleJson['status'] ?? '') === 'success', 'adminRoleData success for superadmin');
    assertTrue(isset($roleJson['data']['categories']), 'adminRoleData categories');
} else {
    @unlink($cookieFile);
    httpRequest($baseUrl . '/users/login', [
        'data[User][username]' => 'admin@test.local',
        'data[User][password]' => 'Test1234!',
        'data[User][language]'  => 'fa',
    ], true);
    $roleData = httpRequest($baseUrl . '/issuecategories/adminRoleData', [], true);
    $roleJson = json_decode($roleData['body'], true);
    assertTrue(($roleJson['status'] ?? '') === 'fail', 'adminRoleData denied for admin');
}

assertTrue(stripos($reply['body'], 'Fatal error') === false, 'no PHP fatal in phase J HTTP');

echo $failures === 0 ? "\nPhase J admin tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
