<?php
/**
 * Wrapper for postman/parity_unity_suite.php compare mode.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\parity_unity_suite_test.php compare
 */
declare(strict_types=1);

$mode = $argv[1] ?? 'compare';
$allowed = ['capture', 'compare', 'live'];
if (!in_array($mode, $allowed, true)) {
    $mode = 'compare';
}

$script = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'postman' . DIRECTORY_SEPARATOR . 'parity_unity_suite.php';
$php = PHP_BINARY;
$extra = array_slice($argv ?? [], 2);
$cmd = escapeshellarg($php) . ' ' . escapeshellarg($script) . ' ' . $mode;
foreach ($extra as $arg) {
    $cmd .= ' ' . escapeshellarg($arg);
}
passthru($cmd, $code);
exit($code);
