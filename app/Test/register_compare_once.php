<?php
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';
require __DIR__ . '/auth_db_test_helpers.php';

$urls = testBaseUrls();
$ts = (string)time();

function regFields(array $extra): array
{
    return array_merge(['data[User][language]' => 'fa'], $extra);
}

function compareRegisterResponses(string $label, array $j2, array $j5): void
{
    echo "\n--- {$label} ---\n";
    echo 'HTTP: Cake2=' . ($j2['_http'] ?? '?') . ' | fc5=' . ($j5['_http'] ?? '?') . "\n";
    echo 'status: Cake2=' . ($j2['status'] ?? 'NULL') . ' | fc5=' . ($j5['status'] ?? 'NULL') . "\n";
    echo 'message Cake2: ' . ($j2['message'] ?? '(none)') . "\n";
    echo 'message fc5:   ' . ($j5['message'] ?? '(none)') . "\n";

    $keys2 = array_keys(array_diff_key($j2, ['_http' => 1]));
    $keys5 = array_keys(array_diff_key($j5, ['_http' => 1]));
    sort($keys2);
    sort($keys5);
    echo 'keys Cake2: ' . implode(', ', $keys2) . "\n";
    echo 'keys fc5:   ' . implode(', ', $keys5) . "\n";

    $match = ($j2['status'] ?? '') === ($j5['status'] ?? '')
        && array_diff($keys2, $keys5) === []
        && array_diff($keys5, $keys2) === [];
    echo 'shape match: ' . ($match ? 'YES' : 'NO') . "\n";
}

function postReg(string $base, array $fields): array
{
    $res = httpApiPost($base, '/users/register', $fields);
    $json = is_array($res['json']) ? $res['json'] : [];
    $json['_http'] = $res['code'];

    return $json;
}

echo "=== Register compare (Cake2 vs fc5) ===\n";
echo "Cake2: {$urls['cake2']}\n";
echo "fc5:   {$urls['fc5']}\n";

// 1) Guest register — fresh unique_id per side (independent)
$guestC2 = 'reg_cmp_guest_c2_' . $ts;
$guestF5 = 'reg_cmp_guest_f5_' . $ts;
$c2Guest = postReg($urls['cake2'], regFields([
    'data[User][unique_id]' => $guestC2,
    'data[User][teamname]'  => 'Guest C2',
]));
$f5Guest = postReg($urls['fc5'], regFields([
    'data[User][unique_id]' => $guestF5,
    'data[User][teamname]'  => 'Guest F5',
]));
compareRegisterResponses('Guest register (separate unique_id)', $c2Guest, $f5Guest);

// 2) Guest register — shared unique_id (Cake2 first, then fc5 on same DB)
$sharedGuest = 'reg_cmp_shared_' . $ts;
$c2Shared = postReg($urls['cake2'], regFields([
    'data[User][unique_id]' => $sharedGuest,
    'data[User][teamname]'  => 'Shared Guest',
]));
$f5SharedDup = postReg($urls['fc5'], regFields([
    'data[User][unique_id]' => $sharedGuest,
    'data[User][teamname]'  => 'Shared Guest FC5',
]));
echo "\n--- Guest register (same unique_id, Cake2 then fc5) ---\n";
echo "Cake2 first: status=" . ($c2Shared['status'] ?? 'NULL') . ' | message=' . ($c2Shared['message'] ?? '') . "\n";
echo "fc5 duplicate: status=" . ($f5SharedDup['status'] ?? 'NULL') . ' | message=' . ($f5SharedDup['message'] ?? '') . "\n";

// login fc5 with shared guest — should find same user as Cake2 created
if (($c2Shared['status'] ?? '') === 'success') {
    $loginF5 = httpApiPost($urls['fc5'], '/users/login', [
        'data[User][unique_id]' => $sharedGuest,
        'data[User][language]'   => 'fa',
    ]);
    $lj = is_array($loginF5['json']) ? $loginF5['json'] : [];
    $loginC2 = httpApiPost($urls['cake2'], '/users/login', [
        'data[User][unique_id]' => $sharedGuest,
        'data[User][language]'   => 'fa',
    ]);
    $lj2 = is_array($loginC2['json']) ? $loginC2['json'] : [];
    $idC2 = $lj2['userInfo']['User']['id'] ?? null;
    $idF5 = $lj['userInfo']['User']['id'] ?? null;
    echo "Guest login after Cake2 register: Cake2 id={$idC2} | fc5 id={$idF5} | same=" . ((string)$idC2 === (string)$idF5 ? 'YES' : 'NO') . "\n";
}

// 3) Email register — separate emails
$emailC2 = "reg_cmp_c2_{$ts}@test.local";
$emailF5 = "reg_cmp_f5_{$ts}@test.local";
$pass = 'Test1234!';
$c2Email = postReg($urls['cake2'], regFields([
    'data[User][username]' => $emailC2,
    'data[User][password]' => $pass,
    'data[User][teamname]'  => 'Email C2',
]));
$f5Email = postReg($urls['fc5'], regFields([
    'data[User][username]' => $emailF5,
    'data[User][password]' => $pass,
    'data[User][teamname]'  => 'Email F5',
]));
compareRegisterResponses('Email register (separate emails)', $c2Email, $f5Email);

// fc5 activation check
if (($f5Email['status'] ?? '') === 'success') {
    $code = authDbEmailValidationCode($emailF5);
    $state = authDbUserState($emailF5);
    echo "fc5 email user state={$state} | emailvalidationcode=" . ($code ? 'present' : 'missing') . "\n";
    if ($code) {
        $act = httpApiGet($urls['fc5'], '/users/emailActivator/' . urlencode($code));
        $aj = is_array($act['json']) ? $act['json'] : [];
        echo "fc5 emailActivator: status=" . ($aj['status'] ?? 'NULL') . ' | state after=' . authDbUserState($emailF5) . "\n";
    }
}

// login both new email users
if (($c2Email['status'] ?? '') === 'success') {
    $l2 = httpApiPost($urls['cake2'], '/users/login', [
        'data[User][username]' => $emailC2,
        'data[User][password]' => $pass,
        'data[User][language]'  => 'fa',
    ]);
    $lj2 = is_array($l2['json']) ? $l2['json'] : [];
    echo "Cake2 login after email register: status=" . ($lj2['status'] ?? 'NULL') . ' | id=' . ($lj2['userInfo']['User']['id'] ?? '?') . "\n";
}
if (($f5Email['status'] ?? '') === 'success') {
    $l5 = httpApiPost($urls['fc5'], '/users/login', [
        'data[User][username]' => $emailF5,
        'data[User][password]' => $pass,
        'data[User][language]'  => 'fa',
    ]);
    $lj5 = is_array($l5['json']) ? $l5['json'] : [];
    echo "fc5 login after email register: status=" . ($lj5['status'] ?? 'NULL') . ' | id=' . ($lj5['userInfo']['User']['id'] ?? '?') . "\n";
}

echo "\nDone.\n";
