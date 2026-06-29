<?php
/**
 * Created by PhpStorm.
 * User: Hamid
 * Date: 6/11/2016
 * Time: 2:42 PM
 */

namespace betterEngine;


class Team
{
    private $team;
    private $teamStrategy;
    private $originalPlayers;
    private $originalInPlayers = null;
    private $isHome;
    private $decayCoef = 0.25;  //condition decrease
    private $recoverCoef = 0.2;  //recover condition between 2half also after match
	private $engineSubstituteCount = 0;

    const FORM_COND_MIN_IMPACT = -1;
    const FORM_COND_MAX_IMPACT = +1;
	const MAX_AUTO_SUBSTITUTIONS = 3;


    /**
     * Team constructor.
     * @param $team
     * @param $isHome
     */
    public function __construct($team, $isHome = false)
    {
        $this->team = $team;
        $this->originalPlayers = $team['Userplayer'];
        $this->teamStrategy    = $this->team['Teamstrategy'];
        foreach($this->originalPlayers as $key=>$value){
            $this->originalPlayers[$key]['overallpower'] = $this->userplayerOverallPowerCalculator($value);
        }
        $this->isHome = $isHome;
    }

    /**
     * bring the tactic parameters in the team power defense and offense
     *
     * @return float|int
     */
    public function defensivePower()
    {
        $p = $this->getDefensivePlayersRawPower();
        $p *= (1 + ((20 - $this->team['Teamstrategy']['attdef']
                    + $this->team['Teamstrategy']['plsupport']
                    + $this->team['Teamstrategy']['suprange']
                    + $this->team['Teamstrategy']['pressing'] - 40) / 160.0));
        return $p;
    }

    public function offensivePower()
    {
        $p = $this->getOffensivePlayersRawPower();
        $p *= (1 + (($this->team['Teamstrategy']['attdef']
                    + 20 - $this->team['Teamstrategy']['defline']
                    + $this->team['Teamstrategy']['pressing'] - 30) / 120.0));
        return $p;
    }


	private function getPlayerInfo($playerId, $mustBeIn = false)
	{
		foreach ($this->team['Userplayer'] as $player) {
			if ((int)$player['id'] !== (int)$playerId) {
				continue;
			}

			if ($mustBeIn && $player['location'] !== 'in') {
				return null;
			}

			return $player;
		}

		return null;
	}

    public function getOriginalInPlayers(){
        if($this->originalInPlayers == null){
            $this->originalInPlayers = array();
            foreach($this->originalPlayers as $oPlayer)
                if($oPlayer['location'] == 'in')
                    array_push($this->originalInPlayers, $oPlayer);
        }
        return $this->originalInPlayers;
    }

	public function getCurrentInPlayers()
	{
		$inPlayers = array();

		foreach ($this->team['Userplayer'] as $player) {
			if ($player['location'] === 'in') {
				$inPlayers[] = $player;
			}
		}

		return $inPlayers;
	}

    public function formConditionPower(){
        $playerCondition = $this->getPlayersRawCondition();
        $playerForm = $this->getPlayersRawForm();
        $playerFormCondition = ($playerForm * 10) + $playerCondition;
        // 280 is min for $playerFormCondition 70 is min for ($playerForm * 10) and 210 is for condition min.
        // 1650 is max for $playerFormCondition 550 is max for ($playerForm* 10) and 1100 us fir condition min.
        return Helper::toNewRange($playerFormCondition, 280, 1650, self::FORM_COND_MIN_IMPACT, self::FORM_COND_MAX_IMPACT);
    }



    /**
     * calculate team power offense
     *
     * @return float|int
     */
	private function getOffensivePlayersRawPower()
	{
		$result = 0;

		foreach ($this->team['Userplayer'] as $player) {
			$pos = (int)$player['placex'];

			// Only players currently on the pitch must affect team power.
			if ($player['location'] !== 'in' || $pos <= 0) {
				continue;
			}

			if ($pos >= 5) {
				$result += $this->userplayerOverallPowerCalculator($player);
			}
		}

		return $result;
	}

    /**
     * calculate team power defense
     *
     * @return float|int
     */
	private function getDefensivePlayersRawPower()
	{
		$result = 0;

		foreach ($this->team['Userplayer'] as $player) {
			$pos = (int)$player['placex'];

			// Only players currently on the pitch must affect team power.
			if ($player['location'] !== 'in' || $pos <= 0) {
				continue;
			}

			if ($pos < 5) {
				$result += $this->userplayerOverallPowerCalculator($player);
			}
		}

		return $result;
	}



    private function getPlayersRawCondition(){
        $sCond = 0;
        foreach($this->team['Userplayer'] as $player){
            if($player['location'] == 'in')
                $sCond += $player['cond'];
        }
        return $sCond;
    }

    private function getPlayersRawForm(){
        $sForm = 0;
        foreach ($this->team['Userplayer'] as $player){
            if($player['location'] == 'in')
                $sForm += $player['form'];
        }
        return $sForm;
    }

    /**
     * calculate power user player base on position in pitch
     *
     * @param $userplayerData
     * @return float
     */
    private function userplayerOverallPowerCalculator($userplayerData)
    {

        $userplayerOverall = 0;
        $abilities = "pacc+ dexterity+ stamina+ balance+ teamwork+ ";


        if ($userplayerData['placex'] == 1) {
            $position = "GK";
        } elseif ($userplayerData['placex'] <= 3) {
            $position = "DEF";
        } elseif ($userplayerData['placex'] <= 6) {
            $position = "MID";
        } else {
            $position = "ATT";
        }

        switch ($position) {
            case 'GK' :
                $abilities .= "gktake+ gkreflex+ gkhandle+ gkthrow";
                break;

            case 'DEF' :
                $abilities .= "speed+ tackling+ control+ marking";
                break;

            case 'MID' :
                $abilities .= "speed+ curve+ placekick+ playmaking";
                break;

            case 'ATT' :
                $abilities .= "speed+ power+ accuracy+ placekick";
                break;
        }


        $abilitiesArray = explode('+ ', $abilities);

        foreach ($abilitiesArray as $key => $value) {
            $userplayerOverall += $userplayerData["$value"];
        }
        $betterOveral = exp(($userplayerOverall - 250) / 750) * $userplayerOverall;
        $normalR = ($betterOveral - 250) / 2200;
        $normalR *= ($userplayerData['cond'] / 200 + .5) * (1 + ($userplayerData['form'] - 3) / 8);
        return $normalR;
    }

    public function playerPowerAfterTime($time)
    {
        $this->calculatePlayersDecay($time);
        $this->calculatePlayerRecover($time / 3);
    }


    private function calculatePlayersDecay($time, $players = null)
    {
        $overalPowerUsage = ($this->team['Teamstrategy']['plsupport'] + $this->team['Teamstrategy']['suprange'] + $this->team['Teamstrategy']['pressing']) / 3; //between 0 to 20
        if (isset($players)) {
            foreach ($players as $k => $userplayer) {
                if ($userplayer['location'] == 'in') {
                    $pDecay = $this->decayCoef - ($userplayer['stamina'] / 100 * $this->decayCoef / 2);

                    $players[$k]['cond'] -= $time * $pDecay;
                    $players[$k]['cond'] -= $overalPowerUsage / 100 * $time;
                }
            }
            return $players;
        } else {
            foreach ($this->team['Userplayer'] as $k => $userplayer) {
                if ($userplayer['location'] == 'in') {

                    $pDecay = $this->decayCoef - ($userplayer['stamina'] / 100 * $this->decayCoef / 2);

                    $this->team['Userplayer'][$k]['cond'] -= $time * $pDecay;
                    $this->team['Userplayer'][$k]['cond'] -= $overalPowerUsage / 100 * $time;
                    $newCond=$this->team['Userplayer'][$k]['cond'];
                    if($newCond>100){
                       // \CakeLog::write('debug', "new cond is $newCond cond pDecay is $pDecay ------ overalPowerUsage is $overalPowerUsage ");
                    }
                }
            }
            return null;
        }
    }

    private function calculatePlayerRecover($time, $players = null)
    {
        $recoveryInc = 1;
        if ($this->isHome && isset($this->team['User']['Userbuilding']['Userstadium']['Dressing']['recover_energy'])) {
            $recoveryInc += (int)$this->team['User']['Userbuilding']['Userstadium']['Dressing']['recover_energy']/10;
        }
        if (isset($players)) {
            foreach ($players as $k => $userplayer) {
                if ($userplayer['location'] == 'in') {
                    $players[$k]['cond'] += $time * $this->recoverCoef * $recoveryInc;
                }
            }
            return $players;
        } else {
            foreach ($this->team['Userplayer'] as $k => $userplayer) {
                if ($userplayer['location'] == 'in') {
                    $this->team['Userplayer'][$k]['cond'] += $time * $this->recoverCoef * $recoveryInc;

                    if($this->team['Userplayer'][$k]['cond']>100){
                       //  \CakeLog::write('debug', "more than 100 cond recoveryInc is $recoveryInc");
                    }

                }
            }
            return null;
        }
    }

    public function getOverallOutPossibility()
    {
        $result = 0;
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                $result += ($player['pacc'] / 100);
            }
        }
        $result /= 11.0;
        return 1 - $result;
    }

    public function getOverallOffsidePossibility()
    {
        $result = 0;
        foreach ($this->team['Userplayer'] as $k => $player) {
            $pos = (int)$player['placex'];
            if ($pos > 6) {
                $result += (1 - ($player['dexterity'] + $player['confidence']) / 200);
            }
        }
        $result /= 3.0;
        return $result;
    }

    public function getOverallCornerChance()
    {
        $result = 0;
        foreach ($this->team['Userplayer'] as $k => $player) {
            $pos = (int)$player['placex'];
            if ($pos == 1) {
                $result = (1 - ($player['gktake']) / 100);
            }
        }
        return $result;
    }

    public function getOverallGoalKickChance()
    {
        $result = 0;
        foreach ($this->team['Userplayer'] as $k => $player) {
            $pos = (int)$player['placex'];
            if ($pos > 6) {
                $result += (1 - ($player['accuracy']) / 100);
            }
        }
        $result /= 3.0;
        return $result;
    }

    public function getOverallFoulChance()
    {
        $weather=EngineMatch::$match['weather'];
        $increaseChance=EngineMatch::$foulWeatherChance[$weather];
        $result = 0;
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                $result += ($player['amenity'] + $player['confidence']) / 200;
            }
        }

        $result /= 11.0;
        return (1 - $result+$increaseChance/100);
    }

    public function getTeamInfo()
    {
        return array(
            'id' => $this->team['id'],
            'user_id' => $this->team['user_id'],
            'name' => $this->team['name']
        );
    }

    public function getGoalPlayer()
    {
        $playerGoalChance = array(
            'DEF' => 1,
            'MID' => 2,
            'ATT' => 3,
            'GK' => 0
        );
        $playerArray = array();
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                for ($j = 0; $j < $playerGoalChance[$player['position']]; $j++) {
                    array_push($playerArray, $player);
                }
            }
        }
        return $playerArray[array_rand($playerArray)];
    }

    public function getOutPlayer()
    {
        $playerOutChance = array(
            'DEF' => 3,
            'MID' => 3,
            'ATT' => 1,
            'GK' => 0
        );
        $playerArray = array();
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                for ($j = 0; $j < $playerOutChance[$player['position']]; $j++) {
                    array_push($playerArray, $player);
                }
            }
        }
        return $playerArray[array_rand($playerArray)];
    }

    public function getCornerPlayer($cornerSide)
    {

        if($this->teamStrategy[$cornerSide]>0){

            $playerId=$this->teamStrategy[$cornerSide];
			$playerInfo = $this->getPlayerInfo($playerId, true);
            if($playerInfo) //maybe chosen player by user is not available right now for any reason
                return $playerInfo;

			// if the team has a player in team strategy but it is not in the current in-pitch lineup log it.
			\CakeLog::write(
				'debug',
				sprintf(
					'betterEngine getCornerPlayer fallback: strategy player not found in current in-pitch players. team_id=%s strategy=%s player_id=%s',
					isset($this->team['id']) ? $this->team['id'] : 'unknown',
					$cornerSide,
					$playerId
				)
			);

        }

        $playerCorneChance = array(
            'DEF' => 1,
            'MID' => 4,
            'ATT' => 1,
            'GK' => 0
        );

        $playerArray = array();
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                for ($j = 0; $j < $playerCorneChance[$player['position']]; $j++) {
                    array_push($playerArray, $player);
                }
            }
        }
        $selectedPlayer=$playerArray[array_rand($playerArray)];

        return $selectedPlayer;

    }

	public function getFoulKickerPlayer($foulEventType)
	{
		if (!empty($this->teamStrategy[$foulEventType]) && $this->teamStrategy[$foulEventType] > 0) {
			$playerId = $this->teamStrategy[$foulEventType];
			$selectedPlayer = $this->getPlayerInfo($playerId, true);

			if ($selectedPlayer) {
				return $selectedPlayer;
			}

			//if the team has a player in team strategy but it is not in the team log it.
			\CakeLog::write(
				'debug',
				sprintf(
					'betterEngine getFoulKickerPlayer fallback: strategy player not found in match players. team_id=%s strategy=%s player_id=%s',
					isset($this->team['id']) ? $this->team['id'] : 'unknown',
					$foulEventType,
					$playerId
				)
			);
		}

		$playerFoulChance = array(
			'DEF' => 1,
			'MID' => 2,
			'ATT' => 4,
			'GK' => 0
		);

		$playerArray = array();
		foreach ($this->team['Userplayer'] as $k => $player) {
			if ($player['location'] == 'in') {
				for ($j = 0; $j < $playerFoulChance[$player['position']]; $j++) {
					array_push($playerArray, $player);
				}
			}
		}

		$selectedPlayer = $playerArray[array_rand($playerArray)];

		return $selectedPlayer;
	}

    public function getFoulerPlayer()
    {
        $inPlayers = array();
        foreach ($this->team['Userplayer'] as $k => $player) {
            if ($player['location'] == 'in') {
                array_push($inPlayers, $player);
            }
        }
        usort($inPlayers, function ($a, $b) {
            $first = ($a['amenity'] * 5 + $a['confidence']) / 6;
            $second = ($b['amenity'] * 5 + $b['confidence']) / 6;
            if ($first == $second) {
                return 0;
            }
            return   $first > $second ? 1 : -1;
        });

		if (empty($inPlayers)) {
			return null;
		}

		$maxIndex = min(3, count($inPlayers) - 1);
		$fouler = $inPlayers[rand(0, $maxIndex)];

        return $fouler;
    }

	private function getDeclaredPositionPower($player)
	{
		$power = 0;
		$abilities = array('pacc', 'dexterity', 'stamina', 'balance', 'teamwork');

		switch ($player['position']) {
			case 'GK':
				$abilities = array_merge($abilities, array('gktake', 'gkreflex', 'gkhandle', 'gkthrow'));
				break;

			case 'DEF':
				$abilities = array_merge($abilities, array('speed', 'tackling', 'control', 'marking'));
				break;

			case 'MID':
				$abilities = array_merge($abilities, array('speed', 'curve', 'placekick', 'playmaking'));
				break;

			case 'ATT':
			default:
				$abilities = array_merge($abilities, array('speed', 'power', 'accuracy', 'placekick'));
				break;
		}

		foreach ($abilities as $ability) {
			$power += isset($player[$ability]) ? (float)$player[$ability] : 0;
		}

		$condFactor = ((float)$player['cond'] / 200) + 0.5;
		$formFactor = 1 + (((float)$player['form'] - 3) / 8);

		return $power * $condFactor * $formFactor;
	}

	private function getAvailableBenchPlayers($preferredPosition = null)
	{
		$benchPlayers = array();

		foreach ($this->team['Userplayer'] as $player) {
			if ($player['location'] !== 'bench') {
				continue;
			}

			if ((int)$player['injury'] !== 0) {
				continue;
			}

			if (!empty($player['suspended'])) {
				continue;
			}

			$player['_preferred_position'] = ($preferredPosition !== null && $player['position'] === $preferredPosition) ? 1 : 0;
			$player['_bench_power'] = $this->getDeclaredPositionPower($player);

			$benchPlayers[] = $player;
		}

		usort($benchPlayers, function ($a, $b) {
			if ($a['_preferred_position'] !== $b['_preferred_position']) {
				return ($a['_preferred_position'] > $b['_preferred_position']) ? -1 : 1;
			}

			if ($a['_bench_power'] == $b['_bench_power']) {
				return ((int)$a['id'] < (int)$b['id']) ? -1 : 1;
			}

			return ($a['_bench_power'] > $b['_bench_power']) ? -1 : 1;
		});

		return $benchPlayers;
	}

	private function autoSubstituteOutPlayer($outPlayerBeforeOut)
	{
		if ($this->engineSubstituteCount >= self::MAX_AUTO_SUBSTITUTIONS) {
			\CakeLog::write(
				'debug',
				sprintf(
					'betterEngine auto substitute skipped: max substitutions reached. team_id=%s out_player_id=%s',
					isset($this->team['id']) ? $this->team['id'] : 'unknown',
					isset($outPlayerBeforeOut['id']) ? $outPlayerBeforeOut['id'] : 'unknown'
				)
			);
			return null;
		}

		$benchPlayers = $this->getAvailableBenchPlayers($outPlayerBeforeOut['position']);

		if (empty($benchPlayers)) {
			\CakeLog::write(
				'debug',
				sprintf(
					'betterEngine auto substitute skipped: no healthy bench player found. team_id=%s out_player_id=%s preferred_position=%s',
					isset($this->team['id']) ? $this->team['id'] : 'unknown',
					isset($outPlayerBeforeOut['id']) ? $outPlayerBeforeOut['id'] : 'unknown',
					isset($outPlayerBeforeOut['position']) ? $outPlayerBeforeOut['position'] : 'unknown'
				)
			);
			return null;
		}

		$replacement = $benchPlayers[0];
		$replacement['location'] = 'in';
		$replacement['placex'] = $outPlayerBeforeOut['placex'];
		$replacement['placey'] = $outPlayerBeforeOut['placey'];
		$replacement['iscaptain'] = !empty($outPlayerBeforeOut['iscaptain']) ? 1 : 0;

		$this->updatePlayer($replacement);
		$this->ensureActiveCaptain();
		$this->engineSubstituteCount++;
		return $replacement;
	}

	public function getFoulOverPlayer($placex)
	{
		$placex = 8 - $placex;
		$nearPlayers = array();
		$inPlayers = array();

		foreach ($this->team['Userplayer'] as $player) {
			if ($player['location'] !== 'in') {
				continue;
			}

			$inPlayers[] = $player;

			if ($player['placex'] == $placex || $player['placex'] == $placex - 1 || $player['placex'] == $placex + 1) {
				$nearPlayers[] = $player;
			}
		}

		if (count($nearPlayers) == 0) {
			$nearPlayers = $inPlayers;
		}

		if (count($nearPlayers) == 0) {
			\CakeLog::write(
				'debug',
				sprintf(
					'betterEngine getFoulOverPlayer failed: no in-pitch player found. team_id=%s requested_placex=%s',
					isset($this->team['id']) ? $this->team['id'] : 'unknown',
					$placex
				)
			);
			return null;
		}

		return $nearPlayers[array_rand($nearPlayers)];
	}

	public function getInjuryType($player)
	{
		$reducedinjury = 0;
		if (isset($this->team['User']['Userstaff']['Bodybuildingtrainer']['reduce_injury'])) {
			$reducedinjury = $this->team['User']['Userstaff']['Bodybuildingtrainer']['reduce_injury'];
		}

		$playerBalance = $player['balance'] + $reducedinjury;

		$isInjured     = $playerBalance < rand(0,150) && (EngineMatch::InjuryChance > rand(0,100));     // 150 is max of balance + reduce_injury
		$isTreatmented = $playerBalance < rand(0,150) && (EngineMatch::TreatmentChance > rand(0,100));  // 150 is max of balance + reduce_injury

		if ($isInjured) {
			$playerBeforeOut = $player;
			$injuryDays = rand(1, 10);

			$player['injury'] = $injuryDays;
			$player['location'] = 'out';
			$player['placex'] = 0;
			$player['placey'] = 0;
			$player['iscaptain'] = 0;

			$this->updatePlayer($player);

			$replacement = null;
			if ($playerBeforeOut['location'] === 'in') {
				$replacement = $this->autoSubstituteOutPlayer($playerBeforeOut);
			}

			if ($replacement === null) {
				$this->ensureActiveCaptain();
			}

			return array(
				'type' => EventType::Injury,
				'player' => $player,
				'injury' => $injuryDays,
				'replacement' => $replacement
			);
		} else if ($isTreatmented) {
			return array(
				'type' => EventType::Treatment,
				'player' => $player,
				'injury' => 0,
				'replacement' => null
			);
		}

		return null;
	}

    public function getCardType($player)
    {
        $chance = ($player['amenity'] * 5 + $player['confidence']) / 6;

        $val = Helper::nrand($chance, EngineMatch::CardRandom);
        if ($val < EngineMatch::RedCardChance) {
            $player['location'] = 'out';
            $player['placex'] = 0;
            $player['placey'] = 0;
			$player['iscaptain'] = 0;
			$this->updatePlayer($player);
			$this->ensureActiveCaptain();
			return array(EventType::Redcard, 0);
        } else if ($val < EngineMatch::YellowCardChance) {
            // add to yellow cards if have two cards remove player from team!!!
            if (isset($player['yellowCard']) && $player['yellowCard'] == 1) {
                $player['location'] = 'out';
                $player['placex'] = 0;
                $player['placey'] = 0;
				$player['iscaptain'] = 0;
				$player['yellowCard'] = 2;
                $bothCard = 1;             //means get second yellow card in a match
            } else {
                $player['yellowCard'] = 1;
                $bothCard = 0;
            }
            $this->updatePlayer($player);
			if ($bothCard === 1) {
				$this->ensureActiveCaptain();
			}
			return array(EventType::Yellowcard, $bothCard);
        }else{
            return [0, 0];      // no card
        }

    }

    public function updatePlayer($player)
    {
        foreach ($this->team['Userplayer'] as $k => $v) {
            if ($v['id'] == $player['id']) {
                $this->team['Userplayer'][$k] = $player;
                return;
            }
        }
    }

    public function getPlayerOutput($matchType)
    {
        $result = array();

		$captain = $this->getCaptain();
		$xphome = 0.2;

		if ($captain && isset($captain['experience'])) {
			$xphome = round($captain['experience'] / 500 + 0.2, 2);
		}

        $addteamwork = $matchType == 'friendly' ? 1 : 2;
        foreach ($this->team['Userplayer'] as $k => $v) {

            $xp = $v['experience'] + $xphome;
            $xp = $xp > 100 ? 100 : $xp;

            $teamwork = $v['teamwork'] + $addteamwork;
            $teamwork = $teamwork > 100 ? 100 : $teamwork;
            $temp = array(
                'id' => $v['id'],
                'cond' => $v['cond'],
                'teamwork' => $teamwork,
                'experience' => $xp,
                'confidence' => $v['confidence'],
                'injury' => $v['injury'],
            );
            array_push($result, $temp);
        }
        return $result;
    }

	public function getCaptain()
	{
		return $this->ensureActiveCaptain();
	}

    public function getId()
    {
        return $this->team['id'];
    }

    public function setPlayers($players)
    {
        $this->team['Userplayer']=$players;
    }

	private function getBestCaptainCandidate()
	{
		$bestPlayer = null;
		$bestScore = null;

		foreach ($this->team['Userplayer'] as $player) {
			if ($player['location'] !== 'in') {
				continue;
			}

			$experience = isset($player['experience']) ? (float)$player['experience'] : 0;
			$confidence = isset($player['confidence']) ? (float)$player['confidence'] : 0;
			$teamwork   = isset($player['teamwork']) ? (float)$player['teamwork'] : 0;

			// Captain priority:
			// 1) experience
			// 2) confidence
			// 3) teamwork
			$score = ($experience * 10000) + ($confidence * 100) + $teamwork;

			if ($bestPlayer === null || $score > $bestScore) {
				$bestPlayer = $player;
				$bestScore = $score;
			}
		}

		return $bestPlayer;
	}

	private function assignCaptainToPlayer($playerId)
	{
		foreach ($this->team['Userplayer'] as $k => $player) {
			$this->team['Userplayer'][$k]['iscaptain'] = ((int)$player['id'] === (int)$playerId) ? 1 : 0;
		}
	}

	private function ensureActiveCaptain()
	{
		foreach ($this->team['Userplayer'] as $player) {
			if (!empty($player['iscaptain']) && $player['location'] === 'in') {
				return $player;
			}
		}

		$newCaptain = $this->getBestCaptainCandidate();

		if ($newCaptain !== null) {
			$this->assignCaptainToPlayer($newCaptain['id']);
			return $this->getPlayerInfo($newCaptain['id'], true);
		}

		return null;
	}
}
