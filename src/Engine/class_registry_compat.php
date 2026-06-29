<?php
declare(strict_types=1);

use App\Engine\ModelAdapter;
use Cake\Log\Log;

if (!class_exists('ClassRegistry', false)) {
    class ClassRegistry
    {
        public static function init(string $model)
        {
            return ModelAdapter::get($model);
        }
    }
}

if (!class_exists('CakeLog', false)) {
    class CakeLog
    {
        public static function write(string $type, string $message): void
        {
            Log::write($type, $message);
        }
    }
}
