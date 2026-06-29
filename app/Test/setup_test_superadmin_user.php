<?php
/**
 * Ensure superadmin@test.local exists for ACL / issue-category admin tests.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\setup_test_superadmin_user.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use Cake\ORM\TableRegistry;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$usersTable = TableRegistry::getTableLocator()->get('Users');
$username = 'superadmin@test.local';
$password = 'Test1234!';

$user = $usersTable->find()->where(['username' => $username])->first();
if ($user) {
    $usersTable->patchEntity($user, [
        'password' => $password,
        'group_id' => 1,
        'state'    => 1,
    ]);
    $usersTable->save($user, ['checkRules' => false]);
    echo "[OK] Updated {$username} (id={$user->id}) — group_id=1, state=1, password=Test1234!\n";
    exit(0);
}

$user = $usersTable->newEntity([
    'username' => $username,
    'password' => $password,
    'email'    => $username,
    'group_id' => 1,
    'state'    => 1,
    'language' => 'fa',
]);
$usersTable->save($user, ['checkRules' => false]);
echo "[OK] Created {$username} (id={$user->id}) — group_id=1, state=1, password=Test1234!\n";
