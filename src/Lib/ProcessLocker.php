<?php
declare(strict_types=1);

namespace App\Lib;

class ProcessLocker
{
    public static function lock(string $key, callable $func, ?array $configs = null)
    {
        $lockFile = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'profc_lock_' . md5($key) . '.lock';
        $fp = fopen($lockFile, 'c+');
        if ($fp === false || !flock($fp, LOCK_EX)) {
            return false;
        }

        try {
            return $func();
        } finally {
            flock($fp, LOCK_UN);
            fclose($fp);
        }
    }
}
