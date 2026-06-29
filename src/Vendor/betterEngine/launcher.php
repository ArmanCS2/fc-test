<?php
namespace betterEngine;

require_once('Helper.php');
require_once('Event.php');
require_once('Match.php');
require_once('MatchEvents.php');
require_once('Team.php');


class launcher
{
    public static $server;

    function calculateEngine($data,$server)
    {
        self::$server=$server;

        $match = new EngineMatch($data);

        return $match->startMatch();
    }
}
