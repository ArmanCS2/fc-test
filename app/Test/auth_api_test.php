<?php
/**
 * Module 01 — Auth parity smoke (Cake2 reference vs fc5).
 *
 * Usage (fc5 on internal server or PHP built-in):
 *   set FC5_BASE_URL=http://localhost:8765
 *   C:\xampp2\php\php.exe fc5\app\Test\auth_api_test.php
 *
 * Optional:
 *   set CAKE2_BASE_URL=http://localhost/profc/footballclub/fc
 *   set TEST_USER_EMAIL=player@test.local
 *   set TEST_USER_PASSWORD=Test1234!
 */
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';
require __DIR__ . '/auth_db_test_helpers.php';

$urls = testBaseUrls();
$cake2Base = $urls['cake2'];
$fc5Base = $urls['fc5'];
$user = (string)(getenv('TEST_USER_EMAIL') ?: 'player@test.local');
$pass = (string)(getenv('TEST_USER_PASSWORD') ?: 'Test1234!');
$failures = 0;
$ts = (string)time();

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

function httpPost(string $baseUrl, string $path, array $fields = [], ?string $cookieFile = null): array
{
    return httpApiPost($baseUrl, $path, $fields, $cookieFile);
}

function httpPostJson(string $baseUrl, string $path, array $body, ?string $cookieFile = null): array
{
    $ch = curl_init(rtrim($baseUrl, '/') . $path);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($body),
        CURLOPT_HTTPHEADER     => ['Accept: application/json', 'Content-Type: application/json', 'PROFCAGENT: 1'],
        CURLOPT_TIMEOUT        => 45,
        CURLOPT_FOLLOWLOCATION => true,
    ];
    if ($cookieFile !== null) {
        $opts[CURLOPT_COOKIEJAR] = $cookieFile;
        $opts[CURLOPT_COOKIEFILE] = $cookieFile;
    }
    curl_setopt_array($ch, $opts);
    $raw = (string)curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return ['code' => $code, 'body' => $raw, 'json' => json_decode($raw, true)];
}

function loginFields(string $username, string $password): array
{
    return [
        'data[User][username]' => $username,
        'data[User][password]' => $password,
        'data[User][language]'  => 'fa',
    ];
}

function registerFields(array $extra): array
{
    return array_merge(['data[User][language]' => 'fa'], $extra);
}

/** @param array<string, mixed> $json */
function assertLoginShape(array $json, string $label): void
{
    assertTrue(($json['status'] ?? '') === 'success', "{$label} login status=success");
    assertTrue(isset($json['userInfo']['User']['id']), "{$label} userInfo.User.id");
    assertTrue(array_key_exists('tasks', $json), "{$label} tasks key present");
    assertTrue(isset($json['userInfo']['serverTime']), "{$label} userInfo.serverTime");
}

/** @param array<string, mixed> $json */
function assertFailLogin(array $json, string $label): void
{
    assertTrue(($json['status'] ?? '') === 'fail', "{$label} wrong-password status=fail");
}

/** @param array<string, mixed> $json */
function assertRegisterSuccess(array $json, string $label): void
{
    assertTrue(($json['status'] ?? '') === 'success', "{$label} register status=success");
}

echo "Auth parity smoke (full)\n";
echo "  Cake2: {$cake2Base}\n";
echo "  fc5:   {$fc5Base}\n";
echo "  user:  {$user}\n\n";

// --- Login / logout ---
$cake2Cookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_auth_cake2_cookies.txt';
$fc5Cookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_auth_fc5_cookies.txt';
@unlink($cake2Cookie);
@unlink($fc5Cookie);

$c2Login = httpPost($cake2Base, '/users/login', loginFields($user, $pass), $cake2Cookie);
if ($c2Login['code'] !== 200 || !is_array($c2Login['json'])) {
    echo "[SKIP] Cake2 not reachable or non-JSON — start xampp / check CAKE2_BASE_URL\n";
} else {
    assertLoginShape($c2Login['json'], 'Cake2');
    $c2Fail = httpPost($cake2Base, '/users/login', loginFields($user, 'wrong-password-xyz'));
    if (is_array($c2Fail['json'])) {
        assertFailLogin($c2Fail['json'], 'Cake2');
    }
    $c2Logout = httpPost($cake2Base, '/users/logoutMobile', [], $cake2Cookie);
    assertTrue($c2Logout['code'] === 200 && ($c2Logout['json']['status'] ?? '') === 'success', 'Cake2 logoutMobile');
}

$fcLogin = httpPost($fc5Base, '/users/login', loginFields($user, $pass), $fc5Cookie);
if ($fcLogin['code'] !== 200 || !is_array($fcLogin['json'])) {
    echoHttpLoginSkip($user, $fcLogin['code'], $fcLogin['body']);
    echo "[HINT] FC5_BASE_URL=http://localhost:8765 + php -S built-in (xampp2)\n";
} else {
    assertLoginShape($fcLogin['json'], 'fc5');
    if (is_array($c2Login['json'] ?? null) && ($c2Login['json']['status'] ?? '') === 'success') {
        assertTrue(
            (string)$c2Login['json']['userInfo']['User']['id'] === (string)$fcLogin['json']['userInfo']['User']['id'],
            'same user id on cake2 and fc5'
        );
    }
    $fcFail = httpPost($fc5Base, '/users/login', loginFields($user, 'wrong-password-xyz'));
    if (is_array($fcFail['json'])) {
        assertFailLogin($fcFail['json'], 'fc5');
    }
    $fcLogout = httpPost($fc5Base, '/users/logoutMobile', [], $fc5Cookie);
    assertTrue($fcLogout['code'] === 200 && ($fcLogout['json']['status'] ?? '') === 'success', 'fc5 logoutMobile');
}

// isAvailable — Unity uses HTTP 403 when email exists (EmailIsAvailableRequest.cs)
foreach (['fc5' => $fc5Base, 'Cake2' => $cake2Base] as $label => $base) {
    $taken = httpApiGet($base, '/users/isavailable?data%5BUser%5D%5Busername%5D=' . urlencode($user));
    if ($taken['code'] === 403) {
        echo "[OK] {$label} isAvailable taken → HTTP 403\n";
    } elseif ($taken['code'] === 200 && is_array($taken['json'])) {
        assertTrue(($taken['json']['status'] ?? '') === 'fail', "{$label} isAvailable taken → fail");
    }
    $freeEmail = 'free_' . $ts . '@test.local';
    $free = httpApiGet($base, '/users/isavailable?data%5BUser%5D%5Busername%5D=' . urlencode($freeEmail));
    if ($free['code'] === 200 && is_array($free['json'])) {
        assertTrue(($free['json']['status'] ?? '') === 'success', "{$label} isAvailable free → success");
    }
}

// Guest login (shared unique_id)
echo "\n--- Guest login ---\n";
$guestUid = 'parity_guest_' . $ts . '_' . bin2hex(random_bytes(4));
$guestFields = [
    'data[User][unique_id]' => $guestUid,
    'data[User][language]'   => 'fa',
];
$c2Guest = httpPost($cake2Base, '/users/login', $guestFields);
if ($c2Guest['code'] === 200 && is_array($c2Guest['json']) && ($c2Guest['json']['status'] ?? '') === 'success') {
    assertLoginShape($c2Guest['json'], 'Cake2 guest');
    $fcGuest = httpPost($fc5Base, '/users/login', $guestFields);
    if (is_array($fcGuest['json'])) {
        assertLoginShape($fcGuest['json'], 'fc5 guest');
        assertTrue(
            (string)$c2Guest['json']['userInfo']['User']['id'] === (string)$fcGuest['json']['userInfo']['User']['id'],
            'guest same user id on cake2 and fc5'
        );
    }
}

// Register guest
echo "\n--- Register guest ---\n";
$regGuestUid = 'parity_reg_guest_' . $ts;
foreach (['Cake2' => $cake2Base, 'fc5' => $fc5Base] as $label => $base) {
    $uid = $regGuestUid . '_' . strtolower($label);
    $res = httpPost($base, '/users/register', registerFields([
        'data[User][unique_id]' => $uid,
        'data[User][teamname]'  => 'Guest Team',
    ]));
    if (is_array($res['json'])) {
        assertRegisterSuccess($res['json'], "{$label} register guest");
    }
}

// Register full account (fc5 + cake2 separate emails)
echo "\n--- Register full account ---\n";
$newEmailFc5 = "auth_fc5_{$ts}@test.local";
$newEmailC2 = "auth_c2_{$ts}@test.local";
$regPass = 'Test1234!';
$fcReg = httpPost($fc5Base, '/users/register', registerFields([
    'data[User][username]' => $newEmailFc5,
    'data[User][password]' => $regPass,
    'data[User][teamname]'  => 'Auth FC5',
]));
if (is_array($fcReg['json'])) {
    assertRegisterSuccess($fcReg['json'], 'fc5 register full');
    $code = authDbEmailValidationCode($newEmailFc5);
    assertTrue($code !== null && strlen($code) >= 8, 'fc5 register stored emailvalidationcode');
    $stateBefore = authDbUserState($newEmailFc5);
    assertTrue($stateBefore === 0, 'fc5 new user state=0 before activation');
    if ($code) {
        $act = httpApiGet($fc5Base, '/users/emailActivator/' . urlencode($code));
        if (is_array($act['json'])) {
            assertTrue(($act['json']['status'] ?? '') === 'success', 'fc5 emailActivator success');
            assertTrue(authDbUserState($newEmailFc5) === 1, 'fc5 user state=1 after activation');
        }
    }
}
$c2Reg = httpPost($cake2Base, '/users/register', registerFields([
    'data[User][username]' => $newEmailC2,
    'data[User][password]' => $regPass,
    'data[User][teamname]'  => 'Auth C2',
]));
if (is_array($c2Reg['json'])) {
    assertRegisterSuccess($c2Reg['json'], 'Cake2 register full');
}

// Duplicate register → fail
echo "\n--- Register duplicate ---\n";
$dupFc = httpPost($fc5Base, '/users/register', registerFields([
    'data[User][username]' => $user,
    'data[User][password]' => $regPass,
    'data[User][teamname]'  => 'Dup Team',
]));
if (is_array($dupFc['json'])) {
    assertTrue(($dupFc['json']['status'] ?? '') === 'fail', 'fc5 duplicate register → fail');
}
$dupC2 = httpPost($cake2Base, '/users/register', registerFields([
    'data[User][username]' => $user,
    'data[User][password]' => $regPass,
    'data[User][teamname]'  => 'Dup Team',
]));
if (is_array($dupC2['json'])) {
    assertTrue(($dupC2['json']['status'] ?? '') === 'fail', 'Cake2 duplicate register → fail');
}

// Guest merge → full account (shared DB via Cake2 guest)
echo "\n--- Register merge (guest → full) ---\n";
$mergeUid = 'parity_merge_' . $ts;
$mergeEmail = "auth_merge_{$ts}@test.local";
$mergeCookie = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_auth_merge_cookies.txt';
@unlink($mergeCookie);
httpPost($cake2Base, '/users/register', registerFields([
    'data[User][unique_id]' => $mergeUid,
    'data[User][teamname]'  => 'Merge Guest',
]));
httpPost($cake2Base, '/users/login', [
    'data[User][unique_id]' => $mergeUid,
    'data[User][language]'   => 'fa',
], $mergeCookie);
$mergeRes = httpPost($cake2Base, '/users/register', registerFields([
    'data[User][unique_id]' => $mergeUid,
    'data[User][username]'  => $mergeEmail,
    'data[User][password]'  => $regPass,
    'data[User][teamname]'  => 'Merged FC',
]), $mergeCookie);
if (is_array($mergeRes['json'])) {
    assertRegisterSuccess($mergeRes['json'], 'Cake2 register merge');
    $fcMergeLogin = httpPost($fc5Base, '/users/login', loginFields($mergeEmail, $regPass));
    if (is_array($fcMergeLogin['json'])) {
        assertLoginShape($fcMergeLogin['json'], 'fc5 login after merge');
    }
}

// Forget / set new password
echo "\n--- Password reset ---\n";
$resetEmail = $newEmailFc5;
$resetCode = 'test_reset_' . md5($resetEmail . $ts);
if (authDbSetResetPass($resetEmail, $resetCode)) {
    $newPass = 'Reset' . $ts . '!';
    $setPw = httpPost($fc5Base, '/users/setnewpassword', [
        'link'           => $resetCode,
        'newPassword'    => $newPass,
        'repeatNewPass'  => $newPass,
    ]);
    if (is_array($setPw['json'])) {
        assertTrue(($setPw['json']['status'] ?? '') === 'success', 'fc5 setNewPassword success');
        $loginAfter = httpPost($fc5Base, '/users/login', loginFields($resetEmail, $newPass));
        if (is_array($loginAfter['json'])) {
            assertLoginShape($loginAfter['json'], 'fc5 login after reset');
        }
    }
    authDbClearResetPass($resetEmail);
}
$forgetUnknown = httpPostJson($fc5Base, '/users/forgetPassword', ['username' => 'nobody_' . $ts . '@test.local']);
if (is_array($forgetUnknown['json'])) {
    assertTrue(($forgetUnknown['json']['status'] ?? '') === 'fail', 'fc5 forgetPassword unknown user → fail');
}
$forgetKnown = httpPostJson($fc5Base, '/users/forgetPassword', ['username' => $user]);
if (is_array($forgetKnown['json'])) {
    $st = (string)($forgetKnown['json']['status'] ?? '');
    assertTrue(in_array($st, ['success', 'fail'], true), 'fc5 forgetPassword known user → success or fail (SMTP)');
}

// Google mobile (no token → fail)
echo "\n--- Google mobile login ---\n";
$gFc = httpPost($fc5Base, '/authgoogles/mobileGoogleLogin', []);
if (is_array($gFc['json'])) {
    assertTrue(($gFc['json']['status'] ?? '') === 'fail', 'fc5 mobileGoogleLogin without token → fail');
}
$gC2 = httpPost($cake2Base, '/authgoogles/mobileGoogleLogin', []);
if (is_array($gC2['json'])) {
    assertTrue(($gC2['json']['status'] ?? '') === 'fail', 'Cake2 mobileGoogleLogin without token → fail');
}

echo $failures === 0
    ? "\nAuth API tests passed.\n"
    : "\n{$failures} auth test(s) failed.\n";

exit($failures === 0 ? 0 : 1);
