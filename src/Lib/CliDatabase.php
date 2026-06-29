<?php
declare(strict_types=1);

namespace App\Lib;

use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;

/**
 * Cake2 AppShell parity: -d persian|profc|international|fc
 */
class CliDatabase
{
    public static function bootstrapFromArgv(array $argv): void
    {
        self::apply(self::parseDbName($argv) ?? 'persian');
    }

    public static function apply(string $dbName): void
    {
        if ($dbName === 'persian' || $dbName === 'profc') {
            $connection = 'default';
        } elseif ($dbName === 'international' || $dbName === 'fc') {
            $connection = 'international';
        } elseif (ConnectionManager::getConfig($dbName)) {
            $connection = $dbName;
        } else {
            $connection = 'default';
        }

        ConnectionManager::alias($connection, 'game');
        Configure::write('Config.dbName', $dbName);
        Configure::write('MatchEngine.dbName', $dbName);
    }

    public static function parseDbName(array $argv): ?string
    {
        $count = count($argv);
        for ($i = 0; $i < $count; $i++) {
            $arg = $argv[$i];
            if ($arg === '-d' || $arg === '--dbname') {
                return isset($argv[$i + 1]) ? (string)$argv[$i + 1] : null;
            }
            if (strpos($arg, '--dbname=') === 0) {
                return substr($arg, 9) ?: null;
            }
        }

        return null;
    }
}
