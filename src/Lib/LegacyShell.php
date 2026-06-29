<?php
declare(strict_types=1);

namespace App\Lib;

use Cake\Core\Configure;

/** Helpers for Cake2 shell parity (production Linux cron). */
class LegacyShell
{
    public static function elapsed(int $startTime): string
    {
        return 'time=' . (time() - $startTime) . 's';
    }

    public static function isServerMode(): bool
    {
        return (bool)Configure::read('server');
    }

    public static function actionIs(?string $action, string $expected): bool
    {
        return strcasecmp((string)($action ?? ''), $expected) === 0;
    }

    /**
     * @param list<string|int> $positionalArgs
     */
    public static function dispatchBackground(
        string $shell,
        string $subcommand,
        array $positionalArgs = [],
        ?string $dbName = null,
        string $stdoutLog = 'log1',
        string $stderrLog = 'error1'
    ): void {
        $dbName = $dbName ?: (string)(Configure::read('Config.dbName') ?: 'persian');
        $cmd = escapeshellarg(PHP_BINARY)
            . ' ' . escapeshellarg(ROOT . DS . 'bin' . DS . 'cake.php')
            . ' ' . escapeshellarg($shell)
            . ' ' . escapeshellarg($subcommand);

        foreach ($positionalArgs as $arg) {
            $cmd .= ' ' . escapeshellarg((string)$arg);
        }
        $cmd .= ' -d ' . escapeshellarg($dbName) . ' >>' . $stdoutLog . ' 2>>' . $stderrLog;

        if (DIRECTORY_SEPARATOR === '\\') {
            pclose(popen('start /B "" cmd /C ' . escapeshellarg($cmd), 'r'));
            return;
        }

        shell_exec($cmd . ' &');
    }
}
