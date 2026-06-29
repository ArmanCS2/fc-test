<?php
declare(strict_types=1);

namespace App\Service;

use Cake\Core\Configure;

/**
 * Background dispatch for fc5 matchenginefar workers.
 */
class MatchEngineDispatchService
{
    private string $php8Binary;
    private string $dbName;

    public function __construct(?string $dbName = null)
    {
        $this->php8Binary = Configure::read('MatchEngine.php8Binary') ?: 'C:\\xampp2\\php\\php.exe';
        $this->dbName = $dbName ?: (string)(Configure::read('MatchEngine.dbName') ?: 'persian');
    }

    public function dispatchLaunch(int $matchId, int $userAction): void
    {
        $logDir = ROOT . DS . 'logs' . DS . 'match' . DS . 'engine';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0775, true);
        }

        $cmd = $this->fc5Command('launch', [(string)$matchId, (string)$userAction]);
        $this->runBackground($cmd, $logDir . DS . 'matchengine_' . $matchId . '.log');
    }

    public function dispatchApply(int $matchId): void
    {
        $logDir = ROOT . DS . 'logs' . DS . 'match' . DS . 'apply';
        if (!is_dir($logDir)) {
            mkdir($logDir, 0775, true);
        }

        $cmd = $this->fc5Command('applylaunch', [(string)$matchId]);
        $this->runBackground($cmd, $logDir . DS . 'matchapply_' . $matchId . '.log');
    }

    private function fc5Command(string $action, array $args): string
    {
        $cakePhp = ROOT . DS . 'bin' . DS . 'cake.php';
        $parts = [
            escapeshellarg($this->php8Binary),
            escapeshellarg($cakePhp),
            'matchenginefar',
            $action,
        ];
        foreach ($args as $arg) {
            $parts[] = escapeshellarg($arg);
        }
        $parts[] = '-d';
        $parts[] = escapeshellarg($this->dbName);

        return implode(' ', $parts);
    }

    private function runBackground(string $command, string $logFile): void
    {
        $fullCmd = $command . ' >> ' . escapeshellarg($logFile) . ' 2>&1';

        if (DIRECTORY_SEPARATOR === '\\') {
            pclose(popen('start /B "" cmd /C ' . escapeshellarg($fullCmd), 'r'));
            return;
        }

        exec('nohup sh -c ' . escapeshellarg($fullCmd) . ' < /dev/null > /dev/null 2>&1 &');
    }
}
