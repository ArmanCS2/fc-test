<?php
/**
 * Created by PhpStorm.
 * User: Hamid
 * Date: 6/11/2016
 * Time: 3:06 PM
 */
namespace betterEngine;

class MatchEvents
{

    public function getMatch() {    return $this->match;    }

    private $match;

    private $half;

    /**
     * @var Team
     */
    private $home;
    /**
     * @var Team
     */
    private $away;

    private $leagueDivision;

    private $howR = 3; // how random are number of events the more the more random.
    private $halfTimes = array(EngineMatch::MatchTime, EngineMatch::MatchTime, EngineMatch::OverTime, EngineMatch::OverTime);
    private $halfTimesSum = array(45,90,105,120);
    private $eventCount = array(
        EventType::Out => 3,
        EventType::Offside => 2,
        EventType::Foul => 2,
        EventType::Corner => 3,
        EventType::Goalkick => 3
    );

    private $high_level_events_important_score =
        array(
            EventType::Goal => 90,
            EventType::Foul => 70,
            EventType::Corner => 60,
            EventType::Out => 50,
            EventType::Offside => 30,
            EventType::Goalkick => 0
        );

    private $league_high_level_event_chances =
        array(
            array(  'min'=>1,       //min division
                'max'=>3,       //max division
                'chance'=>100    //chance to make complex event
            ),
            array(  'min'=>4,
                'max'=>10,
                'chance'=>100
            ),
            array(  'min'=>11,
                'max'=>1000,
                'chance'=>100
            )
        );

    const MIN_LEAGUE_DIVISION = 1000;

    private $high_level_events_weight_score =
        array(
            EventType::Out => 30,
            EventType::Foul => 50,
            EventType::Corner => 20,
            EventType::Goalkick => 75,
            // EventType::Penalty => 20   //felan etefagh nemiofte
        );


    private $eventsList_last_index;

    /**
     * @var Event[]
     */
    private $eventsList; // events in oneHalf of the game.
    private $fullEvents;
    private $ignoreClips;
    /**
     * @var Event[]
     */
    private $matchEvents; // get goal events and their time.

    /**
     * MatchEvents constructor.
     * @param $match
     * @param $home
     * @param $away
     * @param $leagueDivision
     */
    public function __construct($match, $home, $away, $leagueDivision)
    {
        $this->eventsList_last_index  = 0;
        $this->match = $match;
        $this->home = $home;
        $this->away = $away;
        $this->leagueDivision = $leagueDivision === 0 ? self::MIN_LEAGUE_DIVISION : $leagueDivision;
        $this->matchEvents = array();
        $this->ignoreClips = array();

        $this->Event = \ClassRegistry::init('Event');
        $this->Event->create();
        $this->Userplayer = \ClassRegistry::init('Userplayer');
        $this->Userplayer->create();

    }

	private function getSafeMatchId()
	{
		if ($this->match instanceof EngineMatch) {
			return (int)$this->match->getMatchId();
		}

		if (is_array($this->match) && isset($this->match['Match']['id'])) {
			return (int)$this->match['Match']['id'];
		}

		return 0;
	}

    public function generateEvents($results)
    {

        $this->fullEvents = array();



        for ($half_i = 0; $half_i < count($results) && $half_i < 4; $half_i++) {  // this is generate per half!!!
            $this->eventsList = array();
            $time = $this->halfTimes[$half_i];

            $this->getNumberOfEvents($results[$half_i], $time); // choose number of events in half.

            $this->mergeEvent($half_i);
            $this->attachClipToEvents($half_i);
            $this->reFormatEvent();

            shuffle($this->eventsList);

            $this->whoDoEvent(); // who do the event
            $this->whoDoEventInClip(); // who do the event in the clip

            $this->eventTime($half_i);
            $this->createBallKeyFrames($half_i);
            $this->addBallKeyFrames($half_i);
            $this->addExtaTime();
            $this->addHalfFlag($half_i);
            $this->addStartGame($half_i);
            $this->fixEventOrderInClip();

            $this->fullEvents = array_merge($this->fullEvents, $this->eventsList);

        }

        return $this->fullEvents;

    }

    private function fixEventOrderInClip(){

        foreach ($this->eventsList as $key=>$events) {
            if(isset($events['clip']) and count($events['events'])>1){

                $startevent     = $events['clip']['Event']['startevent'];
                $startEvent=array();
                $endEvent=array();

                for($i=0; $i < count($events['events']); $i++){
                    $event=$events['events'][$i];


                    $eventType=DBEventType::fromEventType($event->type);


                    if($eventType==$startevent){
                        $event->startOrEnd='start';
                        $startEvent[]=$event;

                        if($eventType=='foul'){
                            for($j=1;$j<=4;$j++){                   //if there was a foul check next events also
                                if(isset($events['events'][$i+$j])){

                                    $secondEvent=$events['events'][$i+$j];

                                    if(in_array($secondEvent->type,array(13,14,15,16,17))){  //yellow card, red card, injury and other possible foul linked event
                                        $startEvent[]=$secondEvent;
                                        $events['events'][$i+$j]->startOrEnd='start';
                                        $events['events'][$i+$j]->used=True;
                                    }
                                }
                            }

                        }


                    }elseif($events['events'][$i]->used!=True){

                        $event->startOrEnd='end';
                        $endEvent[]= $event;

                    }

                }
                $mergedEvent=array_merge($startEvent,$endEvent);

                $this->eventsList[$key]['events'] = $mergedEvent;

            }
        }

    }

    //add an event to start of event as Unity client need it
    private function addStartGame($half_i){

        if($half_i==0){
            $item=array(
                'events'=>  array(
                    (object)array(
                        'time' => 1,
                        'type' => EventType::Time,
                        'half' => 0
                    )
                ),
                'ballKeyFrames' => 0
            );

            array_unshift($this->eventsList , $item);
        }

    }

	private function addHalfFlag($half_i)
	{
		$lastEventTime = null;
		$eventsCount = count($this->eventsList);

		if ($eventsCount > 0) {
			$lastEvent = $this->eventsList[$eventsCount - 1];

			if (
				isset($lastEvent['events']) &&
				isset($lastEvent['events'][0]) &&
				isset($lastEvent['events'][0]->time)
			) {
				$lastEventTime = $lastEvent['events'][0]->time;
			}
		}

		// End marker for current half.
		if ($lastEventTime === null || $lastEventTime < $this->halfTimesSum[$half_i]) {
			$this->eventsList[] = array(
				'events' => array(
					(object) array(
						'time' => $this->halfTimesSum[$half_i],
						'type' => EventType::Time,
						'half' => $half_i,
					)
				),
				'ballKeyFrames' => 0
			);
		}

		// Start marker for next half.
		if ($half_i < 4) {
			$this->eventsList[] = array(
				'events' => array(
					(object) array(
						'time' => $this->halfTimesSum[$half_i],
						'type' => EventType::Time,
						'half' => $half_i + 1,
					)
				),
				'ballKeyFrames' => 0
			);
		}
	}

    private function createBallKeyFrames($half_i)
    {

        foreach ($this->eventsList as $key=>$events) {
            foreach($events['events'] as $event){

                $possibleBallPositions = $event->getBallPossiblePoses($half_i);

                if($possibleBallPositions) {
                    $this->eventsList[$key]['ballKeyFrames'] = $possibleBallPositions[array_rand($possibleBallPositions)];
                }
            }

        }

    }

    /**
     * if two ball key frame has same value add some fake frame in order to make ball move between the events
     */
	private function addBallKeyFrames($half_i){

		$temp = array();

		foreach ($this->eventsList as $key => $events) {
			$temp[] = $events;

			if (
				isset($this->eventsList[$key + 1]['ballKeyFrames']) &&
				isset($this->eventsList[$key]['ballKeyFrames']) &&
				$this->eventsList[$key]['ballKeyFrames'] == $this->eventsList[$key + 1]['ballKeyFrames']
			) {
				$temp[] = array(
					'events' => array(
						(object)array(
							'time' => ($this->eventsList[$key]['events'][0]->time + $this->eventsList[$key + 1]['events'][0]->time) / 2,
							'type' => EventType::Time,
							'half' => $half_i,
						)
					),
					'ballKeyFrames' => rand(-450, 450)
				);
			}
		}

		$this->eventsList = $temp;
	}

    private function addExtaTime(){

        $extraTime=0;

        foreach ($this->eventsList as $key=>$events) {
            foreach($events['events'] as $key2=>$event){

                if(in_array($event->type,array(EventType::Goal , EventType::Foul)) and rand(0,10) <= 7){
                    $extraTime++;
                }
                $this->eventsList[$key]['events'][$key2]->time = $this->eventsList[$key]['events'][$key2]->time + $extraTime;
            }

        }

    }

	private function eventTime($half_i){

		$timeLine = 1;
		$halfTimes = $this->halfTimes[$half_i];
		$eventCount = count($this->eventsList);

		if ($eventCount <= 0) {
			return;
		}

		$eventSpaceLentgh = $halfTimes / $eventCount;

		$machtTimeShift = 0;
		for ($i = 1; $i <= $half_i; $i++) {
			$machtTimeShift += $this->halfTimes[$i];
		}

		foreach ($this->eventsList as $key => $events) {

			$time = Helper::float_rand($timeLine, $timeLine + $eventSpaceLentgh);
			foreach ($events['events'] as $event) {
				$event->time = round($time + $machtTimeShift);
				$event->half = $half_i;
			}

			$timeLine += $eventSpaceLentgh;

			if (isset($events['clip'])) {
				$clipDurationMax = max(1, (int) floor($eventSpaceLentgh));
				$this->eventsList[$key]['clip']['duration'] = rand(1, $clipDurationMax);
			}
		}
	}


    private function attachClipToEvents($half_i){

        $finalEventList=array();

        foreach($this->eventsList as $key=>$event){

            //means not merged before so it a good idea to select clip
            if(isset($event->important) and $event->important) {

                $eventType = DBEventType::fromEventType($event->type);

                //for foul we should set foulkicker as actor. foul is occur by Home but Foulkicker is Away
                if($eventType=='foul'){
                    $actorSide = $event->team==0 ? 'away':'home';
                }else{
                    $actorSide = $event->team==0 ? 'home':'away';
                }


                //$queryResult1  = $this->Event->getEventFromDB('none',NULL, $eventType,$actorSide, $this->ignoreClips); // select clips from database.
                $queryResult2  = $this->Event->getEventFromDB($eventType,$actorSide,array('none','gktake') ,NULL, $this->ignoreClips); // select clips from database.

                $queryResult1=array();
                $queryResultTotal=array_merge($queryResult1,$queryResult2);
                if (count($queryResultTotal) > 0) {

                    shuffle($queryResultTotal);

                    $eventClip = $this->selectClipNew($event, $queryResultTotal, $half_i);      //attach clips to event

                    if ($eventClip) {

                        $this->ignoreClips[] = $eventClip['Event']['id'];

                        $finalEventList[$key]['events'][] = $event;

                        $finalEventList[$key]['clip'] = $eventClip;

                        unset($this->eventsList[$key]);

                    }
                }
            }

        }

        $this->eventsList = array_merge($finalEventList,$this->eventsList);
    }

    private function mergeEvent($half_i){

        $highLevelEventChance = 0;                                             // we fill this with match's league chance.
        foreach ($this->league_high_level_event_chances as $lhle_chance_value){
            if ($lhle_chance_value['min'] <= $this->leagueDivision && $lhle_chance_value['max'] >= $this->leagueDivision){
                $highLevelEventChance = $lhle_chance_value['chance'];          //chance for important event (make complex event)
                break;
            }
        }

        //is it possible to convert this event to important event or not
        foreach ($this->eventsList as $eventKey=>$eventValue) {

            if (Helper::boolRandWithChance($highLevelEventChance)) {                                                        // according to division chance
                if (Helper::boolRandWithChance($this->high_level_events_important_score[$eventValue->type])) {              //according to event chance
                    $this->eventsList[$eventKey]->important=True;
                    $eventListMerges[]=$this->eventsList[$eventKey];
                    continue;
                }
            }

            $eventListNotMerge[]=$this->eventsList[$eventKey];
        }

        if(isset($eventListMerges) and isset($eventListNotMerge) and count($eventListNotMerge)>0){           //if there were some events to merge try to merge them
            shuffle($eventListMerges);
            $finalEventList=array();

            foreach($eventListMerges as $key=>$eventListMerge){
                $keyRand=rand(0,count($eventListNotMerge)-1);

                $selectedToMerge= $eventListNotMerge[$keyRand];

                $eventListMergeType  = DBEventType::fromEventType($eventListMerge->type);
                //$eventListMergeTeam=  $eventListMerge->team==0?'home':'away';
                $selectedToMergeType = DBEventType::fromEventType($selectedToMerge->type);
                $selectedToMergeTeam = $selectedToMerge->team==0?'home':'away';

                //for foul we should set foulkicker as actor. foul is occur by Home but Foulkicker is Away
                if($eventListMergeType=='foul'){
                    $eventListMergeTeam = $eventListMerge->team==0 ? 'away':'home';
                }else{
                    $eventListMergeTeam = $eventListMerge->team==0 ? 'home':'away';
                }

                if($eventListMergeType=='corner'){
                    $eventListMergeType=array('corner','gkout');
                }

                $queryResult          = $this->Event->getEventFromDB($eventListMergeType,$eventListMergeTeam,$selectedToMergeType,$selectedToMergeTeam,$this->ignoreClips); // select clips from database.
                $queryResultReverse   = $this->Event->getEventFromDB($selectedToMergeType,$selectedToMergeTeam,$eventListMergeType,$eventListMergeTeam,$this->ignoreClips); // select clips from database.

                $queryResultTotal=array_merge($queryResult,$queryResultReverse);

                if(count($queryResultTotal)>0){

                    shuffle($queryResultTotal);

                    $mergedEventClip=$this->selectClipNew($eventListMerge,$queryResultTotal,$half_i);      //attach clips to event

                    if($mergedEventClip){

                        $this->ignoreClips[]=$mergedEventClip['Event']['id'];

                        $finalEventList[$key]['events'][]=$eventListMerge;
                        $finalEventList[$key]['events'][]=$selectedToMerge;
                        $finalEventList[$key]['clip']=$mergedEventClip;

                        unset($eventListNotMerge[$keyRand]);
                        unset($eventListMerges[$key]);

                        if(count($eventListNotMerge)==0){           //there is no event in $eventListNotMerge to merge so break from foreach
                            break;
                        }

                        $eventListNotMerge=array_values($eventListNotMerge);    //reindex

                    }
                }

            }

            $this->eventsList= array_merge((array) $finalEventList, (array)$eventListMerges,(array) $eventListNotMerge);
        }


    }

    private function selectClipNew($mainEvent, $eventResultTotal, $half_i){

		$mainEventType = DBEventType::fromEventType($mainEvent->type);

		if ($mainEventType === DBEventType::kFoul) {
			// For foul events, mainEvent->team is the fouled team,
			// but the clip actor side belongs to the fouler team.
			if ($mainEvent->team == TeamType::Home) {
				$actorTeam = 'away';
				$otherTeam = 'home';
			} else {
				$actorTeam = 'home';
				$otherTeam = 'away';
			}
		} else {
			if ($mainEvent->team == TeamType::Home) {
				$actorTeam = 'home';
				$otherTeam = 'away';
			} else {
				$actorTeam = 'away';
				$otherTeam = 'home';
			}
		}

        $actorPlayer=$this->$actorTeam->getCurrentInPlayers();
        $otherPlayer=$this->$otherTeam->getCurrentInPlayers();

        $countActorPlayer=$this->countTeamtPlayer($actorPlayer);
        $countOtherPlayer=$this->countTeamtPlayer($otherPlayer);

        foreach($eventResultTotal as $key=>$event){

            $countActorEventPlayer=$this->countEventPlayer($event['Eventplayer'],'actor');
            $countOtherEventPlayer=$this->countEventPlayer($event['Eventplayer'],'other');

            if($countActorPlayer['total']==$countActorEventPlayer['total'] and $countOtherPlayer['total']==$countOtherEventPlayer['total']) {
                if ($countActorPlayer['DEF'] == $countActorEventPlayer['DEF'] and $countOtherPlayer['DEF'] == $countOtherEventPlayer['DEF']) {

                    $clip                                = $this->calcClipAxisSigns($event, $mainEvent,$half_i);
                    $clip['Event']                       = $this->generateEventPath($event, "http://www.profc.ir/files/animations", "yahoo.com");
                    $clip['Event']['id']                 = $event['Event']['id'];
                    $clip['Event']['startactorside']     = $event['Event']['startactorside'];
                    $clip['Event']['startsubject']       = $event['Event']['startsubject'];
                    $clip['Event']['startobject']        = $event['Event']['startobject'];
                    $clip['Event']['endactorside']       = $event['Event']['endactorside'];
                    $clip['Event']['startevent']         = $event['Event']['startevent'];
                    $clip['Event']['startfoul']          = $event['Event']['startfoul'];
                    $clip['Event']['foulkicker']         = $event['Event']['foulkicker'];
                    $clip['Event']['endevent']           = $event['Event']['endevent'];
                    $clip['Event']['endsubject']         = $event['Event']['endsubject'];
                    $clip['Event']['endobject']          = $event['Event']['endobject'];
                    $clip['selection']                   = $this->selectClipPlayer($actorPlayer,$otherPlayer,$event);

                    return $clip;
                }
            }

        }

        return False;

    }

    private function countTeamtPlayer($players){
        $count = array('GK'=>0,'DEF'=>0,'MID'=>0,'ATT'=>0,'total'=>0);
        foreach ($players as $player){
            if($player['location'] == 'in'){
                $placeX=$player['placex'];
                if($placeX==1){
                    $count['GK']++;
                }elseif(2<=$placeX and $placeX<=3){
                    $count['DEF']++;
                }elseif(4<=$placeX and $placeX<=6){
                    $count['MID']++;
                }elseif(7<=$placeX and $placeX<=8){
                    $count['ATT']++;
                }
                $count['total']++;
            }

        }
        return $count;
    }

    private function countEventPlayer($players,$team){
        $count = array('GK'=>0,'DEF'=>0,'MID'=>0,'ATT'=>0,'total'=>0);
        $team = $team =='actor' ? '_H_' :  '_A_';        //home always is Actor

        foreach ($players as $player){
            if(strpos($player['gname'],$team)!== FALSE) {
                $position = $player['position'];
                if ($position == 'GK') {
                    $count['GK']++;
                } elseif ($position == 'DEF') {
                    $count['DEF']++;
                } elseif ($position == 'MID') {
                    $count['MID']++;
                } elseif ($position == 'ATT') {
                    $count['ATT']++;
                }
                $count['total']++;
            }
        }
        return $count;
    }

    private function selectClipPlayer($actorPlayer,$otherPlayer,$event){

        $placex  = array_column($actorPlayer, 'placex');
        array_multisort($placex, SORT_ASC,$actorPlayer);


        $placex  = array_column($otherPlayer, 'placex');
        array_multisort($placex, SORT_ASC,$otherPlayer);


        foreach($event['Eventplayer'] as $key=>$eventPlayer){

            //as foulkicker we do it
            if($event['Event']['startevent']=='foul'){
                $actorside=$event['Event']['startactorside'] == 'home' ? '_A_' : '_H_';
            }else{
                $actorside=$event['Event']['startactorside'] == 'home' ? '_H_' : '_A_';
            }



            if(strpos($eventPlayer['gname'],$actorside)!== FALSE  ){

                $eventPlayerActor[]=$eventPlayer;

            }else{
                $eventPlayerOther[]=$eventPlayer;
            }

        }

        usort($eventPlayerActor, array(&$this, "cmp"));     //sort event player actor according to GK DEF MID ATT
        usort($eventPlayerOther, array(&$this, "cmp"));     //sort event player other according to GK DEF MID ATT

        foreach($eventPlayerActor as $key1=>$eventActor){

            $selection[]=array(
                'CID'   =>   $actorPlayer[$key1]['id'],
                'GNAME' =>   $eventActor['gname']
            );

        }

        foreach($eventPlayerOther as $key2=>$eventOther){

            $selection[]=array(
                'CID'   =>   $otherPlayer[$key2]['id'],
                'GNAME' =>   $eventOther['gname']
            );
        }

        return $selection;

    }

    function cmp($a, $b)
    {
        $values = array(
            'GK'  => 0,
            'DEF' => 1,
            'MID' => 2,
            'ATT' => 3
        );

        if ($a['position'] == $b['position']) {
            return 0;
        }
        $aValue= $values[$a['position']];
        $bValue= $values[$b['position']];

        return ($aValue < $bValue) ? -1 : 1;
    }

    function multi_array_diff($arraya, $arrayb) {

        foreach ($arraya as $keya => $valuea) {
            if (in_array($valuea, $arrayb)) {
                unset($arraya[$keya]);
            }
        }
        return $arraya;
    }

    private function selectTeamPlayer($teamPlayers, $eventPlayer){

        $eventPlayerPosition=$eventPlayer['position'];
        $eventPlayerPlaceY   = $eventPlayer['verticalpos'];      //'1', '2', '3', '4', '5'
        $eventPlayerPlaceX = $eventPlayer['horizontalpos'];      //'1', '2', '3', '4', '5', '6', '7', '8'
        //$eventPlayerPlaceY=3;
        foreach($teamPlayers as $key=> $player){

            if($player['location'] == 'in'){
                $placeX=$player['placex'];
                if($placeX==1 and $eventPlayerPosition=='GK'){

                    $teamPlayerScore[$key]=$player;
                    $teamPlayerScore[$key]['score']=abs($eventPlayerPlaceY-$player['placey']);
                    return $player;

                }elseif(2<=$placeX and $placeX<=3 and $eventPlayerPosition=='DEF'){
                    if($eventPlayerPlaceY>0){
                        $teamPlayerScore[$key]=$player;
                        $teamPlayerScore[$key]['score']=abs($eventPlayerPlaceY-$player['placey']);
                    }else{
                        return $player;
                    }

                }elseif(4<=$placeX and $placeX<=6 and $eventPlayerPosition=='MID'){

                    if($eventPlayerPlaceY>0){
                        $teamPlayerScore[$key]=$player;
                        $teamPlayerScore[$key]['score']=abs($eventPlayerPlaceY-$player['placey']);
                    }else{
                        return $player;
                    }

                }elseif(7<=$placeX and $placeX<=8 and $eventPlayerPosition=='ATT'){
                    if($eventPlayerPlaceY>0){
                        $teamPlayerScore[$key]=$player;
                        $teamPlayerScore[$key]['score']=abs($eventPlayerPlaceY-$player['placey']);
                    }else{
                        return $player;
                    }
                }

            }

        }

		if (empty($teamPlayerScore)) {
			foreach ($teamPlayers as $player) {
				if ($player['location'] == 'in') {
					return $player;
				}
			}

			return null;
		}

        $score  = array_column($teamPlayerScore, 'score');
        array_multisort($score, SORT_ASC,$teamPlayerScore);

        return $teamPlayerScore[0];

    }

	private function reFormatEvent()
	{
		$events = $this->eventsList;
		$tmpArray = array();

		foreach ($events as $event) {
			if (is_object($event)) {
				$tmpArray[] = array(
					'events' => array($event)
				);
			} else {
				$tmpArray[] = $event;
			}
		}

		$this->eventsList = $tmpArray;
	}

    protected function calcClipAxisSigns($clip,$mainEvent , $half_i){

        $halfSign=$half_i% 2 == 0 ? 1 : -1;

		$mainEventType = DBEventType::fromEventType($mainEvent->type);

		if ($mainEventType === DBEventType::kFoul) {
			// For foul events, mainEvent->team is the fouled team,
			// but clip actor side is based on the fouler team.
			$mainEventSide = $mainEvent->team == 0 ? 'away' : 'home';
		} else {
			$mainEventSide = $mainEvent->team == 0 ? 'home' : 'away';
		}

        if($mainEventType==$clip['Event']['startevent']){
            if($mainEventSide== $clip['Event']['startactorside']){
                $eventSign=1;
            }else{
                $eventSign=-1;
            }
        }else{

            if($mainEventSide== $clip['Event']['endactorside']){
                $eventSign=1;
            }else{
                $eventSign=-1;
            }

        }
        $clipSign = $eventSign * $halfSign;


        $side['HorizontalSign'] = $clipSign;
        return $side;
    }

    protected function generateEventPath($eventItem, $basePath, $baseBackupPath){
        $eventVersion = $eventItem['Event']['ver'];

        if($eventItem['Event']['name']){
            $path=$basePath . '/' . $eventItem['Event']['name'] . '.gob' . '?' . $eventVersion;
        }else{
            $path=$basePath . '/' . $eventItem['Event']['id'] . '.gob' . '?' . $eventVersion;
        }

        $clipPath['path'] = $path;
        $clipPath['backuppath'] =$path;
        return $clipPath;
    }

    private function whoDoEvent()
    {
        $eventListCount = count($this->eventsList);

        for ($i = 0; $i < $eventListCount; $i++) {
            $events = $this->eventsList[$i];
            foreach($events['events'] as $key=>$event){

                switch ($event->type) {
                    case EventType::Goal:
                        if ($event->team == 0) {
                            $player = $this->home->getGoalPlayer();
                        } else {
                            $player = $this->away->getGoalPlayer();
                        }
                        $event->__set_player($player);
                        break;

                    case EventType::Foul:
                        if ($event->team == 0) {
                            $foulOverTeam = 'home';
                            $foulerTeam = 'away';
                        } else {
                            $foulOverTeam = 'away';
                            $foulerTeam = 'home';
                        }
                        $fouler = $this->$foulerTeam->getFoulerPlayer();
						if ($fouler === null) {
							break;
						}
                        $card = $this->$foulerTeam->getCardType($fouler);
						$foulOver = $this->$foulOverTeam->getFoulOverPlayer($fouler['placex']);
						$treatment = $foulOver ? $this->$foulOverTeam->getInjuryType($foulOver) : null;

						$event->__set_player($fouler);
						if ($treatment) {
							$eventTreatment = new Event($treatment['type'], $event->team, $treatment['player']);

							if ($treatment['type'] == EventType::Injury) {
								$eventTreatment->otherData = $treatment['injury'];
							}

							$this->eventsList[$i]['events'][] = $eventTreatment;

							if ($treatment['type'] == EventType::Injury && !empty($treatment['replacement'])) {
								$substitutionEvent = new Event(EventType::Substitution, $event->team, $treatment['replacement']);
								$substitutionEvent->otherData = array(
									'out_player_id' => $treatment['player']['id'],
									'reason' => 'injury'
								);
								$this->eventsList[$i]['events'][] = $substitutionEvent;
							}
						}

                        if ($card[0]) {
                            $eventCard = new Event($card[0], $event->team == 0 ? 1 : 0, $fouler);
                            $eventCard->otherData = $card[1];               //if the value set to 1, player get the second yellow card
                            $this->eventsList[$i]['events'][] = $eventCard;

                        }
                        break;

                    case EventType::Corner:
                        $cornerSide= (rand(1, 2) == 1 ? 'LC' : 'RC');
                        if ($event->team == 0) {
                            $player = $this->home->getCornerPlayer($cornerSide);
                        } else {
                            $player = $this->away->getCornerPlayer($cornerSide);
                        }

                        $event->__set_player($player);
                        $event->otherData =$cornerSide;
                        break;

                    case EventType::Out:
                        if ($event->team == 0) {
                            $player = $this->home->getOutPlayer();
                        } else {
                            $player = $this->away->getOutPlayer();
                        }
                        $event->__set_player($player);
                        break;
                }
            }
        }
    }

    private function whoDoEventInClip(){

        foreach($this->eventsList as $key=>$event){
            if(isset($event['clip'])){

                switch ($event['clip']['Event']['startevent']) {
                    case 'foul':        //short free kick - long free kick - penalty
                        if($event['clip']['Event']['foulkicker']) {
                            $startFoulEvent    = $event['clip']['Event']['startfoul'];
                            $foulKickerName    = $event['clip']['Event']['foulkicker'];
                            $foulOverTeam    = $event['events'][0]->team;

                            if($foulOverTeam == TeamType::Home){
                                $foulOverTeam='home';
                            }else{
                                $foulOverTeam='away';
                            }

                            if($startFoulEvent=="shortfreekick"){
                                $whoDoTheEventId = $this->$foulOverTeam->getFoulKickerPlayer('SFK')['id'];
                            }elseif($startFoulEvent=="longfreekick"){
                                $whoDoTheEventId = $this->$foulOverTeam->getFoulKickerPlayer('LFK')['id'];
                            }else{ //penalty
                                $whoDoTheEventId = $this->$foulOverTeam->getFoulKickerPlayer('PK')['id'];
                            }

                            if(!isset($whoDoTheEventId)){

								\CakeLog::write(
									'warning',
									'MatchEvents foul kicker not resolved, fallback to SFK. ' .
									'match_id=' . $this->getSafeMatchId() .
									' eventsListKey=' . $key .
									' foulOverTeam=' . $foulOverTeam .
									' startFoulEvent=' . $startFoulEvent .
									' foulKickerName=' . $foulKickerName
								);

                                $whoDoTheEventId = $this->$foulOverTeam->getFoulKickerPlayer('SFK')['id'];
                            }
                            $this->findInSelection($event['clip']['selection'],$foulKickerName,$whoDoTheEventId,$key);
                        }

                        break;

                    case 'corner':      //choose side corner from team strategy (LC,RC)
                        if($event['clip']['Event']['startsubject']){
                            //swap the element of event as they are reverse
                            if($event['events'][0]->type != EventType::Corner){
                                $temp=$event['events'][0];
                                $event['events'][0]=$event['events'][1];
                                $event['events'][1]=$temp;
                            }

                            $startSubjectName    = $event['clip']['Event']['startsubject'];
                            $whoDidTheEventId    = $event['events'][0]->player;

                            if(!isset($whoDidTheEventId)){
                                if($event['events'][1]->type == EventType::Corner){     //if the last event was corner bring it to first (both events are corner in this situation)
                                    $temp=$event['events'][0];
                                    $event['events'][0]=$event['events'][1];
                                    $event['events'][1]=$temp;
                                }
                                $whoDidTheEventId    = $event['events'][0]->player;
                            }

							if (!isset($whoDidTheEventId)) {
								$eventTypes = array();
								$eventPlayers = array();

								foreach ($event['events'] as $clipEvent) {
									if (is_object($clipEvent)) {
										$eventTypes[] = isset($clipEvent->type) ? $clipEvent->type : null;
										$eventPlayers[] = isset($clipEvent->player) ? $clipEvent->player : null;
									}
								}

								\CakeLog::write(
									'warning',
									'MatchEvents corner actor not found. ' .
									'match_id=' . $this->getSafeMatchId() .
									' eventsListKey=' . $key .
									' startSubjectName=' . $startSubjectName .
									' clipEventId=' . (isset($event["clip"]["Event"]["id"]) ? $event["clip"]["Event"]["id"] : 0) .
									' eventTypes=' . json_encode($eventTypes) .
									' eventPlayers=' . json_encode($eventPlayers)
								);

								continue 2;
							}

                            $this->findInSelection($event['clip']['selection'],$startSubjectName,$whoDidTheEventId,$key);

                        }
                        break;
                }

                switch ($event['clip']['Event']['endevent']) {

					case 'goal':
						if ($event['clip']['Event']['endsubject']) {

							$endSubjectName = $event['clip']['Event']['endsubject'];
							$whoDidTheEventId = $this->findEventPlayerIdByType($event['events'], EventType::Goal);

							if ($whoDidTheEventId !== null) {
								$this->findInSelection(
									$event['clip']['selection'],
									$endSubjectName,
									$whoDidTheEventId,
									$key
								);
							} else {
								\CakeLog::write(
									'debug',
									'MatchEvents goal clip actor not found. match_id=' .
									$this->getSafeMatchId() .
									' eventsListKey=' . $key .
									' endSubject=' . $endSubjectName
								);
							}
						}
						break;
                }
            }
        }
    }

	private function findEventPlayerIdByType($events, $eventType)
	{
		foreach ($events as $event) {
			if (is_object($event) && (int)$event->type === (int)$eventType && !empty($event->player)) {
				return (int)$event->player;
			}
		}

		return null;
	}

	private function findInSelection($selection, $subjectName, $whoDidTheEventId, $eventsListKey)
	{
		$find = array();

		foreach ($selection as $key => $select) {
			if ($select['GNAME'] == $subjectName) {
				$find['subjectName']['key'] = $key;
			}

			if ((int)$select['CID'] === (int)$whoDidTheEventId) {
				$find['whoDidTheEventId']['key'] = $key;
			}
		}

		if (
			!isset($find['subjectName']['key']) ||
			!isset($find['whoDidTheEventId']['key'])
		) {
			\CakeLog::write(
				'debug',
				'MatchEvents findInSelection failed. match_id=' .
				$this->getSafeMatchId() .
				' eventsListKey=' . $eventsListKey .
				' subjectName=' . $subjectName .
				' whoDidTheEventId=' . (int)$whoDidTheEventId
			);

			return false;
		}

		$subjectNameKey = $find['subjectName']['key'];
		$whoDidTheEventIdKey = $find['whoDidTheEventId']['key'];

		$CID1 = $this->eventsList[$eventsListKey]['clip']['selection'][$subjectNameKey]['CID'];
		$CID2 = $this->eventsList[$eventsListKey]['clip']['selection'][$whoDidTheEventIdKey]['CID'];

		// swap them
		$this->eventsList[$eventsListKey]['clip']['selection'][$subjectNameKey]['CID'] = $CID2;
		$this->eventsList[$eventsListKey]['clip']['selection'][$whoDidTheEventIdKey]['CID'] = $CID1;

		return true;
	}

    private function getNumberOfEvents($result, $time)
    {
        $this->eventsList = array();

        for ($i = 0; $i < $result['goalshome']; $i++) {
            array_push($this->eventsList, new Event(EventType::Goal, TeamType::Home));
        }
        for ($i = 0; $i < $result['goalsaway']; $i++) {
            array_push($this->eventsList, new Event(EventType::Goal, TeamType::Away));
        }

        foreach ($this->eventCount as $keyEventType => $value) {
            $EventNum = $this->getNumberOfEventForTeam($keyEventType, $time);
            foreach ($EventNum as $eType => $eNum) {

                for ($j = 0; $j < 2; $j++) {
                    for ($i = 0; $i < $eNum[$j]; $i++) {
                        $ev = new Event($eType, $j);
                        array_push($this->eventsList, $ev);
                    }
                }
            }
        }
    }

    private function getCommitedCountByChance($chance, $maxCount)
    {
        $amount = 1.0 / $maxCount;

        return round(Helper::clamp(Helper::nrand($chance / $amount, $maxCount / $this->howR), 0, $maxCount));
    }

    private function getNumberOfEventForTeam($eventType, $time)
    {
        $correctFactor = $time / EngineMatch::MatchTime;  // for less events in extra time;
        switch ($eventType) {
            case EventType::Out:
                $outHome = $this->getCommitedCountByChance($this->home->getOverallOutPossibility(), $this->eventCount[EventType::Out] * $correctFactor);
                $outAway = $this->getCommitedCountByChance($this->away->getOverallOutPossibility(), $this->eventCount[EventType::Out] * $correctFactor);

                return array(
                    EventType::Out => array(
                        TeamType::Home => $outAway,
                        TeamType::Away => $outHome,  // the out is for other team.
                    )
                );
                break;
            case EventType::Offside:
                $offsideHomeCommited = $this->getCommitedCountByChance($this->home->getOverallOffsidePossibility(), $this->eventCount[EventType::Offside] * $correctFactor);
                $offsideAwayCommited = $this->getCommitedCountByChance($this->away->getOverallOffsidePossibility(), $this->eventCount[EventType::Offside] * $correctFactor);

                return array(
                    EventType::Offside => array(
                        TeamType::Home => $offsideHomeCommited,
                        TeamType::Away => $offsideAwayCommited,
                    )
                );
                break;
            case EventType::Foul:
                $foulHomeCommited = $this->getCommitedCountByChance($this->home->getOverallFoulChance(), $this->eventCount[EventType::Foul] * $correctFactor);
                $foulAwayCommited = $this->getCommitedCountByChance($this->away->getOverallFoulChance(), $this->eventCount[EventType::Foul] * $correctFactor);

                return array(
                    EventType::Foul => array(
                        TeamType::Home => round($foulAwayCommited),
                        TeamType::Away => round($foulHomeCommited),
                    ),
                );
                break;
            case EventType::Corner:
                $cornerHomeCommited = $this->getCommitedCountByChance($this->home->getOverallCornerChance(), $this->eventCount[EventType::Corner] * $correctFactor);
                $cornerAwayCommited = $this->getCommitedCountByChance($this->away->getOverallCornerChance(), $this->eventCount[EventType::Corner] * $correctFactor);

                return array(
                    EventType::Corner => array(
                        TeamType::Home => $cornerAwayCommited, // it is correct.
                        TeamType::Away => $cornerHomeCommited, // it depends on the opposite team ability
                    )
                );
                break;
            case EventType::Goalkick:
                $goalkickHomeCommited = $this->getCommitedCountByChance($this->home->getOverallGoalKickChance(), $this->eventCount[EventType::Goalkick] * $correctFactor);
                $goalkickAwayCommited = $this->getCommitedCountByChance($this->away->getOverallGoalKickChance(), $this->eventCount[EventType::Goalkick] * $correctFactor);

                return array(
                    EventType::Goalkick => array(
                        TeamType::Home => $goalkickAwayCommited,
                        TeamType::Away => $goalkickHomeCommited, // it depends on the opposite team ability
                    )
                );
                break;
        }
        return null;
    }

}
