<?php
/**
 * Created by PhpStorm.
 * User: Hamid
 * Date: 6/11/2016
 * Time: 4:41 PM
 */

namespace betterEngine;

class Event
{
    public  $type;
    public  $time; // real time in game. is between 0-120
    public $player;
    public function __set_player($value){
        $this->player = $value['id'];
    }
    public function __get_player(){
        return $this->player;
    }
    public $team;
    public $otherData;
    public $important =False;
    public $used=False;
    public $startOrEnd=NULL;

    /**
     * Event constructor.
     * @param $type
     * @param $team
     * @param $player
     */
    public function __construct($type, $team, $player=null)
    {
        $this->type = $type;
        $this->team = $team;

        if($player!=null){
            $this->__set_player($player);
        }
    }



    public function getDBOutput(){
        $temp=[
            'userplayer_id' => $this->__get_player(),
            'time'          => $this->time,
        ];
        switch($this->type){
            case EventType::Goal:
                $temp['type']='goal';
                break;
            case EventType::Injury:
                $temp['type']='injury';
                if($this->otherData !== null)
                    $temp['duration']=$this->otherData;
                else
                    $temp['duration']=0;
                break;
            case EventType::Yellowcard:
                $temp['type']='yellowcard';
                $temp['bothcard']=$this->otherData;     //second yellow card
                break;
            case EventType::Redcard:
                $temp['type']='redcard';
                break;
            case EventType::Treatment:
                $temp['type']='treatment';
                break;

			case EventType::Substitution:
				$temp['type']='substitution';
				if (is_array($this->otherData)) {
					if (isset($this->otherData['out_player_id'])) {
						$temp['out_player_id'] = $this->otherData['out_player_id'];
					}
					if (isset($this->otherData['reason'])) {
						$temp['reason'] = $this->otherData['reason'];
					}
				}
				break;

        }
        return $temp;
    }

    public function getBallPossiblePoses($half_i)
    {
        $possibleBallPositions = array(0);
        $teamSide = $this->team==0?-1:1;

        if($half_i==1 or $half_i==3){
            $multiple=-1;
        }else{
            $multiple=1;
        }

        switch($this->type){
            case EventType::Goal:
                $possibleBallPositions = array($multiple*(-$teamSide) * EngineMatch::PitchLength/2);
                break;
            case EventType::Out:
                for($i=0;$i<6;$i++)
                    $possibleBallPositions[$i] = $multiple*$teamSide * EngineMatch::PitchLength/16*$i;
                break;
            case EventType::Offside:
                for($i=0;$i<3;$i++)
                    $possibleBallPositions[$i] = $multiple*(-$teamSide) * EngineMatch::PitchLength/16*($i+4);
                break;
            case EventType::Foul:
                for($i=0;$i<6;$i++)
                    $possibleBallPositions[$i] = $multiple*$teamSide * EngineMatch::PitchLength/16*$i;
                break;
            case EventType::Corner:
                $possibleBallPositions = array($multiple*(-$teamSide) * EngineMatch::PitchLength/2);
                break;
            case EventType::Goalkick:
                $possibleBallPositions = array($multiple*$teamSide * EngineMatch::PitchLength/2);
                break;

            case EventType::Treatment:
            case EventType::Injury:
			case EventType::Substitution:
            case EventType::Yellowcard:
            case EventType::Redcard:
                $possibleBallPositions = FALSE;
                break;
        }
        return $possibleBallPositions;
    }


}
abstract class TeamType
{
    const Home = 0;
    const Away = 1;
}
// Event types with only one parts are representing none_event.
abstract class EventType
{
    const Goal=5;                                                                      // Goal scored
    const Out=6;              //accuracy pass                                //3       // The ball goes for throw
    const Offside=11;         //dexterity and confidence                     //2       // An offside was happened
    const Foul=12;            //amenity bishtar and confidence               //4       // A foul has been committed
    const Treatment=13;                                                                // A player is going for treatment
    const Injury=14;                                                                   // A player is injured badly and needs to go out of the pitch (never happens @ahmadf)
    const ReturnInjury=15;                                                             // The injured player is returning to the pitch
    const Yellowcard=16;                                                               // Someone received yellow card
    const Redcard=17;                                                                  // Someone received red card
	const Substitution=18;                                                             // An in-match substitution happened
    const Corner=20;		   //20  //gktake team harif rabt dare            //2      // corner event
    const Goalkick=21;		   //accuracy shoat rabt dare                     //3      // goalkick event
    const Penalty=22;			//tackling kam bashad   							   // penalty kick in game not end (felan etefagh nemiofte)
    const Time = 23;                                                                   //Just Time and ball key Frame

}
// Enum of event types in events database.
abstract class DBEventType
{
    const kNone     = 'none';
    const kGoal     = 'goal';
    const kOut      = 'out';
    const kCorner   = 'corner';
    const kGkTake   = 'gktake';
    const kFoul     = 'foul';
    const kOffside  = 'offside';

    /**
     * @param $eType EventType
     * @return string
     */
    public static function fromEventType($eType) {
        switch ($eType){
            case EventType::Goal:
                return self::kGoal;
            case EventType::Out:
                return self::kOut;
            case EventType::Offside:
                return self::kOffside;
            case EventType::Foul:
                return self::kFoul;
            case EventType::Treatment:
                return self::kNone;
            case EventType::Injury:
                return self::kNone;
            case EventType::ReturnInjury:
                return self::kNone;
            case EventType::Yellowcard:
                return self::kNone;
            case EventType::Redcard:
                return self::kNone;
			case EventType::Substitution:
				return self::kNone;
            case EventType::Corner:
                return self::kCorner;
            case EventType::Goalkick:
                return self::kGkTake;
            case EventType::Penalty:
                return self::kNone;
            default:
                return self::kNone;
        }
    }
}
