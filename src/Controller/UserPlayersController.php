<?php
declare(strict_types=1);

namespace App\Controller;

use App\Service\PlayerLogoFixerService;

class UserPlayersController extends AppController
{
    use AdminWebTrait;
    private const VALID_ABILITIES = [
        'GK'  => ['gktake', 'gkreflex', 'gkhandle', 'gkthrow'],
        'DEF' => ['speed', 'tackling', 'control', 'marking'],
        'MID' => ['speed', 'curve', 'placekick', 'playmaking'],
        'ATT' => ['speed', 'power', 'accuracy', 'placekick'],
    ];
    private const VALID_TEAM_ABILITIES = ['pacc', 'dexterity', 'stamina', 'balance', 'wfusage'];

    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        return ['userId' => $userId, 'teamId' => $teamId, 'userInfo' => $userInfo];
    }

    public function index(int $userplayerId)
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $data = $this->buildPlayerResponse($userplayerId, null, true);
        if (!$data) {
            $this->jsonFail('no userplayer with this input');
            return;
        }

        $this->jsonSuccess($data);
    }

    public function userPlayerInfo()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userplayerId = (int)$this->request->getData('userplayerId');
        $upTable = $this->fetchTable('UserPlayers');
        $detail = $upTable->findWithTeam($userplayerId, $auth['teamId'], false);
        if (!$detail) {
            $this->jsonFail('player is invalid');
            return;
        }

        // Cake2 userPlayerInfo: flat Userplayertrainchart rows (not grouped dictionary).
        $this->jsonSuccess([
            'Userplayer'           => $detail['userplayer'],
            'Userplayertrainchart' => $upTable->getTrainChartsRaw($userplayerId),
        ]);
    }

    private function buildPlayerResponse(int $userplayerId, ?int $teamId, bool $requireNonZeroTeam): ?array
    {
        $upTable = $this->fetchTable('UserPlayers');
        $detail = $upTable->findWithTeam($userplayerId, $teamId, $requireNonZeroTeam);
        if (!$detail) {
            return null;
        }

        $userplayer = $detail['userplayer'];
        $position = $userplayer['position'] ?? 'ATT';

        $power = $upTable->overallPowerById($userplayerId, $position);
        $maxCoinPrice = $this->calculateSellPrice($power, (int)$userplayer['age'], (float)$userplayer['talent'], (float)$userplayer['amenity'], 'coin');
        $userplayer['cost'] = (int)floor($maxCoinPrice * 0.8);

        $cards = $upTable->UserPlayerCards->find()
            ->where(['userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all()
            ->toList();
        $userplayer['Userplayercard'] = $cards;

        $response = [
            'Userplayer'         => $userplayer,
            'Team'               => $detail['team'],
            'Matchevent'         => $upTable->getMatchEventCounts($userplayerId),
            'Userplayertransfer' => $this->fetchTable('UserPlayerTransfers')->getFormattedHistory($userplayerId),
            'Userplayerlogo'     => $this->fetchTable('UserPlayerLogos')->ensureLayoutForUserplayerId($userplayerId),
            'Userplayertrainchart' => $this->reformatTrainChart($upTable->getTrainChartsRaw($userplayerId)),
        ];

        return $response;
    }

    public function searchUserPlayer()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $result = $this->fetchTable('UserPlayers')->searchOnMarket((array)$this->request->getData());
        $this->jsonSuccess($result);
    }

    public function playerTraining()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];

        $ability1 = $this->request->getData('ability1');
        $ability2 = $this->request->getData('ability2');
        $ability = $this->request->getData('ability');
        if (($ability1 === null || $ability1 === '') && $ability !== null && $ability !== '') {
            $ability1 = $ability;
        }
        if (strtolower((string)$ability1) === 'null') {
            $ability1 = null;
        }
        if (strtolower((string)$ability2) === 'null') {
            $ability2 = null;
        }

        $playerId = (int)$this->request->getData('playerId');
        $duration = (int)floor((float)$this->request->getData('duration'));
        $getPointsOnly = $this->request->getData('getPointsOnly') === 'true';

        $player = $upTable->find()
            ->where(['id' => $playerId, 'team_id' => $teamId])
            ->enableHydration(false)
            ->first();

        if (!$player) {
            $this->jsonFail('invalid player');
            return;
        }

        if ((int)$player['injury'] !== 0) {
            $upTable->updateAll(
                ['injury' => 0, 'endinjurytime' => 0],
                ['id' => $playerId, 'endinjurytime >' => 0, 'endinjurytime <=' => time()]
            );
            $player = $upTable->find()->where(['id' => $playerId])->enableHydration(false)->first();
        }

        $trainInfo = $upTable->trainTimeCalculator($userId);
        $trainerLevel = $this->levelConverter($trainInfo['trainerLevel']);
        $durainTrainer = $trainInfo['durainTrainer'];
        $remainTotal = $trainInfo['remainTotalTrainTime'];
        $remainBought = $trainInfo['remain_bought_train_time'];

        $ability1result = $this->executeTrain($player, $ability1, $duration, $trainerLevel, $getPointsOnly, $remainTotal, $remainBought, $teamId, $durainTrainer, $upTable);

        if (!$getPointsOnly && !empty($ability1result['data'])) {
            $trainInfo = $upTable->trainTimeCalculator($userId);
            $remainTotal = $trainInfo['remainTotalTrainTime'];
            $remainBought = $trainInfo['remain_bought_train_time'];
        }

        $ability2result = $this->executeTrain($player, $ability2, $duration, $trainerLevel, $getPointsOnly, $remainTotal, $remainBought, $teamId, $durainTrainer, $upTable);

        if (!empty($ability1result['data']) || !empty($ability2result['data'])) {
            $trainInfo = $upTable->trainTimeCalculator($userId);
            $payload = $ability1result['data'] ?? $ability2result['data'];
            if (!$getPointsOnly) {
                $payload['trainTimeData'] = [
                    'remainBoughtTrainTime'      => $trainInfo['remain_bought_train_time'],
                    'remainTotalTrainTime'         => $trainInfo['remainTotalTrainTime'],
                    'remainStaffBuildingTrainTime' => $trainInfo['remain_staff_building_train_time'],
                ];
            }
            $this->jsonSuccess($payload);
        } else {
            $this->set('response', $ability1result);
        }
    }

    public function teamTraining()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $teamsTable = $this->fetchTable('Teams');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];

        $ability       = (string)$this->request->getData('ability');
        $duration      = (int)floor((float)$this->request->getData('duration'));
        $getPointsOnly = $this->request->getData('getPointsOnly') === 'true';

        if (!in_array($ability, self::VALID_TEAM_ABILITIES, true)) {
            $this->jsonFail('invalid ability');
            return;
        }

        $trainInfo = $upTable->trainTimeCalculator($userId);
        $trainerLevel = $this->levelConverter($trainInfo['trainerLevel']);
        $durainTrainer = $trainInfo['durainTrainer'];

        if (!in_array($duration, $durainTrainer, false)) {
            $this->jsonFail('invalid duration');
            return;
        }

        $remainTotal = (int)$trainInfo['remainTotalTrainTime'];
        if ($duration > $remainTotal) {
            $this->jsonFail('insufficient train time');
            return;
        }

        $teamRow = $teamsTable->find()
            ->select(['team_trained_time'])
            ->where(['id' => $teamId])
            ->enableHydration(false)
            ->first();

        if ((int)($teamRow['team_trained_time'] ?? 0) !== 0) {
            $this->jsonFail('team trained today');
            return;
        }

        $avgQuery = $upTable->find();
        $avgRow = $avgQuery
            ->select(['avg' => $avgQuery->func()->avg('UserPlayers.talent')])
            ->where(['team_id' => $teamId, 'isretired' => 0, 'injury' => 0, 'talent <' => 100])
            ->enableHydration(false)
            ->first();
        $avgTalent = (float)($avgRow['avg'] ?? 10);

        $totalPlayerCount = $upTable->find()
            ->where(['team_id' => $teamId, 'isretired' => 0])
            ->count();

        $entities = $upTable->find()
            ->where(['team_id' => $teamId, 'isretired' => 0, 'injury' => 0, "$ability <" => 100])
            ->all();

        $eligibleCount = count($entities);
        if ($eligibleCount === 0) {
            $this->jsonFail('no eligible players');
            return;
        }

        $totalReceivePoints = 0;
        $totalAbilityValue  = 0;

        if ($getPointsOnly) {
            foreach ($entities as $entity) {
                $pts = $this->calculateTrainingPoints($trainerLevel, (float)$entity->get($ability), $avgTalent, $duration, 'team');
                $totalReceivePoints += $pts;
                $totalAbilityValue += (float)$entity->get($ability);
            }
            $avgPoints = $totalPlayerCount > 0 ? $totalReceivePoints / $totalPlayerCount : 0;
            $this->jsonSuccess([
                'ResultIncrease' => round($avgPoints, 2),
                'SelectedTime'   => $duration,
                'SelectedSkill'  => $ability,
            ]);
            return;
        }

        foreach ($entities as $entity) {
            $originalVal = (float)$entity->get($ability);
            $pts = $this->calculateTrainingPoints($trainerLevel, $originalVal, $avgTalent, $duration, 'team');
            $newVal = min($originalVal + $pts, 100);

            $entity->set($ability, $newVal);
            $p = $entity->toArray();
            $power = $upTable->calcOverallPower($p, $p['position']);
            $salary = $this->calculateSalary($power, (int)$p['age'], (float)$p['talent'], (float)$p['amenity'], (int)$p['howmanytimeplayed']);
            $entity->set('salary', $salary);
            $upTable->save($entity);

            $totalReceivePoints += $pts;
            $totalAbilityValue  += $originalVal;
        }

        $avgAbility = $eligibleCount > 0 ? $totalAbilityValue / $eligibleCount : 0;
        $avgPoints  = $totalPlayerCount > 0 ? $totalReceivePoints / $totalPlayerCount : 0;
        $newChartValue = round($avgAbility + round($avgPoints, 1), 1);

        $teamsTable->setTeamTrainedTime($teamId, $duration);
        $chartTable = $this->fetchTable('TeamTrainCharts');
        $chartTable->save($chartTable->newEntity([
            'team_id'  => $teamId,
            'ability'  => $ability,
            'newvalue' => $newChartValue,
            'time'     => time(),
        ]));

        $this->jsonSuccess([
            'ResultIncrease' => $avgPoints,
            'SelectedTime'   => $duration,
            'SelectedSkill'  => $ability,
        ]);
    }

    public function sellPlayer()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $usersTable = $this->fetchTable('Users');
        $teamsTable = $this->fetchTable('Teams');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];

        $userplayerId = (int)$this->request->getData('userplayerId');
        $giveMePrice  = filter_var($this->request->getData('minmaxCalculaor'), FILTER_VALIDATE_BOOLEAN);

        $playerRow = $upTable->findForSell($userplayerId, $teamId, true);
        if (!$playerRow) {
            $this->jsonFail('player is invalid, or in sell');
            return;
        }

        if (empty($playerRow['tm_id'])) {
            $this->jsonFail('Hire transfer manager');
            return;
        }

        if ((int)$playerRow['player_transfers'] >= (int)$playerRow['max_transfer']) {
            $this->jsonFail('buy season transfer');
            return;
        }

        $power = $upTable->calcOverallPower($playerRow, $playerRow['position']);
        $maxCoin    = $this->calculateSellPrice($power, (int)$playerRow['age'], (float)$playerRow['talent'], (float)$playerRow['amenity'], 'coin');
        $minCoin    = (int)floor($maxCoin - 0.4 * $maxCoin);
        $maxDiamond = $this->calculateSellPrice($power, (int)$playerRow['age'], (float)$playerRow['talent'], (float)$playerRow['amenity'], 'diamond');
        $minDiamond = (int)floor($maxDiamond - 0.4 * $maxDiamond);

        if ($giveMePrice) {
            $this->jsonSuccess([
                'minCoinPrice'    => $minCoin,
                'maxCoinPrice'    => (int)$maxCoin,
                'minDiamondPrice' => $minDiamond,
                'maxDiamondPrice' => (int)$maxDiamond,
            ]);
            return;
        }

        if ((int)$playerRow['age'] > 30) {
            $this->jsonFail('age is more than 30');
            return;
        }

        if ((int)$playerRow['state'] === 2) {
            $this->jsonFail('player already is in sell');
            return;
        }

        $userRow = $usersTable->find()
            ->select(['diamond'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if ((int)$userRow['diamond'] < 1) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'message' => 'not enough diamond',
                'data'    => json_encode(['resource' => 'diamond', 'amount' => 1 - (int)$userRow['diamond']]),
            ]);
            return;
        }

        try {
            $usersTable->adjustCoinAndDiamond($userId, $minCoin, -1);

            if (!$upTable->updateAll(
                [
                    'team_id'    => 0,
                    'coin_price' => $minCoin,
                    'state'      => 0,
                    'time'       => time(),
                ],
                ['id' => $userplayerId, 'team_id' => $teamId]
            )) {
                throw new \Exception('save failed');
            }

            $teamsTable->incrementPlayerTransfers($teamId);
            $this->jsonSuccess(null);
        } catch (\Exception $e) {
            $this->jsonFail('rollback');
        }
    }

    public function sellPlayerInAuction()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $usersTable = $this->fetchTable('Users');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];

        $userplayerId    = (int)$this->request->getData('userplayerId');
        $amount          = (int)$this->request->getData('amount');
        $currency        = (string)$this->request->getData('currency');
        $minmaxCalculaor = filter_var($this->request->getData('minmaxCalculaor'), FILTER_VALIDATE_BOOLEAN);
        $auctionEnd      = time() + 10 * 24 * 3600;

        $playerRow = $upTable->findForSell($userplayerId, $teamId, false);
        if (!$playerRow) {
            $this->jsonFail('player is invalid, or in sell');
            return;
        }

        if (empty($playerRow['tm_id'])) {
            $this->jsonFail('Hire transfer manager');
            return;
        }

        $power = $upTable->calcOverallPower($playerRow, $playerRow['position']);
        $maxCoin    = $this->calculateSellPrice($power, (int)$playerRow['age'], (float)$playerRow['talent'], (float)$playerRow['amenity'], 'coin');
        $minCoin    = (int)floor($maxCoin - 0.4 * $maxCoin);
        $maxDiamond = $this->calculateSellPrice($power, (int)$playerRow['age'], (float)$playerRow['talent'], (float)$playerRow['amenity'], 'diamond');
        $minDiamond = (int)floor($maxDiamond - 0.4 * $maxDiamond);

        if ($minmaxCalculaor) {
            $this->jsonSuccess([
                'minCoinPrice'    => $minCoin,
                'maxCoinPrice'    => (int)$maxCoin,
                'minDiamondPrice' => $minDiamond,
                'maxDiamondPrice' => (int)$maxDiamond,
            ]);
            return;
        }

        if ((int)$playerRow['age'] > 30) {
            $this->jsonFail('age is more than 30');
            return;
        }

        if ((int)$playerRow['state'] === 2) {
            $this->jsonFail('player already is in sell');
            return;
        }

        $valid = ($currency === 'coin'    && $amount >= $minCoin    && $amount <= $maxCoin) ||
                 ($currency === 'diamond' && $amount >= $minDiamond && $amount <= $maxDiamond);
        if (!$valid) {
            $this->jsonFail('player sell price is invalid.');
            return;
        }

        $userRow = $usersTable->find()
            ->select(['diamond'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if ((int)$userRow['diamond'] < 1) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'message' => 'not enough diamond',
                'data'    => json_encode(['resource' => 'diamond', 'amount' => 1 - (int)$userRow['diamond']]),
            ]);
            return;
        }

        try {
            $usersTable->adjustDiamond($userId, -1);

            $entity = $upTable->get($userplayerId);
            $entity->set(['state' => 2, 'time' => $auctionEnd]);
            if ($currency === 'coin') {
                $entity->set('coin_price', $amount);
            } else {
                $entity->set('diamond_price', $amount);
            }
            $upTable->save($entity);

            $this->jsonSuccess(null);
        } catch (\Exception $e) {
            $this->jsonFail('rollback');
        }
    }

    public function cancelSellPlayer()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $userplayerId = (int)$this->request->getData('userplayerId');

        $entity = $upTable->find()
            ->where(['id' => $userplayerId, 'team_id' => $auth['teamId'], 'state' => 2])
            ->first();

        if (!$entity) {
            $this->jsonFail('player is invalid');
            return;
        }

        $entity->set(['coin_price' => 0, 'diamond_price' => 0, 'state' => 1, 'time' => 0]);
        $upTable->save($entity);
        $this->jsonSuccess(null);
    }

    public function riddancePlayer()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $teamId = $auth['teamId'];
        $userplayerId = (int)$this->request->getData('userplayerId');

        $entity = $upTable->find()
            ->where(['id' => $userplayerId, 'team_id' => $teamId])
            ->first();

        if (!$entity) {
            $this->jsonFail('player is invalid');
            return;
        }

        $playerCount = $upTable->find()
            ->where(['team_id' => $teamId, 'isretired' => 0])
            ->count();

        if ($playerCount <= 16) {
            $this->jsonFail('your team should have at least 16 players');
            return;
        }

        if ($entity->get('location') === 'in') {
            $this->jsonFail('for fire a player you should bring it out of main tactic');
            return;
        }

        $entity->set(['team_id' => 0, 'state' => 0]);
        $upTable->save($entity);
        $this->jsonSuccess(null);
    }

    public function transferPlayer()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $usersTable = $this->fetchTable('Users');
        $teamsTable = $this->fetchTable('Teams');
        $buyerUserId = $auth['userId'];
        $buyerTeamId = $auth['teamId'];
        $userplayerId = (int)$this->request->getData('userplayerId');

        $seller = $upTable->findMarketPlayer($userplayerId);
        if (!$seller) {
            $this->jsonFail('player is invalid, or in sell');
            return;
        }

        $buyer = $upTable->findBuyerTeamInfo($buyerTeamId);
        if (!$buyer) {
            $this->jsonFail('Buyer team is invalid');
            return;
        }

        if (empty($buyer['max_transfer'])) {
            $this->jsonFail('Hire transfer manager');
            return;
        }

        if ((int)$seller['seller_team_id'] === $buyerTeamId) {
            $this->jsonFail('Nobody can sell a player to himself!');
            return;
        }

        $buyerPlayerCount = $upTable->find()
            ->where(['team_id' => $buyerTeamId, 'isretired' => 0])
            ->count();

        if ($buyerPlayerCount >= 23) {
            $this->jsonFail('you cant have more than 23 players');
            return;
        }

        $seasonTransfers = $this->fetchTable('UserPlayerTransfers')->countSeasonTransfers($buyerTeamId);
        if ($seasonTransfers >= (int)$buyer['max_transfer']) {
            $this->jsonFail('Buyer team cannot have transfer max transfer per season reached');
            return;
        }

        $coinPrice    = (int)$seller['coin_price'];
        $diamondPrice = (int)$seller['diamond_price'];
        $buyerCoin    = (int)$buyer['coin'];
        $buyerDiamond = (int)$buyer['diamond'];

        $hasEnough = ($coinPrice > 0 && $coinPrice <= $buyerCoin) ||
                     ($diamondPrice > 0 && $diamondPrice <= $buyerDiamond);

        if (!$hasEnough) {
            if ($diamondPrice > 0 && $diamondPrice > $buyerDiamond) {
                $this->set('response', [
                    'status'  => 'not enough resource',
                    'message' => 'Buyer team doesn not have enough resource',
                    'data'    => json_encode(['resource' => 'diamond', 'amount' => $diamondPrice - $buyerDiamond]),
                ]);
            } else {
                $this->set('response', [
                    'status'  => 'not enough resource',
                    'message' => 'Buyer team doesn not have enough resource',
                    'data'    => json_encode(['resource' => 'coin', 'amount' => $coinPrice - $buyerCoin]),
                ]);
            }
            return;
        }

        try {
            $shirtnumber = $upTable->getRandomShirtNumber($buyerTeamId);
            $power = $upTable->overallPowerById($userplayerId, $seller['position']);
            $tax = (float)$seller['transfer_tax'];

            $entity = $upTable->get($userplayerId);
            $entity->set([
                'team_id'       => $buyerTeamId,
                'shirtnumber'   => $shirtnumber,
                'placex'        => null,
                'placey'        => null,
                'location'      => 'out',
                'teamwork'      => 40,
                'coin_price'    => 0,
                'diamond_price' => 0,
                'state'         => 1,
            ]);
            $upTable->save($entity);

            $usersTable->adjustCoinAndDiamond($buyerUserId, -$coinPrice, -$diamondPrice);

            $sellerUserId  = (int)$seller['seller_user_id'];
            $creditCoin    = (int)floor($coinPrice    * (1 - $tax / 100));
            $creditDiamond = (int)floor($diamondPrice * (1 - $tax / 100));
            $usersTable->adjustCoinAndDiamond($sellerUserId, $creditCoin, $creditDiamond);

            $buyerTeam = $teamsTable->find()
                ->select(['name'])
                ->where(['id' => $buyerTeamId])
                ->enableHydration(false)
                ->first();

            $this->fetchTable('UserNotifications')->saveTransferNotification(
                $sellerUserId,
                $userplayerId,
                (string)$seller['name'],
                (string)($buyerTeam['name'] ?? '')
            );

            $transfersTable = $this->fetchTable('UserPlayerTransfers');
            $transfersTable->save($transfersTable->newEntity([
                'userplayer_id'  => $userplayerId,
                'buyer_team_id'  => $buyerTeamId,
                'seller_team_id' => (int)$seller['seller_team_id'],
                'age'            => (int)$seller['age'],
                'overall_power'  => $power,
                'fee_coin'       => $coinPrice,
                'fee_diamond'    => $diamondPrice,
                'time'           => time(),
            ]));

            $this->fetchTable('MatchUserPlayerPlaces')->removePlayerFromPendingMatches($buyerTeamId, $userplayerId);
            $this->jsonSuccess(null);
        } catch (\Exception $e) {
            $this->jsonFail('rollback');
        }
    }

    public function healByDiamond()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $usersTable = $this->fetchTable('Users');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];
        $userplayerId = (int)$this->request->getData('userplayerId');

        $entity = $upTable->find()
            ->where(['id' => $userplayerId, 'team_id' => $teamId])
            ->first();

        if (!$entity || (int)$entity->get('injury') <= 0 || (int)$entity->get('endinjurytime') <= 0) {
            $this->jsonFail('player is good');
            return;
        }

        $remainHours = ($entity->get('endinjurytime') - time()) / 3600;
        $diamondCost = (int)ceil($remainHours);

        if ($diamondCost <= 0) {
            $entity->set(['injury' => 0, 'endinjurytime' => 0]);
            $upTable->save($entity);
            $this->jsonSuccess(null);
            return;
        }

        $userRow = $usersTable->find()
            ->select(['diamond'])
            ->where(['id' => $userId])
            ->enableHydration(false)
            ->first();

        if ((int)$userRow['diamond'] < $diamondCost) {
            $this->set('response', [
                'status'  => 'not enough resource',
                'message' => 'not enough diamond',
                'data'    => json_encode(['resource' => 'diamond', 'amount' => $diamondCost - (int)$userRow['diamond']]),
            ]);
            return;
        }

        try {
            $usersTable->adjustDiamond($userId, -$diamondCost);
            $entity->set(['injury' => 0, 'endinjurytime' => 0]);
            $upTable->save($entity);
            $this->jsonSuccess(null);
        } catch (\Exception $e) {
            $this->jsonFail('rollback');
        }
    }

    public function changeCapitan()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $teamId = $auth['teamId'];
        $userplayerId = (int)$this->request->getData('userplayerId');

        $entity = $upTable->find()
            ->where(['id' => $userplayerId, 'team_id' => $teamId, 'location' => 'in'])
            ->first();

        if (!$entity) {
            $this->jsonFail('this userplayer is not yours!');
            return;
        }

        $entity->set('iscaptain', 1);
        $upTable->save($entity);
        $upTable->updateAll(['iscaptain' => 0], ['team_id' => $teamId, 'id !=' => $userplayerId]);
        $this->jsonSuccess(null);
    }

    public function smartTraining()
    {
        $auth = $this->requireAuth();
        if (!$auth) return;

        $upTable = $this->fetchTable('UserPlayers');
        $userId = $auth['userId'];
        $teamId = $auth['teamId'];

        $playerIds = $this->request->getData('playerIds');
        $trainTime = (int)$this->request->getData('trainTime');

        if (empty($playerIds)) {
            $this->jsonFail('no player selected');
            return;
        }

        $playerIdsArray = array_values(array_filter(
            array_map('intval', explode(',', (string)$playerIds)),
            static fn(int $id): bool => $id > 0
        ));
        if ($playerIdsArray === []) {
            $this->jsonFail('no player selected');
            return;
        }
        $trainInfo = $upTable->trainTimeCalculator($userId);
        $trainerLevel = $this->levelConverter($trainInfo['trainerLevel']);
        $durainTrainer = $trainInfo['durainTrainer'];

        $players = $upTable->find()
            ->where([
                'id IN'     => $playerIdsArray,
                'team_id'   => $teamId,
                'istrained' => 0,
                'age <'     => 35,
                'injury'    => 0,
                'isretired' => 0,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $train = [];
        $lastFailMessage = 'no player selected';

        foreach ($players as $player) {
            $position = $player['position'];
            $validPositionAbilities = self::VALID_ABILITIES[$position] ?? [];
            if (empty($validPositionAbilities)) continue;

            $ability1 = $validPositionAbilities[array_rand($validPositionAbilities)];
            $trainInfo = $upTable->trainTimeCalculator($userId);
            $remainTotal  = $trainInfo['remainTotalTrainTime'];
            $remainBought = $trainInfo['remain_bought_train_time'];

            if ($player[$ability1] >= 100) continue;

            $result1 = $this->executeTrain($player, $ability1, $trainTime, $trainerLevel, false, $remainTotal, $remainBought, $teamId, $durainTrainer, $upTable);

            $idx = $player['id'];
            if (!empty($result1['data'])) {
                $train[$idx]['Userplayer'] = $player;
                $train[$idx]['special']    = $result1['data'];
            } else {
                $lastFailMessage = $result1['message'] ?? 'train failed';
            }

            $trainInfo = $upTable->trainTimeCalculator($userId);
            $remainTotal  = $trainInfo['remainTotalTrainTime'];
            $remainBought = $trainInfo['remain_bought_train_time'];

            $teamAbilities = self::VALID_TEAM_ABILITIES;
            $ability2 = $teamAbilities[array_rand($teamAbilities)];

            if ($player[$ability2] >= 100) continue;

            $result2 = $this->executeTrain($player, $ability2, $trainTime, $trainerLevel, false, $remainTotal, $remainBought, $teamId, $durainTrainer, $upTable);

            if (!empty($result2['data'])) {
                if (!isset($train[$idx])) $train[$idx]['Userplayer'] = $player;
                $train[$idx]['general'] = $result2['data'];
            } else {
                $lastFailMessage = $result2['message'] ?? 'train failed';
            }
        }

        $trainInfo = $upTable->trainTimeCalculator($userId);
        $trainTimeData = [
            'remainBoughtTrainTime'      => $trainInfo['remain_bought_train_time'],
            'remainTotalTrainTime'         => $trainInfo['remainTotalTrainTime'],
            'remainStaffBuildingTrainTime' => $trainInfo['remain_staff_building_train_time'],
        ];

        if (!empty($train)) {
            $this->jsonSuccess(['result' => array_values($train), 'trainTimeData' => $trainTimeData]);
        } else {
            $this->jsonFail($lastFailMessage);
        }
    }

    private function levelConverter(string $char): int
    {
        $map = ['A' => 7, 'B' => 6, 'C' => 5, 'D' => 4, 'E' => 3, 'F' => 2, 'G' => 1];
        $c = strtoupper(substr($char, 0, 1));
        return $map[$c] ?? 1;
    }

    private function calculateTrainingPoints(int $trainerLevel, float $ability, float $talent, float $duration, string $type = 'personal'): float
    {
        $amount = ($duration * ($trainerLevel + 6) * (100 - $ability) * $talent) / 2500;

        if ($type === 'personal') {
            if ($amount >= 0.5 && $amount < 1) {
                $amount = 1;
            } elseif ($amount < 0.5) {
                $amount = 0.5;
            }
            if ($amount > 1) {
                $amount = floor($amount);
            }
        }

        return round($amount, 1);
    }

    private function calculateSellPrice(float $power, int $age, float $talent, float $amenity, string $currency): float
    {
        $totalPower = $power + $amenity + 16000 / pow($age, 2) + $talent * 30;

        if ($currency === 'coin') {
            $maxValue = 2500; $maxPrice = 15000000; $ratio = 3;
        } else {
            $maxValue = 2500; $maxPrice = 1000; $ratio = 3;
        }

        $i = $totalPower / ($maxValue / 10);
        $j = pow($i, $ratio);
        return floor($j * ($maxPrice / pow(10, $ratio)));
    }

    private function calculateSalary(float $power, int $age, float $talent, float $amenity, int $howmanyPlay): float
    {
        $B1 = 30; $B2 = 1; $B3 = 10; $B4 = 5.2786; $B5 = 0.0000097; $B6 = 1000; $B7 = 0.002;
        return round(
            $B1 * (exp(1 / $B2 / ($age - 9)) - 1) / 3.5
            * ($talent * 0.02 + 1)
            * (exp($B4 + $power * (exp(($power - 200) * $B5) - 1)) + 250)
            + $B6 * (exp($B7 * $howmanyPlay) - 1)
            + $B3 / 10 * ($amenity - 30),
            0
        );
    }

    private function executeTrain(
        array $player,
        ?string $ability,
        int $duration,
        int $trainerLevel,
        bool $getPointsOnly,
        int $remainTotal,
        int $remainBought,
        int $teamId,
        array $durainTrainer,
        $upTable
    ): array {
        if ($ability === null) {
            return ['status' => 'fail', 'data' => null, 'message' => 'no ability selected'];
        }

        $position = $player['position'];
        if (!in_array($ability, self::VALID_ABILITIES[$position] ?? [], true) && !in_array($ability, self::VALID_TEAM_ABILITIES, true)) {
            return ['status' => 'fail', 'data' => null, 'message' => 'invalid ability'];
        }

        if (!in_array($duration, $durainTrainer, false)) {
            return ['status' => 'fail', 'data' => null, 'message' => 'invalid duration'];
        }

        if ((int)$player['istrained']) {
            return ['status' => 'fail', 'data' => null, 'message' => 'trained'];
        }

        if ((float)$player[$ability] >= 100) {
            return ['status' => 'fail', 'data' => null, 'message' => 'can not train ability is full'];
        }

        if ((int)$player['injury'] > 0) {
            return ['status' => 'fail', 'data' => null, 'message' => 'injured'];
        }

        $receivedPoints = $this->calculateTrainingPoints($trainerLevel, (float)$player[$ability], (float)$player['talent'], (float)$duration);

        if ($getPointsOnly) {
            return ['status' => 'success', 'data' => ['ResultIncrease' => $receivedPoints, 'SelectedTime' => $duration, 'SelectedSkill' => $ability], 'message' => 'Done'];
        }

        if ($duration > $remainTotal) {
            return ['status' => 'fail', 'data' => null, 'message' => 'insufficient train time'];
        }

        $playerId = (int)$player['id'];
        $newVal   = min((float)$player[$ability] + $receivedPoints, 100);
        $power    = $upTable->overallPowerById($playerId, $position);
        $salary   = $this->calculateSalary($power, (int)$player['age'], (float)$player['talent'], (float)$player['amenity'], (int)$player['howmanytimeplayed']);

        try {
            $entity = $upTable->get($playerId);
            $entity->set('istrained', 1);
            $entity->set($ability, $newVal);
            $entity->set('salary', $salary);
            $upTable->save($entity);

            $chartTable = $this->fetchTable('UserPlayerTrainCharts');
            $chartTable->save($chartTable->newEntity([
                'userplayer_id' => $playerId,
                'ability'       => $ability,
                'newvalue'      => $newVal,
                'time'          => time(),
            ]));

            $this->fetchTable('Teams')->applyPlayerTrainTimeUsage($teamId, $duration, $remainBought);

            return ['status' => 'success', 'data' => ['ResultIncrease' => $receivedPoints, 'SelectedTime' => $duration, 'SelectedSkill' => $ability], 'message' => 'Done'];
        } catch (\Exception $e) {
            return ['status' => 'fail', 'data' => null, 'message' => 'rollback'];
        }
    }

    private function reformatTrainChart(array $rawCharts): ?array
    {
        if ($rawCharts === []) {
            return null;
        }

        $minTime = 2000000000;
        $maxTime = 0;

        foreach ($rawCharts as $row) {
            $t = (int)$row['time'];
            if ($t < $minTime) $minTime = $t;
            if ($t > $maxTime) $maxTime = $t;
        }

        $grouped = [];
        foreach ($rawCharts as $row) {
            $grouped[$row['ability']][] = ['newvalue' => $row['newvalue'], 'time' => (int)$row['time']];
        }

        foreach ($grouped as $ability => $entries) {
            $times = array_column($entries, 'time');
            if (!in_array($minTime, $times)) {
                array_unshift($grouped[$ability], ['newvalue' => $entries[0]['newvalue'], 'time' => $minTime]);
            }
            if (!in_array($maxTime, $times)) {
                $grouped[$ability][] = ['newvalue' => end($grouped[$ability])['newvalue'], 'time' => $maxTime];
            }
        }

        return $grouped;
    }

    /**
     * Admin/balance tool — sets all abilities on team 1 players to fixed values (legacy parity).
     */
    public function changeSkill()
    {
        $this->viewBuilder()->disableAutoRender();

        $teamId = 1;
        $power = 30;
        $salary = 500;
        $upTable = $this->fetchTable('UserPlayers');
        $players = $upTable->getAllUserplayerInfo($teamId);

        $abilityBase = ['experience', 'pacc', 'dexterity', 'stamina', 'balance', 'teamwork'];
        $byPosition = [
            'GK'  => ['gktake', 'gkreflex', 'gkhandle', 'gkthrow'],
            'DEF' => ['speed', 'tackling', 'control', 'marking'],
            'MID' => ['speed', 'curve', 'placekick', 'playmaking'],
            'ATT' => ['speed', 'power', 'accuracy', 'placekick'],
        ];

        foreach ($players as $entry) {
            $player = $entry['Userplayer'] ?? $entry;
            $position = (string)($player['position'] ?? 'ATT');
            $abilities = array_merge($abilityBase, $byPosition[$position] ?? $byPosition['ATT']);

            $sets = ['salary' => $salary];
            foreach ($abilities as $ab) {
                $sets[$ab] = $power;
            }
            $upTable->updateAll($sets, ['id' => (int)$player['id']]);
        }

        echo 'done';
    }

    public function playerLogoFixer(int $userplayerId)
    {
        $layout = PlayerLogoFixerService::fix($userplayerId);
        if (!$layout) {
            $this->jsonFail('Logo not found.');
            return;
        }
        $this->jsonSuccess($layout);
    }

    public function deletuserplayer()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $id = (int)$this->request->getData('id');
        if ($id <= 0) {
            $this->jsonFail('invalid id');
            return;
        }

        $this->fetchTable('UserPlayers')->deleteAll(['id' => $id]);
        $this->jsonSuccess(null, __('Done'));
    }
}
