<?php

namespace betterEngine;


class OutputGenerator
{

    private $home;
    private $away;


    /**
     * OutputGenerator constructor.
     * @param Team $home
     * @param Team $away
     */
    public function __construct(Team $home, Team $away)
    {
        $this->home = $home;
        $this->away = $away;
    }



    public function generateOutputFile($events)
    {
        $data = array(
            "home" => $this->home->getTeamInfo(),
            "away" => $this->away->getTeamInfo(),
            "events" => array(),
        );
        $data['events'] = $events;

        $this->writeToFile($data);
    }


    private function writeToFile($data)
    {
		//TODO i think we can remove if condtion and use WWW_ROOT in server also
        if(launcher::$server){
            $webRootPath="/var/www/clients/client0/web9/web/";
        }else{
            $webRootPath=WWW_ROOT;
        }

/*		if (defined('WWW_ROOT')) {
			$webRootPath = rtrim(WWW_ROOT, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
		} elseif (defined('APP')) {
			$webRootPath = APP . 'webroot' . DS;
		} elseif (!empty($_SERVER['DOCUMENT_ROOT'])) {
			$webRootPath = rtrim($_SERVER['DOCUMENT_ROOT'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
		} else {
			throw new RuntimeException('Unable to detect web root path.');
		}*/

        @mkdir($webRootPath . DS . "files");
        @mkdir($webRootPath . DS . "files" . DS . "matches");
        @mkdir($webRootPath . DS . "files" . DS . "matches" . DS . EngineMatch::$match['season']);
        @mkdir($webRootPath . DS . "files" . DS . "matches" . DS . EngineMatch::$match['season'] . DS . EngineMatch::$match['matchtype']);
        $f = fopen($webRootPath . DS . "files" . DS . "matches" . DS . EngineMatch::$match['season'] . DS . EngineMatch::$match['matchtype'] . DS . EngineMatch::$match['id'], "w+") or die("Unable to open file!");

        fputs($f, json_encode($data));  // @ahmadf added this parsedata inorder to reduse saved file size and to be able to decode in unity.

        fclose($f);
    }

}
