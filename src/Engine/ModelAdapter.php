<?php
declare(strict_types=1);

namespace App\Engine;

use Cake\ORM\TableRegistry;

class ModelAdapter
{
    private static array $instances = [];

    public static function get(string $name): object
    {
        if (!isset(self::$instances[$name])) {
            switch ($name) {
                case 'Event':
                    self::$instances[$name] = new EventClipAdapter();
                    break;
                case 'Userplayer':
                    self::$instances[$name] = new UserplayerStubAdapter();
                    break;
                default:
                    throw new \InvalidArgumentException('Unsupported legacy model: ' . $name);
            }
        }

        return self::$instances[$name];
    }
}

class EventClipAdapter
{
    public function create(): void
    {
    }

    public function getEventFromDB(
        $startEvent,
        $startActorSide,
        $endEvent,
        $endActorSide,
        array $excludeIds = [],
        int $verify = 1
    ): array {
        return TableRegistry::getTableLocator()->get('Events')->getEventFromDB(
            (string)$startEvent,
            (string)$startActorSide,
            $endEvent,
            $endActorSide,
            $excludeIds
        );
    }
}

class UserplayerStubAdapter
{
    public function create(): void
    {
    }
}
