<?php

/**
 * Created by PhpStorm.
 * User: Hamid
 * Date: 6/11/2016
 * Time: 2:36 PM
 */
namespace betterEngine;

class EngineMatch
{

    public function getMatchId(){ return $this->matchId;  }
    private $matchId;


    /**
     * @var Team
     */
    private $home;
    /**
     * @var Team
     */
    private $away;
    public static $match;
    public static $foulWeatherChance = array('sunny'=>0,'cloudy'=>10,'rainy'=>25,'snowy'=>30);

    private $results;  // array for each Half;
    private $matchEvents;

    const MatchTime = 45;
    const OverTime = 15;
    const PitchLength = 900;

    const InjuryChance = 25;        // 0 to 100
    const TreatmentChance = 35;     // 0 to 100

    const RedCardChance = 15; // %
    const YellowCardChance = 40; // %
    const CardRandom = 30; // the more the more effect of random in card

    private $useRandom = false;
    private $canDraw = true;
    private $moreGoal = 1;
    private $moreRandom = 1;
    private $baseGoalMark = 0.15;
	private $homeAdvantageGoalMark = 0.015;
    private $upperClampGoal_max = 8;
    private $upperClampGoal_min = 5;
	private $scoreDebugEnabled = true;

    /**
     * Match constructor.
     * @param $data
     */
    public function __construct($data)
    {
        $this->away = new Team($data['Away']);
        $this->home = new Team($data['Home'], true);

        EngineMatch::$match = $data['Match'];
        if (EngineMatch::$match['matchtype'] == 'knockout') {
            $this->canDraw = false;
        }
        $this->matchId = self::$match['id'];
        $this->results = array();
        $league_division = 0;
        if($data['Match']['matchtype'] == 'league') {
            $league_division = \App\Engine\EngineRuntime::leagueDivision((int)$data['Match']['league_id']);
        }

        $this->matchEvents = new MatchEvents($this, $this->home, $this->away, $league_division);
    }

	private function shouldLogScoreDebug()
	{
		return (bool)$this->scoreDebugEnabled;
	}

	private function logScoreDebug($tag, array $data)
	{
		if (!$this->shouldLogScoreDebug()) {
			return;
		}

		\CakeLog::write('debug', '[score_debug][' . $tag . '] ' . json_encode($data));
	}


    public function startMatch()
    {
        $this->normalGame(EngineMatch::MatchTime);//first half
        $this->normalGame(EngineMatch::MatchTime);//second half

        $finalResult = $this->getResultTillNow();

        if ($this->canDraw || $finalResult['goalshome'] != $finalResult['goalsaway']) {

            $type = 'normal';

        } else {                                                                //if canDraw is false and finalResult was draw then play 30mins

            $this->normalGame(EngineMatch::OverTime);//first extra time
            $this->normalGame(EngineMatch::OverTime);//second extra time
            $finalResult = $this->getResultTillNow();

            if ($this->canDraw || $finalResult['goalshome'] != $finalResult['goalsaway']) {     //if played 30mins and they are not draw

                $type = 'extratime';

            }else{                                                                //if played 30mins and draw again go for penalty

                $type = 'penalty';
                $this->penalty();
                $finalResult = $this->getResultTillNow();

            }
        }

        $events = $this->matchEvents->generateEvents($this->results);
		return array(
			'dbData' => $this->generateMatchOutput($finalResult, $events, $type),
			'outputFileData' => $this->buildCommittedOutputPayload($events),
		);

    }

	private function buildCommittedOutputPayload($events)
	{
		return array(
			'match_id' => EngineMatch::$match['id'],
			'season' => EngineMatch::$match['season'],
			'matchtype' => EngineMatch::$match['matchtype'],
			'home' => $this->home->getTeamInfo(),
			'away' => $this->away->getTeamInfo(),
			'events' => $events,
		);
	}

    /**
     * Match generateMatchOutput.
     * @param $result
     * @param $events Event[]
     * @param $endtype
     *
     * @return array
     */
    public function generateMatchOutput($result, $events, $endtype)
    {
        $addedTime = [
            'normal' => 120,
            'overtime' => 150,
            'penalty' => 175,
        ];
        $output = [
            'Matchevent' => [],
			'Matchesubistute' => [],
			'Matchestop' => [],
            'Match' => [
                'id' => EngineMatch::$match['id'],
                'goalshome' => $result['goalshome'],
                'goalsaway' => $result['goalsaway'],
                'endtype' => $endtype,
                'penaltieshome' => @$result['penlatygoalshome'],
                'penaltiesaway' => @$result['penlatygoalsaway'],
                'applytime' => EngineMatch::$match['matchtime'] + $addedTime[$endtype],
                'state' => 1,
            ],
            'Userplayer' => []
        ];

        foreach ($events as $eventList) {
            if(isset($eventList['events'])){

                foreach ($eventList['events'] as $event) {

					if ($event->type == EventType::Substitution) {
						if (is_array($event->otherData) && isset($event->otherData['out_player_id'])) {
							$output['Matchesubistute'][] = array(
								'match_id' => EngineMatch::$match['id'],
								'team_id' => $event->team == TeamType::Home ? $this->home->getId() : $this->away->getId(),
								'userplayer_id_bench' => $event->__get_player(),
								'userplayer_id_in' => $event->otherData['out_player_id'],
								'side' => $event->team == TeamType::Home ? 'home' : 'away',
								'time' => $event->time,
							);
						}
						continue;
					}

                    if ($event->type == EventType::Corner || $event->type == EventType::Foul || $event->type == EventType::Goalkick || $event->type == EventType::Offside
                        || $event->type == EventType::Out || $event->type == EventType::Penalty || $event->type == EventType::ReturnInjury || $event->type == EventType::Time
                    ) {
                        continue;
                    }

                    $temp = $event->getDBOutput();
                    $temp['team_id'] = $event->team == TeamType::Home ? $this->home->getId() : $this->away->getId();
                    $temp['match_id'] = EngineMatch::$match['id'];

					if (!isset($temp['userplayer_id']) || $temp['userplayer_id'] === null) {
						\CakeLog::write(
							'warning',
							'betterEngine generateMatchOutput missing userplayer_id. match_id=' .
							EngineMatch::$match['id'] .
							' event_type=' . (isset($temp['type']) ? $temp['type'] : 'unknown') .
							' payload=' . json_encode($temp)
						);
						continue;
					}

                    $output['Matchevent'][]= $temp;
                }

            }
        }

        $output['Userplayer'] = $this->home->getPlayerOutput(EngineMatch::$match['matchtype']);
        $output['Userplayer'] = array_merge($output['Userplayer'], $this->away->getPlayerOutput(EngineMatch::$match['matchtype']));


        return $output;
    }

    private function normalGame($time)
    {

        $this->results[] = $this->resultForHalf($time); // generate one full half.
        //pr($this->results);exit();
        $this->home->playerPowerAfterTime($time);    // make players tired and calculate their power after half
        $this->away->playerPowerAfterTime($time);

    }

    private function penalty()
    {
        $res = $this->resultForHalf(EngineMatch::MatchTime * 2);

        $res['goalshome'] += 3; // devide by zero not happen
        $res['goalsaway'] += 3;
        $max = max($res['goalshome'], $res['goalsaway']);
        $homePenalty = round($res['goalshome'] / $max * 5);
        $awayPenalty = round($res['goalsaway'] / $max * 5);
        while ($homePenalty == $awayPenalty) {
            $homePenalty += rand(0, 1);
            $awayPenalty += rand(0, 1);
        }
        $this->results[] = array(
            'goalshome' => ($homePenalty),
            'goalsaway' => ($awayPenalty)
        );
    }

    private function getResultTillNow()
    {
        $finalResult = array('goalshome' => 0, 'goalsaway' => 0);
        for ($i = 0; $i < count($this->results) && $i < 4; $i++) {
            $finalResult['goalshome'] += $this->results[$i]['goalshome'];
            $finalResult['goalsaway'] += $this->results[$i]['goalsaway'];
        }

        if (count($this->results) > 4) {
            $finalResult['penlatygoalshome'] = $this->results[4]['goalshome'];
            $finalResult['penlatygoalsaway'] = $this->results[4]['goalsaway'];
        }
        return $finalResult;
    }

    private function resultForHalf($time)
    {
        $homeAttackPower   = $this->home->offensivePower();
        $homeDeffensePower = $this->home->defensivePower();

        $homeFormCondPower = $this->home->formConditionPower();

        $awayAttackPower   = $this->away->offensivePower();
        $awayDeffensePower = $this->away->defensivePower();

        $awayFormCondPower = $this->away->formConditionPower();

        $randomScoreClamp = function ($currentScore) {
            $rnd_max = rand($this->upperClampGoal_min, $this->upperClampGoal_max);
            return Helper::upperClamp($currentScore, $rnd_max);
        };

        if ($this->useRandom) {
            $homeGoalMark = (($homeAttackPower - $awayDeffensePower) * $this->moreGoal) + $homeFormCondPower + $this->homeAdvantageGoalMark;
            $awayGoalMark = (($awayAttackPower - $homeDeffensePower) * $this->moreGoal) + $awayFormCondPower;

            $res = $this->calculateNormalScore($homeGoalMark, $awayGoalMark);

            $res['goalshome'] = $randomScoreClamp(round($res['goalshome'] * $time / EngineMatch::MatchTime / 2));
            $res['goalsaway'] = $randomScoreClamp(round($res['goalsaway'] * $time / EngineMatch::MatchTime / 2));
            return $res;
        }

        $windows = ($time == EngineMatch::OverTime) ? 2 : 3;
        $isSecondHalfOrLater = count($this->results) >= 1;

        $result = array(
            'goalshome' => 0,
            'goalsaway' => 0
        );

        $scoreTillNow = $this->getResultTillNow();

        for ($windowIndex = 1; $windowIndex <= $windows; $windowIndex++) {
            $liveHomeGoals = $scoreTillNow['goalshome'] + $result['goalshome'];
            $liveAwayGoals = $scoreTillNow['goalsaway'] + $result['goalsaway'];

            $homeWindowGoalMark = $this->buildWindowGoalMark(
                $homeAttackPower,
                $awayDeffensePower,
                $homeFormCondPower,
                $windows,
                $windowIndex,
                $time,
                $isSecondHalfOrLater,
                true,
                $liveHomeGoals,
                $liveAwayGoals
            );

            $awayWindowGoalMark = $this->buildWindowGoalMark(
                $awayAttackPower,
                $homeDeffensePower,
                $awayFormCondPower,
                $windows,
                $windowIndex,
                $time,
                $isSecondHalfOrLater,
                false,
                $liveHomeGoals,
                $liveAwayGoals
            );

            $homeWindowGoals = $this->probabilisticRound($homeWindowGoalMark);
            $awayWindowGoals = $this->probabilisticRound($awayWindowGoalMark);

            $result['goalshome'] += $homeWindowGoals;
            $result['goalsaway'] += $awayWindowGoals;

            $this->logScoreDebug('window_result', array(
                'match_id' => (int)$this->matchId,
                'time' => (int)$time,
                'windowIndex' => (int)$windowIndex,
                'windows' => (int)$windows,
                'homeWindowGoalMark' => $homeWindowGoalMark,
                'awayWindowGoalMark' => $awayWindowGoalMark,
                'homeWindowGoals' => $homeWindowGoals,
                'awayWindowGoals' => $awayWindowGoals,
                'liveGoalshome' => $result['goalshome'],
                'liveGoalsaway' => $result['goalsaway']
            ));
        }

        $this->logScoreDebug('half_result', array(
            'match_id' => (int)$this->matchId,
            'time' => (int)$time,
            'windows' => (int)$windows,
            'goalshome' => $result['goalshome'],
            'goalsaway' => $result['goalsaway']
        ));

        return $result;
    }

    /**
     * Build a smaller scoring chance for one window inside a half.
     * This keeps the engine output contract unchanged, but makes scorelines
     * more organic and varied by allowing multiple smaller scoring decisions.
     *
     * @param float $attackPower
     * @param float $opponentDefensePower
     * @param float $formCondPower
     * @param int $windows
     * @param int $windowIndex
     * @param int $time
     * @param bool $isSecondHalfOrLater
     * @param bool $isHome
     * @param int $liveHomeGoals
     * @param int $liveAwayGoals
     * @return float
     */
    private function buildWindowGoalMark(
        $attackPower,
        $opponentDefensePower,
        $formCondPower,
        $windows,
        $windowIndex,
        $time,
        $isSecondHalfOrLater,
        $isHome,
        $liveHomeGoals,
        $liveAwayGoals
    ) {
        $rawGoalMark = (($attackPower - $opponentDefensePower) * $this->moreGoal) + $formCondPower;

		if ($isHome) {
			$rawGoalMark += $this->homeAdvantageGoalMark;
		}

        // Split one half into smaller windows, but preserve the total goal tendency.
        $windowGoalMark = ($rawGoalMark + $this->baseGoalMark) / $windows;

        // Second half is usually a bit more open than first half.
        if ($time == EngineMatch::MatchTime && $isSecondHalfOrLater) {
            $windowGoalMark += 0.015;
        }

        // Last window of the half should feel slightly more aggressive.
        if ($windowIndex === $windows) {
            $windowGoalMark += 0.015;
        }

        $teamGoalDiff = $isHome
            ? ($liveHomeGoals - $liveAwayGoals)
            : ($liveAwayGoals - $liveHomeGoals);

        // Trailing teams push harder.
        if ($teamGoalDiff < 0) {
            $windowGoalMark += 0.040;
        }

        // Leading teams calm down a bit.
        if ($teamGoalDiff > 0) {
            $windowGoalMark -= 0.010;
        }

        // If normal-time half is still level in the last window, make it less dead.
        if ($time == EngineMatch::MatchTime && $windowIndex === $windows && $liveHomeGoals === $liveAwayGoals) {
            $windowGoalMark += 0.020;
        }

        return max(0, (float)$windowGoalMark);
    }

    /**
     * randomize goal result
     *
     * @param $homeGoalMark
     * @param $awayGoalMark
     * @return array
     */
    private function calculateNormalScore($homeGoalMark, $awayGoalMark)
    {
        $homeGoal = Helper::nrand($homeGoalMark, $this->moreRandom);
        $awayGoal = Helper::nrand($awayGoalMark, $this->moreRandom);
        $min = min($homeGoal, $awayGoal);

        if ($min < 0) {
            $homeGoal -= $min;
            $awayGoal -= $min;
        }
        return array(
            'goalshome' => $homeGoal,
            'goalsaway' => $awayGoal
        );
    }


	/**
	 * Convert a fractional score into an integer while preserving probability.
	 * Example:
	 * 0.20 => 20% chance to become 1
	 * 0.75 => 75% chance to become 1
	 * 1.30 => always 1, and 30% chance to become 2
	 *
	 * @param float $value
	 * @return int
	 */
	private function probabilisticRound($value)
	{
		$value = max(0, (float)$value);

		$base = (int) floor($value);
		$fraction = $value - $base;

		$rand = mt_rand() / mt_getrandmax();

		$result = $base + (($rand < $fraction) ? 1 : 0);

		$this->logScoreDebug('probabilistic_round', array(
			'match_id' => (int)$this->matchId,
			'value' => $value,
			'base' => $base,
			'fraction' => $fraction,
			'rand' => $rand,
			'result' => $result
		));

		return $result;
	}


}
