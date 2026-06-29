<?php
/**
 * Ensure player@test.local exists for fc5 HTTP tests (password: Test1234!).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\setup_test_player_user.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';
require __DIR__ . '/http_test_helpers.php';

use App\Application;
use App\Service\RegisterNewUserService;
use Cake\ORM\TableRegistry;

$baseUrl = 'http://localhost/profc/fc5';
$username = 'player@test.local';
$password = 'Test1234!';
$cookieFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_fc5_setup_player_cookies.txt';

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$usersTable = TableRegistry::getTableLocator()->get('Users');
$user = $usersTable->find()->where(['username' => $username])->first();

if ($user) {
    $usersTable->patchEntity($user, [
        'password' => $password,
        'group_id' => 5,
        'state'    => 1,
    ]);
    $usersTable->save($user, ['checkRules' => false]);
    echo "[OK] Updated {$username} (id={$user->id}) — group_id=5, state=1, password=Test1234!\n";
} else {
    $service = new RegisterNewUserService();
    $result = $service->registerFull([
        'username' => $username,
        'teamname' => 'Player FC Test',
        'password' => $password,
        'language' => 'fa',
    ]);
    if (($result['status'] ?? '') !== 'success') {
        echo '[FAIL] registerFull failed: ' . ($result['message'] ?? 'unknown') . "\n";
        exit(1);
    }
    $user = $usersTable->find()->where(['username' => $username])->first();
    if (!$user) {
        echo "[FAIL] user not found after register\n";
        exit(1);
    }
    $usersTable->patchEntity($user, ['group_id' => 5, 'state' => 1]);
    $usersTable->save($user, ['checkRules' => false]);
    echo "[OK] Created {$username} (id={$user->id}) — group_id=5, state=1, password=Test1234!\n";
}

$financesTable = TableRegistry::getTableLocator()->get('Finances');
$financeExists = $financesTable->find()
    ->where(['user_id' => (int)$user->id, 'time' => 0])
    ->count();
if ($financeExists === 0) {
    $financesTable->save($financesTable->newEntity([
        'user_id'     => (int)$user->id,
        'amount'      => 100,
        'newamount'   => 100100,
        'currency'    => 'coin',
        'description' => 'parity test seed',
        'type'        => 'income',
        'service'     => 'stadium_income',
        'time'        => 0,
    ]));
    echo "[OK] Seeded parity finance row for user id={$user->id}\n";
}

@unlink($cookieFile);
$ch = curl_init($baseUrl . '/users/login');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => [
        'data[User][username]' => $username,
        'data[User][password]' => $password,
        'data[User][language]' => 'fa',
    ],
    CURLOPT_HTTPHEADER     => ['Accept: application/json', 'PROFCAGENT: 1'],
    CURLOPT_COOKIEJAR      => $cookieFile,
    CURLOPT_COOKIEFILE     => $cookieFile,
    CURLOPT_TIMEOUT        => 30,
]);
$body = (string)curl_exec($ch);
$code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$json = json_decode($body, true);
if ($code === 200 && ($json['status'] ?? null) === 'success') {
    echo "[OK] HTTP login verified for {$username}\n";
    exit(0);
}

$dbRow = $usersTable->find()
    ->select(['id', 'group_id', 'state'])
    ->where(['username' => $username])
    ->enableHydration(false)
    ->first();
echo '[WARN] HTTP login check failed: ' . describeHttpLoginFailure($code, $body, $dbRow) . "\n";
exit(1);
