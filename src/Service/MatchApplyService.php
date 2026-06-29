<?php
declare(strict_types=1);

namespace App\Service;

use App\Lib\ProcessLocker;
use App\Service\LocaleService;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use RuntimeException;

class MatchApplyService
{
    use LocatorAwareTrait;

    private const TALENT_INCREASE_CHANCE = 2;

    public function applyMatchResult(array $match): void
    {
        $matchId = (int)$match['Match']['id'];

        ProcessLocker::lock("lock:match:apply:{$matchId}", function () use ($match, $matchId) {
            $matchesTable = $this->fetchTable('Matches');
            $connection = $matchesTable->getConnection();

            try {
                $connection->transactional(function () use ($match, $matchId, $matchesTable) {
                    $matchType = (string)$match['Match']['matchtype'];
                    $teamIdHome = (int)$match['Match']['home_team_id'];
                    $teamIdAway = (int)$match['Match']['away_team_id'];
                    $leagueId = (int)$match['Match']['league_id'];

                    if (!$this->checkMatchState($matchId, 1)) {
                        Log::debug("applyMatchResult skipped: matchId={$matchId} state is not 1");
                        return;
                    }

                    if (!$this->isPlayerCount11($match)) {
                        Log::debug(
                            "applyMatchResult lineup warning: matchId={$matchId} homeTeamId={$teamIdHome} awayTeamId={$teamIdAway}"
                        );
                    }

                    if ($matchType === 'league' || $matchType === 'subleague') {
                        if (!$this->fetchTable('LeagueTables')->syncLeaguePlay($match)) {
                            Log::debug(
                                "applyMatchResult aborted: leaguetable play mismatch. matchId={$matchId} leagueId={$leagueId}"
                            );
                            return;
                        }
                        $this->fetchTable('LeagueTables')->whoIsLeagueWinner($match);
                    } elseif ($matchType === 'knockout') {
                        $this->fetchTable('Knockouts')->whoIsKnockoutWinner($match);
                    }

                    if (!$matchesTable->updateAll(['state' => 2], ['id' => $matchId, 'state' => 1])) {
                        throw new RuntimeException("applyMatchResult failed to update state for matchId={$matchId}");
                    }

                    $winnerTeamId = $this->applyMatchScore($match);

                    if ($matchType !== 'friendly') {
                        $this->saveUserplayerCards($match);
                    }

                    $this->applyStadiumCondition($match);
                    $this->applyMatchIncome($match);

                    if ($matchType !== 'friendly') {
                        $homeGroupId = (int)($match['Home']['User']['group_id'] ?? 0);
                        $awayGroupId = (int)($match['Away']['User']['group_id'] ?? 0);
                        $homeUserId = (int)($match['Home']['User']['id'] ?? 0);
                        $awayUserId = (int)($match['Away']['User']['id'] ?? 0);

                        if ($homeGroupId !== 6 && $homeUserId > 0) {
                            $this->fetchTable('UserPlayers')->applyMatchConditionsForTeam(
                                $homeUserId,
                                $teamIdHome,
                                $matchId,
                                $winnerTeamId
                            );
                        }
                        if ($awayGroupId !== 6 && $awayUserId > 0) {
                            $this->fetchTable('UserPlayers')->applyMatchConditionsForTeam(
                                $awayUserId,
                                $teamIdAway,
                                $matchId,
                                $winnerTeamId
                            );
                        }
                    }

                    $this->fetchTable('MatchStops')->removeForMatch($matchId);
                });
            } catch (\Throwable $e) {
                Log::error('applyMatchResult failed for matchId=' . $matchId . ' message=' . $e->getMessage());
                throw $e;
            }
        });
    }

    /**
     * @param int|list<int> $matchIds
     */
    public function applyMatchesByController($matchIds, ?int $teamId = null): void
    {
        if (!$matchIds) {
            return;
        }

        $ids = is_array($matchIds) ? $matchIds : [$matchIds];
        $matchesTable = $this->fetchTable('Matches');

        foreach ($ids as $matchId) {
            $matchId = (int)$matchId;
            if ($matchId <= 0) {
                continue;
            }

            $matches = $matchesTable->findCompletedMatches(10, $matchId, $teamId);
            foreach ($matches as $match) {
                $this->applyMatchResult($match);
            }
        }
    }

    private function checkMatchState(int $matchId, int $checkState): bool
    {
        return $this->fetchTable('Matches')->exists([
            'id' => $matchId,
            'state' => $checkState,
        ]);
    }

    private function isPlayerCount11(array $match): bool
    {
        $teamIdHome = (int)$match['Match']['home_team_id'];
        $teamIdAway = (int)$match['Match']['away_team_id'];
        $userPlayersTable = $this->fetchTable('UserPlayers');

        $countHome = count($userPlayersTable->getAllUserplayerInfoSimple($teamIdHome, ['in']));
        $countAway = count($userPlayersTable->getAllUserplayerInfoSimple($teamIdAway, ['in']));

        if ($countHome !== 11) {
            Log::debug("Team id {$teamIdHome} has {$countHome} players in match {$match['Match']['id']}");
            return false;
        }
        if ($countAway !== 11) {
            Log::debug("Team id {$teamIdAway} has {$countAway} players in match {$match['Match']['id']}");
            return false;
        }

        return true;
    }

    private function applyMatchScore(array $match): int
    {
        $goalsHome = (int)$match['Match']['goalshome'];
        $goalsAway = (int)$match['Match']['goalsaway'];
        $matchType = (string)$match['Match']['matchtype'];

        $drawScore = 1;
        $userExperienceWinner = 0;
        switch ($matchType) {
            case 'league':
                $winnerScore = 3;
                $winnerScoreAward = 3;
                $loserScore = -1;
                $loserScoreAward = -3;
                $userExperienceWinner = 10;
                break;
            case 'friendly':
                $winnerScore = 1;
                $winnerScoreAward = 1;
                $loserScore = 0;
                $loserScoreAward = 0;
                $userExperienceWinner = 5;
                break;
            case 'knockout':
                $winnerScore = 3;
                $winnerScoreAward = 6;
                $loserScore = 0;
                $loserScoreAward = -3;
                $userExperienceWinner = 20;
                break;
            case 'subleague':
                $winnerScore = 3;
                $winnerScoreAward = 1;
                $loserScore = 0;
                $loserScoreAward = -1;
                $userExperienceWinner = 10;
                break;
            default:
                $winnerScore = 3;
                $winnerScoreAward = 1;
                $loserScore = 0;
                $loserScoreAward = -1;
                $userExperienceWinner = 0;
                break;
        }

        $draw = false;
        $winnerTeamId = 0;
        if ($goalsHome === $goalsAway) {
            if ($matchType === 'knockout') {
                if ((int)$match['Match']['penaltieshome'] > (int)$match['Match']['penaltiesaway']) {
                    $winnerTeamId = (int)$match['Match']['home_team_id'];
                    $homeScore = $winnerScore - 1;
                    $awayScore = $loserScore + 1;
                    $awardHomeScore = $winnerScoreAward;
                    $awardAwayScore = $loserScoreAward;
                } else {
                    $winnerTeamId = (int)$match['Match']['away_team_id'];
                    $homeScore = $loserScore + 1;
                    $awayScore = $winnerScore - 1;
                    $awardHomeScore = $loserScoreAward;
                    $awardAwayScore = $winnerScoreAward;
                }
            } else {
                $draw = true;
                $homeScore = $awayScore = $drawScore;
                $awardHomeScore = $awardAwayScore = $drawScore;
            }
        } elseif ($goalsHome > $goalsAway) {
            $winnerTeamId = (int)$match['Match']['home_team_id'];
            $homeScore = $winnerScore;
            $awayScore = $loserScore;
            $awardHomeScore = $winnerScoreAward;
            $awardAwayScore = $loserScoreAward;
        } else {
            $winnerTeamId = (int)$match['Match']['away_team_id'];
            $homeScore = $loserScore;
            $awayScore = $winnerScore;
            $awardHomeScore = $loserScoreAward;
            $awardAwayScore = $winnerScoreAward;
        }

        $homeUserExperience = 0;
        $awayUserExperience = 0;
        if (!$draw && $winnerTeamId === (int)$match['Match']['home_team_id']) {
            $homeUserExperience = $userExperienceWinner;
        } elseif (!$draw && $winnerTeamId === (int)$match['Match']['away_team_id']) {
            $awayUserExperience = $userExperienceWinner;
        }

        $usersTable = $this->fetchTable('Users');
        $homeUserId = (int)($match['Home']['User']['id'] ?? 0);
        $awayUserId = (int)($match['Away']['User']['id'] ?? 0);

        if ($homeUserId > 0) {
            $usersTable->updateUserInfo([
                'user_id'         => $homeUserId,
            'score'           => $homeScore,
            'weeklyscore'     => $homeScore,
            'awardscore'      => $awardHomeScore,
            'user_experience' => $homeUserExperience,
            ]);
        }
        if ($awayUserId > 0) {
            $usersTable->updateUserInfo([
                'user_id'         => $awayUserId,
            'score'           => $awayScore,
            'weeklyscore'     => $awayScore,
            'awardscore'      => $awardAwayScore,
            'user_experience' => $awayUserExperience,
            ]);
        }

        return $winnerTeamId;
    }

    private function saveUserplayerCards(array $match): void
    {
        $matchType = (string)$match['Match']['matchtype'];
        $cardsTable = $this->fetchTable('UserPlayerCards');
        $entities = [];

        foreach ($match['Matchevent'] as $value) {
            if (empty($value['userplayer_id'])) {
                continue;
            }
            if ($value['type'] !== 'yellowcard' && $value['type'] !== 'redcard') {
                continue;
            }
            $entities[] = $cardsTable->newEntity([
                'match_id'      => (int)$value['match_id'],
                'matchtype'     => $matchType,
                'userplayer_id' => (int)$value['userplayer_id'],
                'team_id'       => (int)$value['team_id'],
                'card'          => $value['type'],
                'bothcard'      => (int)($value['bothcard'] ?? 0),
                'time'          => time(),
            ]);
        }

        if ($entities !== []) {
            $cardsTable->saveMany($entities);
        }
    }

    private function applyStadiumCondition(array $match): void
    {
        $goalsHome = (int)$match['Match']['goalshome'];
        $penaltiesHome = (int)$match['Match']['penaltieshome'];
        $goalsAway = (int)$match['Match']['goalsaway'];
        $penaltiesAway = (int)$match['Match']['penaltiesaway'];
        $homeTeamId = (int)$match['Match']['home_team_id'];
        $awayTeamId = (int)$match['Match']['away_team_id'];
        $matchId = (int)$match['Match']['id'];

        if ($goalsHome > $goalsAway || $penaltiesHome > $penaltiesAway) {
            $fanhapinessHome = 7;
            $fanclubHome = 1000;
            $fanhapinessAway = -5;
            $fanclubAway = -500;
            $keepballHome = ($goalsHome - $goalsAway) > 2 ? rand(60, 90) : rand(50, 65);
            $keepballAway = 100 - $keepballHome;
        } elseif ($goalsHome < $goalsAway || $penaltiesHome < $penaltiesAway) {
            $fanhapinessHome = -7;
            $fanclubHome = -500;
            $fanhapinessAway = 5;
            $fanclubAway = 1000;
            $keepballHome = ($goalsHome - $goalsAway) < 2 ? rand(10, 40) : rand(35, 50);
            $keepballAway = 100 - $keepballHome;
        } else {
            $fanhapinessHome = 1;
            $fanhapinessAway = 1;
            $fanclubHome = 0;
            $fanclubAway = 0;
            $keepballHome = rand(40, 60);
            $keepballAway = 100 - $keepballHome;
        }

        $homeFan = (int)$match['Home']['fanhappiness'];
        $awayFan = (int)$match['Away']['fanhappiness'];

        if ($homeFan + $fanhapinessHome > 100) {
            $fanhapinessHomeResult = 100;
        } elseif ($homeFan + $fanhapinessHome < 0) {
            $fanhapinessHomeResult = 5;
        } else {
            $fanhapinessHomeResult = $homeFan + $fanhapinessHome;
        }

        if ($awayFan + $fanhapinessAway > 100) {
            $fanhapinessAwayResult = 100;
        } elseif ($awayFan + $fanhapinessAway < 0) {
            $fanhapinessAwayResult = 5;
        } else {
            $fanhapinessAwayResult = $awayFan + $fanhapinessAway;
        }

        if ($match['Home']['fanclub'] + $fanclubHome < 1000) {
            $fanclubHome = 1000;
        }
        if ($match['Away']['fanclub'] + $fanclubAway < 1000) {
            $fanclubAway = 1000;
        }

        $teamsTable = $this->fetchTable('Teams');
        $teamsTable->updateAll(
            [
                'fanhappiness' => $fanhapinessHomeResult,
                'fanclub'      => $teamsTable->query()->newExpr('fanclub + ' . (int)$fanclubHome),
            ],
            ['id' => $homeTeamId]
        );
        $teamsTable->updateAll(
            [
                'fanhappiness' => $fanhapinessAwayResult,
                'fanclub'      => $teamsTable->query()->newExpr('fanclub + ' . (int)$fanclubAway),
            ],
            ['id' => $awayTeamId]
        );

        $this->fetchTable('Matches')->updateAll(
            ['homekeepball' => $keepballHome, 'awaykeepball' => $keepballAway],
            ['id' => $matchId]
        );
    }

    private function applyMatchIncome(array $match): void
    {
        $spectator = (int)$match['Match']['homespectator'] + (int)$match['Match']['awayspectator'];
        $userbuilding = $match['Home']['User']['Userbuilding'] ?? [];
        $userstadium = $userbuilding['Userstadium'] ?? [];

        $stadium = $userstadium['Stadium'] ?? [];
        $seat = $userstadium['Seat'] ?? [];
        $restaurant = $userstadium['Restaurant'] ?? [];
        $museum = $userstadium['Museum'] ?? [];
        $parking = $userstadium['Parking'] ?? [];

        $capacity = (int)($stadium['capacity'] ?? 0);
        $seatNumber = (int)($seat['number'] ?? 0);
        $totalCapacity = $capacity + $seatNumber;

        if ($totalCapacity <= 0) {
            Log::error(
                'Invalid stadium data in applyMatchIncome. matchId=' . $match['Match']['id']
            );
            $fillCapacityPercent = 0.0;
        } else {
            $fillCapacityPercent = $spectator / $totalCapacity;
        }

        $restaurantIncome = isset($restaurant['income']) ? (int)((int)$restaurant['income'] * $fillCapacityPercent) : 0;
        $museumIncome = isset($museum['income']) ? (int)((int)$museum['income'] * $fillCapacityPercent) : 0;
        $parkingIncome = isset($parking['income']) ? (int)((int)$parking['income'] * $fillCapacityPercent) : 0;

        $transportCapacity = (int)($userbuilding['Transport']['capacity'] ?? 0);
        $transportIncome = (int)($transportCapacity * $fillCapacityPercent) - $parkingIncome;
        if ($transportIncome < 0) {
            $transportIncome = 0;
        }

        $ticketPrice = (int)($stadium['ticket_price'] ?? 0);
        $ticketIncome = $ticketPrice * $spectator;
        $stadiumIncome = $ticketIncome + $restaurantIncome + $museumIncome + $parkingIncome + $transportIncome;

        $this->fetchTable('Matches')->updateAll([
            'restaurant_income' => $restaurantIncome,
            'museum_income'     => $museumIncome,
            'parking_income'    => $parkingIncome,
            'ticket_income'     => $ticketIncome,
            'transport_income'  => $transportIncome,
        ], ['id' => (int)$match['Match']['id']]);

        $homeUserId = (int)($match['Home']['User']['id'] ?? 0);
        if ($homeUserId <= 0) {
            return;
        }

        $description = LocaleService::withUserLanguage($homeUserId, function () use (
            $spectator,
            $ticketPrice,
            $restaurantIncome,
            $museumIncome,
            $parkingIncome,
            $transportIncome
        ) {
            return __(
                'Get this income by selling %d tickets (price ticke is %d) and %d restaurant income and %d museum income and %d parking income %d transport income',
                $spectator,
                $ticketPrice,
                $restaurantIncome,
                $museumIncome,
                $parkingIncome,
                $transportIncome
            );
        });

        $this->fetchTable('Users')->updateUserInfo([
            'user_id'     => $homeUserId,
            'coin'        => $stadiumIncome,
            'service'     => 'stadium_income',
            'description' => $description,
        ]);
    }
}
