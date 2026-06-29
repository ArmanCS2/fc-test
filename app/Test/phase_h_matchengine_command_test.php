<?php
/**
 * Phase H — matchenginefar command smoke (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_h_matchengine_command_test.php
 */
$php = 'C:\\xampp2\\php\\php.exe';
$fc5 = dirname(__DIR__, 2);
$failures = 0;

function assertTrue($condition, $message)
{
    global $failures;
    if ($condition) {
        echo "[OK] {$message}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$message}\n";
}

$cmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' matchenginefar -d persian 2>&1';
$output = shell_exec($cmd);
assertTrue(is_string($output), 'matchenginefar command executed');
assertTrue(
    stripos((string)$output, 'There is no match for running') !== false
    || stripos((string)$output, 'Dispatching') !== false,
    'matchenginefar main output looks valid'
);

$listCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php') . ' 2>&1';
$list = shell_exec($listCmd);
assertTrue(is_string($list) && stripos($list, 'matchenginefar') !== false, 'matchenginefar registered in cake CLI');

$applyCmd = escapeshellarg($php) . ' ' . escapeshellarg($fc5 . '\\bin\\cake.php')
    . ' matchenginefar apply -d persian 2>&1';
$applyOut = shell_exec($applyCmd);
assertTrue(is_string($applyOut), 'matchenginefar apply command executed');
assertTrue(
    stripos((string)$applyOut, 'There is no completed match') !== false
    || stripos((string)$applyOut, 'Dispatching') !== false,
    'matchenginefar apply output looks valid'
);

echo $failures === 0 ? "\nPhase H matchengine command tests passed.\n" : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
