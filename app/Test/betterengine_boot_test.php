<?php
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Engine\EngineRuntime;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

EngineRuntime::boot();

$ok = class_exists('betterEngine\\EngineMatch') && class_exists('betterEngine\\launcher');
echo $ok ? "[OK] betterEngine boots on PHP 8\n" : "[FAIL] betterEngine boot\n";
exit($ok ? 0 : 1);
