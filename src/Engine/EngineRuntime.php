<?php
declare(strict_types=1);

namespace App\Engine;

use Cake\ORM\TableRegistry;

class EngineRuntime
{
    private static bool $booted = false;

    public static function boot(): void
    {
        if (self::$booted) {
            return;
        }

        require_once ROOT . DS . 'src' . DS . 'Engine' . DS . 'class_registry_compat.php';
        require_once ROOT . DS . 'src' . DS . 'Vendor' . DS . 'betterEngine' . DS . 'launcher.php';
        self::defineConstants(false);
        self::$booted = true;
    }

    public static function leagueDivision(int $leagueId): int
    {
        if ($leagueId <= 0) {
            return 0;
        }

        return TableRegistry::getTableLocator()->get('Leagues')->getDivision($leagueId);
    }

    public static function defineConstants(bool $test = false): void
    {
        if (defined('ENGINE_VERSION')) {
            return;
        }

        define('ENGINE_VERSION', 1);
        define('MAXX', 450);
        define('MAXY', 900);
        define('GOALLEN', 100);
        define('CIRCLE_RAD', 92);
        define('PENALTY_AREA', 165);
        define('MAXDIF', 15);
        define('TIME_FACTOR', 6);
        define('GAME_SPEED', 200);
        define('PLAYER_SPEED', 25);
        define('PLAYER_POWER', 2);
        define('PLAYER_ENERGY', 120);
        define('PLAYER_EYESIGHT', MAXDIF * 5);
        define('PLAYER_OUTSIGHT', 30);
        define('BALL_SPEED', 30);
        define('BALANCE_VALUE', 0);
        define('SHOT_ACC', 95);
        define('AWAY_MUL', 1);
        define('FRICTION', 0.85);
        define('TEST_MODE', $test);
    }
}
