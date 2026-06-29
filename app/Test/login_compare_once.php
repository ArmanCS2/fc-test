<?php
declare(strict_types=1);

require __DIR__ . '/http_test_helpers.php';

$urls = testBaseUrls();
$user = (string)(getenv('TEST_USER_EMAIL') ?: 'player@test.local');
$pass = (string)(getenv('TEST_USER_PASSWORD') ?: 'Test1234!');

$fields = [
    'data[User][username]' => $user,
    'data[User][password]' => $pass,
    'data[User][language]'  => 'fa',
];

$c2 = httpApiPost($urls['cake2'], '/users/login', $fields);
$f5 = httpApiPost($urls['fc5'], '/users/login', $fields);

echo "=== Login compare ===\n";
echo "User: {$user}\n";
echo "Cake2: {$urls['cake2']}\n";
echo "fc5:   {$urls['fc5']}\n\n";

echo "HTTP: Cake2={$c2['code']} | fc5={$f5['code']}\n";

$j2 = is_array($c2['json']) ? $c2['json'] : [];
$j5 = is_array($f5['json']) ? $f5['json'] : [];

echo 'status: Cake2=' . ($j2['status'] ?? 'NULL') . ' | fc5=' . ($j5['status'] ?? 'NULL') . "\n";

$id2 = $j2['userInfo']['User']['id'] ?? null;
$id5 = $j5['userInfo']['User']['id'] ?? null;
echo "userInfo.User.id: Cake2={$id2} | fc5={$id5} | same=" . (($id2 !== null && (string)$id2 === (string)$id5) ? 'YES' : 'NO') . "\n\n";

$keys2 = array_keys($j2);
$keys5 = array_keys($j5);
sort($keys2);
sort($keys5);
echo 'Top-level keys Cake2: ' . implode(', ', $keys2) . "\n";
echo 'Top-level keys fc5:   ' . implode(', ', $keys5) . "\n";

$only2 = array_diff($keys2, $keys5);
$only5 = array_diff($keys5, $keys2);
if ($only2 !== []) {
    echo 'Only in Cake2: ' . implode(', ', $only2) . "\n";
}
if ($only5 !== []) {
    echo 'Only in fc5:   ' . implode(', ', $only5) . "\n";
}

$ui2 = array_keys($j2['userInfo'] ?? []);
$ui5 = array_keys($j5['userInfo'] ?? []);
sort($ui2);
sort($ui5);
echo "\nuserInfo keys Cake2: " . implode(', ', $ui2) . "\n";
echo "userInfo keys fc5:   " . implode(', ', $ui5) . "\n";

$u2 = $j2['userInfo']['User'] ?? [];
$u5 = $j5['userInfo']['User'] ?? [];
$ukeys = array_unique(array_merge(array_keys($u2), array_keys($u5)));
sort($ukeys);

$diffs = [];
foreach ($ukeys as $k) {
    $v2 = $u2[$k] ?? '(missing)';
    $v5 = $u5[$k] ?? '(missing)';
    if ($v2 !== $v5) {
        $diffs[] = $k;
    }
}

if ($diffs === []) {
    echo "\nUser object: identical\n";
} else {
    echo "\nUser field diffs (" . count($diffs) . "):\n";
    foreach ($diffs as $k) {
        $v2 = $u2[$k] ?? '(missing)';
        $v5 = $u5[$k] ?? '(missing)';
        if (is_array($v2)) {
            $v2 = '[array:' . count($v2) . ']';
        }
        if (is_array($v5)) {
            $v5 = '[array:' . count($v5) . ']';
        }
        echo "  {$k}: Cake2={$v2} | fc5={$v5}\n";
    }
}

$t2 = !array_key_exists('tasks', $j2) ? 'key missing' : (is_array($j2['tasks']) ? count($j2['tasks']) . ' items' : var_export($j2['tasks'], true));
$t5 = !array_key_exists('tasks', $j5) ? 'key missing' : (is_array($j5['tasks']) ? count($j5['tasks']) . ' items' : var_export($j5['tasks'], true));
echo "\ntasks: Cake2={$t2} | fc5={$t5}\n";

$st2 = $j2['userInfo']['serverTime'] ?? null;
$st5 = $j5['userInfo']['serverTime'] ?? null;
echo "serverTime: Cake2={$st2} | fc5={$st5}\n";

$overall = ($j2['status'] ?? '') === ($j5['status'] ?? '')
    && (string)$id2 === (string)$id5
    && $only2 === []
    && $only5 === [];
echo "\nOverall match (status + id + top keys): " . ($overall ? 'YES' : 'NO') . "\n";
