<?php
require __DIR__ . '/http_test_helpers.php';
$u = testBaseUrls();
$fields = ['data[User][username]' => 'player@test.local', 'data[User][password]' => 'Test1234!', 'data[User][language]' => 'fa'];
foreach (['cake2' => $u['cake2'], 'fc5' => $u['fc5']] as $label => $base) {
    $login = httpApiPost($base, '/users/login', $fields);
    $reg = httpApiPost($base, '/users/register', [
        'data[User][language]' => 'fa',
        'data[User][unique_id]' => 'msg_cmp_' . time() . '_' . $label,
        'data[User][teamname]' => 'T',
    ]);
    echo "{$label} login message: " . ($login['json']['message'] ?? '?') . "\n";
    echo "{$label} register message: " . ($reg['json']['message'] ?? '?') . "\n\n";
}
