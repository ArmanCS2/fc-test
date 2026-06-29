<?php
/**
 * Phase P6 — full parity smoke runner (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\phase_p6_smoke_runner.php
 */
declare(strict_types=1);

$php = 'C:\\xampp2\\php\\php.exe';
$root = dirname(__DIR__, 2);
$profcRoot = dirname($root);
$failures = 0;

function runScript(string $label, string $scriptPath): void
{
    global $php, $failures;
    echo "\n=== {$label} ===\n";
    passthru(escapeshellarg($php) . ' ' . escapeshellarg($scriptPath), $code);
    if ($code !== 0) {
        $failures++;
        echo "[FAIL] {$label} exited with {$code}\n";
        return;
    }
    echo "[OK] {$label}\n";
}

$scripts = [
    'P1 Unity'        => $root . '\\app\\Test\\phase_p1_unity_api_test.php',
    'P2 Account'      => $root . '\\app\\Test\\phase_p2_account_api_test.php',
    'P3 Payment'      => $root . '\\app\\Test\\phase_p3_payment_api_test.php',
    'P4 Commands'     => $root . '\\app\\Test\\phase_p4_command_test.php',
    'P5 Admin'        => $root . '\\app\\Test\\phase_p5_admin_game_api_test.php',
    'P6 Game endpoints' => $root . '\\app\\Test\\phase_p6_game_endpoints_test.php',
    'Localization'    => $root . '\\app\\Test\\localization_parity_test.php',
    'Parity compare'  => $profcRoot . '\\postman\\parity_compare.php',
];

$unitySnapshots = $profcRoot . '\\postman\\parity_snapshots';
if (is_dir($unitySnapshots . '\\cake2') && is_dir($unitySnapshots . '\\fc5')) {
    $scripts['Unity parity (offline)'] = $root . '\\app\\Test\\parity_unity_suite_test.php';
}

foreach ($scripts as $label => $path) {
    if (!is_file($path)) {
        echo "[SKIP] {$label}: missing {$path}\n";
        continue;
    }
    runScript($label, $path);
}

echo "\n";
if ($failures === 0) {
    echo "Phase P6 smoke runner: all suites passed.\n";
    exit(0);
}

echo "Phase P6 smoke runner: {$failures} suite(s) failed.\n";
exit(1);
