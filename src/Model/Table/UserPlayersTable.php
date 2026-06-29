<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;

class UserPlayersTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string { return 'game'; }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_players');
        $this->setPrimaryKey('id');
    
        // Associations from CakePHP 2
        $this->belongsTo('Teams', ['foreignKey' => 'team_id']);
        $this->hasMany('UserPlayerTrainCharts', ['foreignKey' => 'userplayer_id']);
        $this->hasMany('MatchEvents', ['foreignKey' => 'userplayer_id']);
        $this->hasMany('UserPlayerCards', ['foreignKey' => 'userplayer_id']);
        $this->hasMany('SellerUserPlayerTransfers', ['foreignKey' => 'userplayer_id', 'className' => 'UserPlayerTransfers']);
        $this->hasMany('UserNotifications', ['foreignKey' => 'userplayer_id']);
        $this->hasOne('UserPlayerLogos', [
            'foreignKey' => 'userplayer_id',
            'fields' => ['userplayer_id', 'layout_data', 'layout_version', 'updated_at'],
        ]);
    }

    public function getAllUserplayerInfo(int $teamId): array
    {
        $rows = $this->find()
            ->where(['team_id' => $teamId, 'isretired' => 0])
            ->contain(['UserPlayerCards'])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $cards = $row['user_player_cards'] ?? $row['userplayercards'] ?? [];
            unset($row['user_player_cards'], $row['userplayercards']);
            $row['Userplayercard'] = $cards;
            $result[] = ['Userplayer' => $row];
        }

        return $result;
    }

    /** Cake2 UsersController::training — flat userPlayer rows (Hash::extract). */
    public function getAllUserplayerInfoFlat(int $teamId): array
    {
        $result = [];
        foreach ($this->getAllUserplayerInfo($teamId) as $row) {
            $player = $row['Userplayer'];
            unset($player['Userplayercard']);
            $result[] = $player;
        }

        return $result;
    }

    public function findWithTeam(int $userplayerId, ?int $teamId = null, bool $requireNonZeroTeam = false): ?array
    {
        $conditions = ['UserPlayers.id' => $userplayerId];
        if ($teamId !== null) {
            $conditions['UserPlayers.team_id'] = $teamId;
        } elseif ($requireNonZeroTeam) {
            $conditions['UserPlayers.team_id !='] = 0;
        }

        $row = $this->find()
            ->where($conditions)
            ->contain([
                'Teams' => [
                    'fields' => ['id', 'homekit', 'awaykit', 'user_id'],
                    'Users'  => ['fields' => ['teamname']],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $team = $row['team'] ?? [];
        $user = $team['users'] ?? $team['user'] ?? [];

        return [
            'userplayer' => $this->stripTeamFields($row),
            'team'       => [
                'id'      => $team['id'] ?? null,
                'user_id' => $team['user_id'] ?? null,
                'homekit' => $team['homekit'] ?? null,
                'awaykit' => $team['awaykit'] ?? null,
                'User'    => ['teamname' => $user['teamname'] ?? null],
            ],
        ];
    }

    private function stripTeamFields(array $row): array
    {
        unset($row['team']);
        return $row;
    }

    public function getMatchEventCounts(int $userplayerId): array
    {
        $counts = [
            'goal' => 0, 'owngoal' => 0, 'yellowcard' => 0, 'redcard' => 0,
            'treatment' => 0, 'injury' => 0, 'manofthematch' => 0,
        ];

        $events = $this->MatchEvents->find()
            ->select(['type'])
            ->where(['userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all();

        foreach ($events as $event) {
            $type = $event['type'];
            if (isset($counts[$type])) {
                $counts[$type]++;
            }
        }

        return $counts;
    }

    public function getTrainChartsRaw(int $userplayerId): array
    {
        return $this->UserPlayerTrainCharts->find()
            ->select(['ability', 'newvalue', 'time'])
            ->where(['userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all()
            ->toList();
    }

    public function overallPowerById(int $userplayerId, string $position): float
    {
        $player = $this->find()
            ->where(['id' => $userplayerId])
            ->enableHydration(false)
            ->first();

        if (!$player) {
            return 0.0;
        }

        return $this->calcOverallPower($player, $position);
    }

    public function calcOverallPower(array $player, string $position): float
    {
        $common = (float)($player['pacc'] ?? 0) + (float)($player['dexterity'] ?? 0)
            + (float)($player['stamina'] ?? 0) + (float)($player['balance'] ?? 0)
            + (float)($player['teamwork'] ?? 0);

        $positionBonus = 0.0;
        switch ($position) {
            case 'GK':
                $positionBonus = (float)($player['gktake'] ?? 0) + (float)($player['gkreflex'] ?? 0)
                    + (float)($player['gkhandle'] ?? 0) + (float)($player['gkthrow'] ?? 0);
                break;
            case 'DEF':
                $positionBonus = (float)($player['speed'] ?? 0) + (float)($player['tackling'] ?? 0)
                    + (float)($player['control'] ?? 0) + (float)($player['marking'] ?? 0);
                break;
            case 'MID':
                $positionBonus = (float)($player['speed'] ?? 0) + (float)($player['curve'] ?? 0)
                    + (float)($player['placekick'] ?? 0) + (float)($player['playmaking'] ?? 0);
                break;
            case 'ATT':
                $positionBonus = (float)($player['speed'] ?? 0) + (float)($player['power'] ?? 0)
                    + (float)($player['accuracy'] ?? 0) + (float)($player['placekick'] ?? 0);
                break;
        }

        return $common + $positionBonus;
    }

    public function getRandomShirtNumber(int $teamId): int
    {
        $taken = $this->find()
            ->select(['shirtnumber'])
            ->where(['team_id' => $teamId])
            ->enableHydration(false)
            ->all()
            ->extract('shirtnumber')
            ->toList();

        do {
            $n = rand(1, 44);
        } while (in_array($n, $taken, true));

        return $n;
    }

    public function trainTimeCalculator(int $userId): array
    {
        $usersTable = $this->fetchTable('Users');
        $userInfo = $usersTable->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        $boughtTrainTime = (int)($userInfo['bought_train_time'] ?? 0);

        $teamRow = $this->Teams->find()
            ->select(['used_bought_trained_time', 'player_trained_time'])
            ->where(['id' => $teamId])
            ->enableHydration(false)
            ->first() ?? [];

        $usedBought = (int)($teamRow['used_bought_trained_time'] ?? 0);
        $usedPlayer = (int)($teamRow['player_trained_time'] ?? 0);

        $staffRow = $this->fetchTable('UserStaffs')->find()
            ->select(['trainer_id'])
            ->contain([
                'Trainers' => ['fields' => ['train_time', 'time_per_person', 'level']],
            ])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        $trainerTrainTime = 0;
        $trainerTimePerPerson = '';
        $trainerLevel = 'G';

        if ($staffRow && !empty($staffRow['trainer'])) {
            $tr = $staffRow['trainer'];
            $trainerTrainTime = (int)($tr['train_time'] ?? 0);
            $trainerTimePerPerson = (string)($tr['time_per_person'] ?? '');
            $trainerLevel = (string)($tr['level'] ?? 'G');
        }

        $buildingRow = $this->fetchTable('UserBuildings')->find()
            ->select(['trainingground_id'])
            ->contain([
                'TrainingGrounds' => ['fields' => ['train_time']],
            ])
            ->where(['user_id' => $userId])
            ->enableHydration(false)
            ->first();

        $tgTrainTime = 0;
        $trainingGround = $buildingRow['training_ground'] ?? $buildingRow['trainingground'] ?? null;
        if ($trainingGround) {
            $tgTrainTime = (int)($trainingGround['train_time'] ?? 0);
        }

        $durainTrainer = [];
        if ($trainerTimePerPerson !== '') {
            foreach (explode(',', $trainerTimePerPerson) as $d) {
                $durainTrainer[] = (float)$d / 2;
            }
        }

        return [
            'durainTrainer'                    => $durainTrainer,
            'remain_bought_train_time'         => $boughtTrainTime - $usedBought,
            'remain_staff_building_train_time' => $trainerTrainTime + $tgTrainTime - $usedPlayer,
            'remainTotalTrainTime'             => $trainerTrainTime + $tgTrainTime + $boughtTrainTime - $usedBought - $usedPlayer,
            'trainerLevel'                     => $trainerLevel,
        ];
    }

    public function teamAbilityAvg(string $ability, int $teamId): float
    {
        $valid = ['pacc', 'dexterity', 'stamina', 'balance', 'wfusage'];
        if (!in_array($ability, $valid, true)) {
            return 99.0;
        }

        $query = $this->find();
        $row = $query
            ->select(['avg' => $query->func()->avg("UserPlayers.$ability")])
            ->where([
                'team_id' => $teamId,
                'isretired' => 0,
                'injury' => 0,
                "$ability <" => 100,
            ])
            ->enableHydration(false)
            ->first();

        return isset($row['avg']) ? (float)$row['avg'] : 99.0;
    }

    public function findForSell(int $userplayerId, int $teamId, bool $withTransferCount = false): ?array
    {
        $contain = [
            'Teams' => [
                'fields' => $withTransferCount ? ['id', 'player_transfers'] : ['id'],
                'Users'  => [
                    'UserStaffs' => [
                        'TransferManagers' => ['fields' => ['id', 'max_transfer']],
                    ],
                ],
            ],
        ];

        $row = $this->find()
            ->where(['UserPlayers.id' => $userplayerId, 'UserPlayers.team_id' => $teamId])
            ->contain($contain)
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $team = $row['team'] ?? [];
        $user = $team['users'] ?? $team['user'] ?? [];
        $staff = $user['user_staff'] ?? $user['userstaff'] ?? [];
        $tm = $staff['transfer_manager'] ?? $staff['transfermanager'] ?? null;

        $result = $row;
        unset($result['team']);
        $result['player_transfers'] = $team['player_transfers'] ?? 0;
        $result['tm_id'] = $tm['id'] ?? null;
        $result['max_transfer'] = $tm['max_transfer'] ?? null;

        return $result;
    }

    public function findMarketPlayer(int $userplayerId): ?array
    {
        $row = $this->find()
            ->select([
                'UserPlayers.id', 'UserPlayers.name', 'UserPlayers.coin_price',
                'UserPlayers.diamond_price', 'UserPlayers.age', 'UserPlayers.position',
            ])
            ->where(['UserPlayers.id' => $userplayerId, 'UserPlayers.state' => 2])
            ->contain([
                'Teams' => [
                    'fields' => ['id'],
                    'Users'  => [
                        'fields' => ['id'],
                        'UserBuildings' => [
                            'TransferBuildings' => ['fields' => ['transfer_tax']],
                        ],
                    ],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return null;
        }

        $team = $row['team'] ?? [];
        $user = $team['users'] ?? $team['user'] ?? [];
        $building = $user['user_building'] ?? $user['user_buildings'] ?? $user['userbuilding'] ?? [];
        $tb = $building['transfer_building'] ?? $building['transferbuilding'] ?? null;

        return [
            'id'              => $row['id'],
            'name'            => $row['name'],
            'coin_price'      => $row['coin_price'],
            'diamond_price'   => $row['diamond_price'],
            'age'             => $row['age'],
            'position'        => $row['position'],
            'seller_team_id'  => $team['id'] ?? null,
            'seller_user_id'  => $user['id'] ?? null,
            'transfer_tax'    => (float)($tb['transfer_tax'] ?? 0),
        ];
    }

    public function findBuyerTeamInfo(int $teamId): ?array
    {
        $team = $this->Teams->find()
            ->where(['Teams.id' => $teamId])
            ->contain([
                'Users' => [
                    'fields' => ['id', 'coin', 'diamond'],
                    'UserStaffs' => [
                        'TransferManagers' => ['fields' => ['max_transfer']],
                    ],
                ],
            ])
            ->enableHydration(false)
            ->first();

        if (!$team) {
            return null;
        }

        $user = $team['users'] ?? $team['user'] ?? [];
        $staff = $user['user_staff'] ?? $user['userstaff'] ?? [];
        $tm = $staff['transfer_manager'] ?? $staff['transfermanager'] ?? null;

        return [
            'user_id'      => $user['id'] ?? null,
            'coin'         => $user['coin'] ?? 0,
            'diamond'      => $user['diamond'] ?? 0,
            'max_transfer' => $tm['max_transfer'] ?? null,
        ];
    }

    public function searchOnMarket(array $data): array
    {
        $length    = (int)($data['length'] ?? 20);
        $start     = (int)($data['start'] ?? 0);
        $position  = (string)($data['position'] ?? '');
        $minPrice  = (int)($data['minPrice'] ?? 0);
        $maxPrice  = (int)($data['maxPrice'] ?? 0);
        $priceType = (string)($data['priceType'] ?? 'both');
        $minOverall = (int)($data['minoverall_power'] ?? 0);
        $maxOverall = (int)($data['maxoverall_power'] ?? 9999);

        $validAbilities = [
            'GK'  => ['gktake', 'gkreflex', 'gkhandle', 'gkthrow'],
            'DEF' => ['speed', 'tackling', 'control', 'marking'],
            'MID' => ['speed', 'curve', 'placekick', 'playmaking'],
            'ATT' => ['speed', 'power', 'accuracy', 'placekick'],
        ];

        $query = $this->find()
            ->select(['kit' => 'Teams.homekit'])
            ->leftJoinWith('Teams')
            ->where(['UserPlayers.state' => 2, 'UserPlayers.position' => $position]);

        $commonAbilities = ['pacc', 'dexterity', 'stamina', 'balance', 'amenity', 'confidence', 'teamwork', 'wfusage', 'talent'];
        foreach ($commonAbilities as $ab) {
            $min = (int)($data["min$ab"] ?? 0);
            $max = (int)($data["max$ab"] ?? 100);
            $query->where(["UserPlayers.$ab >=" => $min, "UserPlayers.$ab <=" => $max]);
        }

        foreach ($validAbilities[$position] ?? [] as $ab) {
            $min = (int)($data["min$ab"] ?? 0);
            $max = (int)($data["max$ab"] ?? 100);
            $query->where(["UserPlayers.$ab >=" => $min, "UserPlayers.$ab <=" => $max]);
        }

        if ($maxPrice > 0 && $priceType === 'both') {
            $query->where([
                'OR' => [
                    ['UserPlayers.coin_price >=' => $minPrice, 'UserPlayers.coin_price <=' => $maxPrice],
                    ['UserPlayers.diamond_price >=' => $minPrice, 'UserPlayers.diamond_price <=' => $maxPrice],
                ],
            ]);
        } elseif ($maxPrice > 0 && $priceType === 'coin') {
            $query->where(['UserPlayers.coin_price >=' => $minPrice, 'UserPlayers.coin_price <=' => $maxPrice]);
        } elseif ($maxPrice > 0 && $priceType === 'diamond') {
            $query->where(['UserPlayers.diamond_price >=' => $minPrice, 'UserPlayers.diamond_price <=' => $maxPrice]);
        } elseif ($maxPrice === 0 && $priceType === 'coin') {
            $query->where(['UserPlayers.coin_price >' => 0]);
        } elseif ($maxPrice === 0 && $priceType === 'diamond') {
            $query->where(['UserPlayers.diamond_price >' => 0]);
        } else {
            $query->where([
                'OR' => [
                    ['UserPlayers.coin_price >' => 0],
                    ['UserPlayers.diamond_price >' => 0],
                ],
            ]);
        }

        $rows = $query
            ->limit($length)
            ->offset($start)
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $power = $this->calcOverallPower($row, $row['position'] ?? $position);
            if ($power >= $minOverall && $power <= $maxOverall) {
                $result[] = $row;
            }
        }

        return $result;
    }

    public function getAllUserplayerInfoSimple(int $teamId, array $location = ['in', 'out', 'bench']): array
    {
        $rows = $this->find()
            ->where([
                'team_id' => $teamId,
                'location IN' => $location,
                'isretired' => 0,
            ])
            ->orderBy(['id' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->toList();

        return array_map(fn(array $row) => ['Userplayer' => $row], $rows);
    }

    public function suspend(?int $userplayerId, ?int $teamId, int $suspend): void
    {
        $conditions = [];
        if ($userplayerId) {
            $conditions['id'] = $userplayerId;
        }
        if ($teamId) {
            $conditions['team_id'] = $teamId;
        }
        if ($conditions === []) {
            throw new \RuntimeException('suspend requires userplayerId or teamId');
        }

        $this->updateAll(['suspended' => $suspend], $conditions);
    }

    public function applyMatchConditionsForTeam(int $userId, int $teamId, int $matchId, int $winnerTeamId): void
    {
        $placesTable = $this->fetchTable('MatchUserPlayerPlaces');
        $afterMatchTable = $this->fetchTable('UserPlayerAfterMatchConditions');
        $cardsTable = $this->fetchTable('UserPlayerCards');
        $notificationsTable = $this->fetchTable('UserNotifications');
        $usersTable = $this->fetchTable('Users');

        $userplayers = $this->getAllUserplayerInfo($teamId);
        $userplayerIds = array_map(fn(array $row) => (int)$row['Userplayer']['id'], $userplayers);
        $matchUserPlayers = $placesTable->mergeMatchPlaces($matchId, $teamId, $userplayerIds, $userplayers);
        $matchPlaceIds = $placesTable->getUserplayerIdsByLocation($matchId, $teamId, 'in');

        $conditionRows = $afterMatchTable->find()
            ->where(['match_id' => $matchId, 'userplayer_id IN' => $userplayerIds])
            ->enableHydration(false)
            ->all()
            ->toList();
        $userplayerNewCondition = $conditionRows;

        foreach ($matchUserPlayers as $userplayer) {
            $isOut = false;
            $player = $userplayer['Userplayer'];
            $userplayerId = (int)$player['id'];

            if (!empty($player['suspended'])) {
                $this->suspend($userplayerId, null, 0);
                $cardsTable->deleteUserplayerCard($userplayerId);
                $notificationsTable->deleteNotification($userplayerId, 'suspended');
                $notificationsTable->deleteNotification($userplayerId, 'red card');
            }

            $yellowcardCount = 0;
            $yellowcardMatches = [];
            $userplayercardsInfo = $cardsTable->getAllUserPlayerCardsInfo($userplayerId);

            if ($userplayercardsInfo !== []) {
                foreach ($userplayercardsInfo as $value2) {
                    $card = $value2['Userplayercard'];
                    if (($player['location'] ?? '') !== 'out') {
                        if ($card['card'] === 'yellowcard') {
                            $yellowcardCount++;
                            $yellowcardMatches[] = (int)$card['match_id'];
                        }
                        if ($yellowcardCount === 3 || $card['card'] === 'redcard') {
                            $this->suspend($userplayerId, null, 1);
                            $this->substituteAfterMatch(
                                $userplayerId,
                                $matchPlaceIds,
                                $teamId,
                                (int)$player['placex'],
                                (int)$player['placey'],
                                (string)$player['position'],
                                (int)$player['iscaptain'],
                                (string)$player['location']
                            );
                            $isOut = true;
                            $this->removeFromPendingMatchTactics($teamId, $userplayerId);
                            $notificationsTable->saveNotification($userId, $userplayerId, (string)$player['name'], null, 'suspended');
                            if ($card['card'] === 'redcard') {
                                $notificationsTable->saveNotification($userId, $userplayerId, (string)$player['name'], null, 'red card');
                            }
                            break;
                        }
                        if ($yellowcardCount === 2 && in_array($matchId, $yellowcardMatches, true)) {
                            $notificationsTable->saveNotification($userId, $userplayerId, (string)$player['name'], null, '2 yellow cards');
                        }
                    }
                }
            }

            foreach ($userplayerNewCondition as $keyNewCondition => $newCondition) {
                if ($userplayerId !== (int)$newCondition['userplayer_id']) {
                    continue;
                }
                if ((int)$newCondition['injury'] <= 0) {
                    continue;
                }

                $this->substituteAfterMatch(
                    $userplayerId,
                    $matchPlaceIds,
                    $teamId,
                    (int)$player['placex'],
                    (int)$player['placey'],
                    (string)$player['position'],
                    (int)$player['iscaptain'],
                    (string)$player['location'],
                    (int)$newCondition['injury'],
                    $isOut
                );
                $notificationsTable->saveNotification($userId, $userplayerId, (string)$player['name'], null, 'injury');
                $endInjuryTime = $usersTable->healCalculator($teamId, (int)$newCondition['injury']);
                $userplayerNewCondition[$keyNewCondition]['startinjurytime'] = time();
                $userplayerNewCondition[$keyNewCondition]['endinjurytime'] = $endInjuryTime ?: time();
                break;
            }
        }

        foreach ($userplayerNewCondition as $key4 => $newCondition) {
            $userplayerId = (int)$newCondition['userplayer_id'];
            $fields = $newCondition;
            unset($fields['id'], $fields['match_id'], $fields['userplayer_id']);

            if ($teamId === $winnerTeamId && 2 > rand(0, 100)) {
                $fields['talent'] = $this->query()->newExpr('talent + 1');
            }

            $sets = [];
            foreach ($fields as $column => $value) {
                if ($value === null || $value === '') {
                    continue;
                }
                $sets[$column] = $value;
            }

            if ($sets !== []) {
                $this->updateAll($sets, ['id' => $userplayerId, 'talent <' => 10]);
            }
        }
    }

    public function substituteAfterMatch(
        int $userplayerId,
        array $matchPlaceIds,
        int $teamId,
        int $placex,
        int $placey,
        string $playerPosition,
        int $iscaptain,
        string $location,
        int $injury = 0,
        bool $isOut = false
    ): void {
        $currentPlayer = $this->find()
            ->select(['id', 'location'])
            ->where(['id' => $userplayerId])
            ->enableHydration(false)
            ->first();

        if (!$currentPlayer) {
            throw new \RuntimeException('Player not found for substitute');
        }

        $wasInMatchLineup = $location === 'in';
        $isCurrentlyInLiveLineup = ($currentPlayer['location'] ?? '') === 'in';
        $shouldMoveOldPlayerOut = $wasInMatchLineup && $isCurrentlyInLiveLineup;
        $shouldBringReplacement = $shouldMoveOldPlayerOut && !$isOut;

        $updateOld = ['injury' => $injury];
        if ($shouldMoveOldPlayerOut) {
            $updateOld['location'] = 'out';
            $updateOld['placex'] = 0;
            $updateOld['placey'] = 0;
            $updateOld['iscaptain'] = 0;
        }
        $this->updateAll($updateOld, ['id' => $userplayerId]);

        if (!$shouldBringReplacement) {
            return;
        }

        $positions = array_values(array_diff(['GK', 'DEF', 'MID', 'ATT'], [$playerPosition]));
        $positions[] = $playerPosition;

        $replacement = $this->find()
            ->select(['id'])
            ->where([
                'team_id' => $teamId,
                'id NOT IN' => $matchPlaceIds ?: [0],
                'isretired' => 0,
                'injury' => 0,
                'suspended' => 0,
                'location !=' => 'in',
            ])
            ->orderBy($this->query()->newExpr("FIELD(position, '" . implode("','", $positions) . "') DESC"))
            ->enableHydration(false)
            ->first();

        if (!$replacement) {
            return;
        }

        $this->updateAll([
            'location'  => $location,
            'placex'    => $placex,
            'placey'    => $placey,
            'iscaptain' => $iscaptain,
        ], ['id' => (int)$replacement['id']]);
    }

    public function removeFromPendingMatchTactics(int $teamId, int $userplayerId): void
    {
        $placesTable = $this->fetchTable('MatchUserPlayerPlaces');
        $rows = $placesTable->find()
            ->select(['MatchUserPlayerPlaces.id', 'MatchUserPlayerPlaces.match_id'])
            ->matching('Matches', function ($q) use ($teamId) {
                return $q->where([
                    'Matches.state' => 0,
                    'OR' => [
                        ['Matches.home_team_id' => $teamId],
                        ['Matches.away_team_id' => $teamId],
                    ],
                ]);
            })
            ->where(['MatchUserPlayerPlaces.userplayer_id' => $userplayerId])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return;
        }

        $placeIds = array_column($rows, 'id');
        $matchIds = array_unique(array_column($rows, 'match_id'));
        $placesTable->deleteAll(['id IN' => $placeIds]);
        $this->fetchTable('MatchTeamStrategies')->deleteAll(['match_id IN' => $matchIds]);
    }

    /**
     * @return array{name: string, diamondCostHeal: int}|int
     */
    public function healerCalculator(int $teamId, int $userplayerId): array|int
    {
        $row = $this->find()
            ->where(['id' => $userplayerId, 'team_id' => $teamId])
            ->enableHydration(false)
            ->first();

        if (!$row) {
            return 0;
        }

        $injury    = (int)($row['injury'] ?? 0);
        $endInjury = (int)($row['endinjurytime'] ?? 0);
        if ($injury > 0 && $endInjury > 0) {
            $remainHours = ($endInjury - time()) / 3600;

            return [
                'name'            => (string)($row['name'] ?? ''),
                'diamondCostHeal' => (int)ceil($remainHours),
            ];
        }

        return 0;
    }

    public function healInjured(): int
    {
        $now = time();
        $rows = $this->find()
            ->select(['id'])
            ->where([
                'injury !=' => 0,
                'endinjurytime <' => $now,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $notificationsTable = $this->fetchTable('UserNotifications');
        $healed = 0;

        foreach ($rows as $row) {
            $userplayerId = (int)$row['id'];
            $this->updateAll(['injury' => 0, 'endinjurytime' => 0], ['id' => $userplayerId]);
            $notificationsTable->deleteNotification($userplayerId, 'injury');
            $healed++;
        }

        return $healed;
    }

    public function energyIncreaser(int $amount = 35): void
    {
        $userStaffsTable = $this->fetchTable('UserStaffs');
        $teamsTable = $this->fetchTable('Teams');
        $chunkSize = 10000;
        $lastId = 0;

        while (true) {
            $staffRows = $userStaffsTable->find()
                ->select([
                    'UserStaffs.id',
                    'UserStaffs.user_id',
                    'increase_energy' => 'BodybuildingTrainers.increase_energy',
                ])
                ->innerJoinWith('BodybuildingTrainers')
                ->where([
                    'UserStaffs.bodybuildingtrainer_id >' => 0,
                    'UserStaffs.id >' => $lastId,
                ])
                ->orderBy(['UserStaffs.id' => 'ASC'])
                ->limit($chunkSize)
                ->enableHydration(false)
                ->all()
                ->toList();

            if ($staffRows === []) {
                break;
            }

            $teamsByInc = [];
            foreach ($staffRows as $row) {
                $inc = (int)($row['increase_energy'] ?? 0);
                if ($inc <= 0) {
                    continue;
                }
                $teamId = $teamsTable->teamIdByUserId((int)$row['user_id']);
                if ($teamId) {
                    $teamsByInc[$inc][] = $teamId;
                }
            }

            foreach ($teamsByInc as $inc => $teamIds) {
                $inc = (int)$inc;
                $teamIds = array_values(array_unique($teamIds));
                foreach (array_chunk($teamIds, 1000) as $chunkedTeam) {
                    $this->updateAll(
                        ['cond' => $this->query()->newExpr("LEAST(100, cond + {$inc})")],
                        ['team_id IN' => $chunkedTeam, 'cond <' => 100]
                    );
                }
            }

            $lastId = (int)$staffRows[array_key_last($staffRows)]['id'];
            usleep(20000);
        }

        $minId = (int)($this->find()->select(['id'])->orderBy(['id' => 'ASC'])->enableHydration(false)->first()['id'] ?? 0);
        $maxId = (int)($this->find()->select(['id'])->orderBy(['id' => 'DESC'])->enableHydration(false)->first()['id'] ?? 0);
        if ($maxId <= 0) {
            return;
        }

        $chunkSize = 200000;
        $amount = (int)$amount;

        for ($from = $minId; $from <= $maxId; $from += $chunkSize) {
            $to = $from + $chunkSize - 1;

            $this->updateAll(
                ['cond' => $this->query()->newExpr('cond + ' . $amount)],
                ['id >=' => $from, 'id <=' => $to]
            );

            $this->updateAll(
                ['cond' => 100],
                ['id >=' => $from, 'id <=' => $to, 'cond >' => 100]
            );

            $this->updateAll(
                ['cond' => $this->query()->newExpr('(FLOOR(RAND() * 21) + 10)')],
                ['id >=' => $from, 'id <=' => $to, 'cond <' => 0]
            );

            usleep(20000);
        }
    }

    public function formChanger(int $chunkSize = 200000): void
    {
        $minId = (int)($this->find()->select(['id'])->orderBy(['id' => 'ASC'])->enableHydration(false)->first()['id'] ?? 0);
        $maxId = (int)($this->find()->select(['id'])->orderBy(['id' => 'DESC'])->enableHydration(false)->first()['id'] ?? 0);
        if ($maxId <= 0) {
            return;
        }

        $expr = $this->query()->newExpr('LEAST(5, GREATEST(1, form + (FLOOR(RAND() * 3) - 1)))');

        for ($from = $minId; $from <= $maxId; $from += $chunkSize) {
            $to = $from + $chunkSize - 1;
            $this->updateAll(['form' => $expr], ['id >=' => $from, 'id <=' => $to]);
        }
    }

    public function sellPlayerTimeCheck(): int
    {
        return $this->updateAll(
            ['time' => 0, 'state' => 1],
            ['time <' => time(), 'state' => 2]
        );
    }

    public function ageChecker(int $limit = 10): int
    {
        $rows = $this->find()
            ->select(['UserPlayers.id', 'UserPlayers.name'])
            ->contain([
                'Teams' => [
                    'fields' => ['id', 'user_id'],
                    'Users' => ['fields' => ['id', 'group_id']],
                ],
            ])
            ->where([
                'UserPlayers.team_id >' => 0,
                'UserPlayers.age >' => 36,
                'UserPlayers.agechecker' => 0,
                'UserPlayers.state !=' => 2,
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $notificationsTable = $this->fetchTable('UserNotifications');
        $notified = 0;

        foreach ($rows as $row) {
            $user = $row['team']['user'] ?? $row['Teams']['Users'] ?? null;
            $userId = (int)($user['id'] ?? 0);
            $groupId = (int)($user['group_id'] ?? 0);
            if ($userId <= 0 || $groupId === 6) {
                continue;
            }

            $userplayerId = (int)$row['id'];
            $notificationsTable->saveNotification($userId, $userplayerId, (string)$row['name'], null, 'age');
            $this->updateAll(['agechecker' => 1], ['id' => $userplayerId]);
            $notified++;
        }

        return $notified;
    }

    public function oldPlayerToYoung(int $limit = 10): int
    {
        $rows = $this->find()
            ->select(['id', 'team_id', 'name', 'age', 'position', 'location', 'placex', 'placey', 'iscaptain', 'shirtnumber'])
            ->where([
                'team_id >' => 0,
                'isretired' => 0,
                'age >' => 40,
                'state !=' => 2,
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        $converted = 0;
        foreach ($rows as $row) {
            if ($this->makePlayerYoung($row)) {
                $converted++;
            }
        }

        return $converted;
    }

    private function makePlayerYoung(array $oldUserPlayer): bool
    {
        $oldUserPlayerId = (int)$oldUserPlayer['id'];
        $teamId = (int)$oldUserPlayer['team_id'];
        $position = (string)$oldUserPlayer['position'];
        $skill = static fn(): int => rand(30, 40);

        $playerData = [
            'age'        => rand(14, 23),
            'team_id'    => $teamId,
            'name'       => $this->pickRandomCatalogName($position),
            'foot'       => rand(0, 10) > 8 ? 'l' : 'r',
            'position'   => $position,
            'shirtnumber'=> (int)$oldUserPlayer['shirtnumber'],
            'experience' => $skill(),
            'pacc'       => $skill(),
            'speed'      => $skill(),
            'power'      => $skill(),
            'accuracy'   => $skill(),
            'dexterity'  => $skill(),
            'placekick'  => $skill(),
            'tackling'   => $skill(),
            'curve'      => $skill(),
            'balance'    => $skill(),
            'amenity'    => $skill(),
            'control'    => $skill(),
            'marking'    => $skill(),
            'playmaking' => $skill(),
            'gktake'     => $skill(),
            'gkreflex'   => $skill(),
            'gkhandle'   => $skill(),
            'gkthrow'    => $skill(),
            'teamwork'   => $skill(),
            'confidence' => 70,
            'wfusage'    => $skill(),
            'stamina'    => $skill(),
            'salary'     => '300',
            'form'       => 5,
            'cond'       => 100,
            'injury'     => 0,
            'isretired'  => 0,
            'suspended'  => 0,
            'location'   => $oldUserPlayer['location'],
            'placex'     => (int)$oldUserPlayer['placex'],
            'placey'     => (int)$oldUserPlayer['placey'],
            'iscaptain'  => (int)$oldUserPlayer['iscaptain'],
        ];

        $conn = $this->getConnection();
        $conn->begin();

        try {
            $this->fetchTable('TeamStrategies')->resetTeamStrategy($teamId, $oldUserPlayerId);

            $entity = $this->newEntity($playerData);
            $this->saveOrFail($entity, ['checkRules' => false]);
            $newId = (int)$entity->get('id');

            $this->fetchTable('UserPlayerLogos')->ensureLayoutForUserplayerId($newId);
            $this->updateAll(['isretired' => 1], ['id' => $oldUserPlayerId]);

            $conn->commit();
            return true;
        } catch (\Throwable $e) {
            $conn->rollback();
            return false;
        }
    }

    private function pickRandomCatalogName(string $position): string
    {
        $names = ['GK' => [], 'DEF' => [], 'MID' => [], 'ATT' => []];
        foreach ($this->fetchTable('Players')->playerList() as $row) {
            $pos = is_object($row) ? (string)$row->get('position') : (string)($row['position'] ?? '');
            $name = is_object($row) ? (string)$row->get('name') : (string)($row['name'] ?? '');
            if ($name !== '' && isset($names[$pos])) {
                $names[$pos][] = $name;
            }
        }

        if (!isset($names[$position]) || $names[$position] === []) {
            return 'Player';
        }

        return $names[$position][array_rand($names[$position])];
    }

    public function createUserplayer(int $teamId, string $position, int $skill = 30, int $confidence = 70): int
    {
        $skillRoll = static fn(): int => rand($skill, $skill + 5);
        $entity = $this->newEntity([
            'team_id'     => $teamId,
            'age'         => rand(19, 24),
            'name'        => $this->pickRandomCatalogName($position),
            'position'    => $position,
            'shirtnumber' => rand(1, 40),
            'foot'        => 'r',
            'experience'  => $skillRoll(),
            'pacc'        => $skillRoll(),
            'speed'       => $skillRoll(),
            'power'       => $skillRoll(),
            'accuracy'    => $skillRoll(),
            'dexterity'   => $skillRoll(),
            'placekick'   => $skillRoll(),
            'tackling'    => $skillRoll(),
            'curve'       => $skillRoll(),
            'balance'     => $skillRoll(),
            'amenity'     => $skillRoll(),
            'control'     => $skillRoll(),
            'marking'     => $skillRoll(),
            'playmaking'  => $skillRoll(),
            'gktake'      => $skillRoll(),
            'gkreflex'    => $skillRoll(),
            'gkhandle'    => $skillRoll(),
            'gkthrow'     => $skillRoll(),
            'teamwork'    => $skillRoll(),
            'confidence'  => $confidence,
            'wfusage'     => $skillRoll(),
            'stamina'     => $skillRoll(),
            'potential'   => $skillRoll(),
            'salary'      => '300',
            'form'        => rand(1, 5),
            'cond'        => 100,
            'injury'      => 0,
            'isretired'   => 0,
            'suspended'   => 0,
            'location'    => 'bench',
            'placex'      => 0,
            'placey'      => 0,
            'iscaptain'   => 0,
        ]);

        if (!$this->save($entity, ['checkRules' => false])) {
            return 0;
        }

        return (int)$entity->get('id');
    }

    /**
     * @return array{fixed:int,failed:int}
     */
    public function lessThanOrMoreThanElevenPlayer(): array
    {
        $brokenTeams = $this->getConnection()->execute(
            'SELECT team_id, COUNT(IF(location = "in" AND isretired = 0, 1, NULL)) AS in_count
             FROM user_players
             GROUP BY team_id
             HAVING in_count <> 11'
        )->fetchAll('assoc');

        if ($brokenTeams === []) {
            Log::debug('lessThanOrMoreThanElevenPlayer: no broken teams found');
            return ['fixed' => 0, 'failed' => 0];
        }

        Log::debug('lessThanOrMoreThanElevenPlayer started. broken_team_count=' . count($brokenTeams));

        $lineUp = [
            0  => '1,3',
            1  => '2,2',
            2  => '2,4',
            3  => '3,1',
            4  => '3,5',
            5  => '4,3',
            6  => '5,1',
            7  => '6,5',
            8  => '7,2',
            9  => '7,4',
            10 => '8,3',
        ];
        $slotPositions = ['GK', 'DEF', 'DEF', 'DEF', 'DEF', 'MID', 'MID', 'MID', 'ATT', 'ATT', 'ATT'];

        $fixed = 0;
        $failed = 0;

        foreach ($brokenTeams as $row) {
            $teamId = (int)$row['team_id'];
            $beforeCount = (int)$row['in_count'];
            $createdCount = 0;
            $rosterCount = 0;
            $conn = $this->getConnection();

            try {
                $conn->begin();

                $this->updateAll(
                    ['location' => 'out', 'placex' => 0, 'placey' => 0, 'iscaptain' => 0],
                    ['team_id' => $teamId, 'isretired' => 0]
                );

                $candidates = $this->find()
                    ->select(['id', 'position', 'location', 'injury', 'suspended'])
                    ->where(['team_id' => $teamId, 'isretired' => 0])
                    ->orderBy([
                        $this->query()->newExpr('CASE WHEN location = "in" THEN 0 ELSE 1 END'),
                        $this->query()->newExpr('CASE WHEN injury = 0 AND suspended = 0 THEN 0 ELSE 1 END'),
                        $this->query()->newExpr('FIELD(position, "GK", "DEF", "MID", "ATT")'),
                        'id' => 'ASC',
                    ])
                    ->enableHydration(false)
                    ->all()
                    ->toList();

                $rosterCount = count($candidates);
                Log::debug(sprintf(
                    'lessThanOrMoreThanElevenPlayer fixing team_id=%s before_in_count=%s roster_count=%s',
                    $teamId,
                    $beforeCount,
                    $rosterCount
                ));

                $selectedPlayers = $this->pickEmergencyLineup($candidates, $slotPositions);

                while (count($selectedPlayers) < 11) {
                    $missingSlotIndex = count($selectedPlayers);
                    $missingPosition = $slotPositions[$missingSlotIndex];
                    $newUserplayerId = $this->createUserplayer($teamId, $missingPosition, 30, 70);
                    if ($newUserplayerId <= 0) {
                        throw new \RuntimeException('Could not auto-create missing player');
                    }

                    $selectedPlayers[] = ['id' => $newUserplayerId, 'position' => $missingPosition];
                    $createdCount++;
                }

                foreach ($selectedPlayers as $index => $player) {
                    [$placeX, $placeY] = array_map('intval', explode(',', $lineUp[$index]));
                    $this->updateAll([
                        'location'  => 'in',
                        'placex'    => $placeX,
                        'placey'    => $placeY,
                        'iscaptain' => $index === 0 ? 1 : 0,
                    ], ['id' => (int)$player['id']]);
                }

                $conn->commit();
                $fixed++;
                Log::debug(sprintf(
                    'lessThanOrMoreThanElevenPlayer fixed team_id=%s created_count=%s',
                    $teamId,
                    $createdCount
                ));
            } catch (\Throwable $e) {
                $conn->rollback();
                $failed++;
                Log::error(sprintf(
                    'lessThanOrMoreThanElevenPlayer failed team_id=%s error=%s',
                    $teamId,
                    $e->getMessage()
                ));
            }
        }

        Log::debug('lessThanOrMoreThanElevenPlayer finished. broken_team_count=' . count($brokenTeams));
        return ['fixed' => $fixed, 'failed' => $failed];
    }

    public function makeReadyUserplayerForNextSeason(): void
    {
        $this->updateAll([
            'age'        => $this->query()->newExpr('age + 1'),
            'confidence' => 50,
            'cond'       => 100,
            'form'       => 3,
        ], ['id >' => 0]);
    }

    /**
     * @return array{scanned:int,fixed:int,skipped:int,created:int,errors:int}
     */
    public function fixLineups(int $teamId = 0, int $limit = 0, ?string $ownerType = null): array
    {
        $lineUp = $this->getDefaultLineupTemplate();
        $playerFields = $this->getRepairPlayerFields();

        $report = [
            'scanned' => 0,
            'fixed'   => 0,
            'skipped' => 0,
            'created' => 0,
            'errors'  => 0,
        ];

        $teams = $this->findTeamsForLineupFix($teamId, $limit, $ownerType);

        Log::debug(sprintf(
            'fixLineups started. requested_team=%s owner_type=%s limit=%s team_count=%s',
            $teamId > 0 ? (string)$teamId : 'all',
            $ownerType === null ? 'all' : $ownerType,
            $limit > 0 ? (string)$limit : 'none',
            count($teams)
        ));

        foreach ($teams as $teamRow) {
            $currentTeamId = (int)($teamRow['id'] ?? 0);
            $report['scanned']++;

            $players = $this->find()
                ->select($playerFields)
                ->where(['team_id' => $currentTeamId, 'isretired' => 0])
                ->enableHydration(false)
                ->all()
                ->toList();

            $retiredInCount = (int)$this->find()
                ->where(['team_id' => $currentTeamId, 'location' => 'in', 'isretired' => 1])
                ->count();

            if ($players === [] && $retiredInCount <= 0) {
                $report['skipped']++;
                Log::debug("fixLineups skip team_id={$currentTeamId} reason=no_players");
                continue;
            }

            $problems = $players !== [] ? $this->detectLineupProblems($players) : [];
            if ($retiredInCount > 0) {
                $problems[] = 'retired_players_in_lineup=' . $retiredInCount;
            }
            $problems = array_values(array_unique($problems));

            if ($problems === []) {
                $report['skipped']++;
                continue;
            }

            foreach ($players as $key => $player) {
                $players[$key]['repair_power'] = (int)$this->calcOverallPower(
                    $player,
                    (string)$player['position']
                );
            }

            $buckets = ['GK' => [], 'DEF' => [], 'MID' => [], 'ATT' => [], 'ALL' => []];
            foreach ($players as $player) {
                $position = (string)$player['position'];
                if (isset($buckets[$position])) {
                    $buckets[$position][] = $player;
                }
                $buckets['ALL'][] = $player;
            }

            foreach ($buckets as $bucketKey => $bucketPlayers) {
                usort($bucketPlayers, fn(array $a, array $b): int => $this->compareRepairCandidates($a, $b));
                $buckets[$bucketKey] = $bucketPlayers;
            }

            $conn = $this->getConnection();
            $usedIds = [];
            $starters = [];
            $bench = [];
            $createdCount = 0;

            try {
                $conn->begin();

                foreach ($lineUp as $slot) {
                    $picked = $this->pickRepairPlayer($buckets[$slot['position']], $usedIds, true);

                    if ($picked === null) {
                        $newUserplayerId = $this->createUserplayer($currentTeamId, $slot['position'], 30, 70);
                        if ($newUserplayerId <= 0) {
                            throw new \RuntimeException('Could not create missing lineup player');
                        }

                        $createdCount++;
                        $picked = [
                            'id'           => $newUserplayerId,
                            'position'     => $slot['position'],
                            'location'     => 'bench',
                            'placex'       => 0,
                            'placey'       => 0,
                            'injury'       => 0,
                            'suspended'    => 0,
                            'iscaptain'    => 0,
                            'repair_power' => 0,
                        ];

                        Log::debug(sprintf(
                            'fixLineups auto-created player. team_id=%s new_userplayer_id=%s position=%s',
                            $currentTeamId,
                            $newUserplayerId,
                            $slot['position']
                        ));
                    }

                    $usedIds[(int)$picked['id']] = true;
                    $starters[] = ['slot' => $slot, 'player' => $picked];
                }

                $captainId = $this->pickRepairCaptainId($starters);

                foreach ($buckets['ALL'] as $player) {
                    $playerId = (int)$player['id'];
                    if (isset($usedIds[$playerId]) || !$this->isReadyForLineupRepair($player)) {
                        continue;
                    }

                    $usedIds[$playerId] = true;
                    $bench[] = $player;

                    if (count($bench) >= 7) {
                        break;
                    }
                }

                $this->updateAll(
                    ['location' => 'out', 'placex' => 0, 'placey' => 0, 'iscaptain' => 0],
                    ['team_id' => $currentTeamId]
                );

                foreach ($starters as $starter) {
                    $this->updateAll([
                        'location'  => 'in',
                        'placex'    => (int)$starter['slot']['placex'],
                        'placey'    => (int)$starter['slot']['placey'],
                        'iscaptain' => ((int)$starter['player']['id'] === $captainId) ? 1 : 0,
                    ], ['id' => (int)$starter['player']['id']]);
                }

                foreach ($bench as $benchPlayer) {
                    $this->updateAll([
                        'location'  => 'bench',
                        'placex'    => 0,
                        'placey'    => 0,
                        'iscaptain' => 0,
                    ], ['id' => (int)$benchPlayer['id']]);
                }

                $conn->commit();

                $report['fixed']++;
                $report['created'] += $createdCount;

                Log::debug(sprintf(
                    'fixLineups fixed team_id=%s created_count=%s bench_count=%s problems=%s',
                    $currentTeamId,
                    $createdCount,
                    count($bench),
                    implode(' | ', $problems)
                ));
            } catch (\Throwable $e) {
                $conn->rollback();
                $report['errors']++;
                Log::error(sprintf(
                    'fixLineups failed team_id=%s created_count=%s error=%s',
                    $currentTeamId,
                    $createdCount,
                    $e->getMessage()
                ));
            }
        }

        Log::debug(sprintf(
            'fixLineups finished. scanned=%s fixed=%s skipped=%s created=%s errors=%s',
            $report['scanned'],
            $report['fixed'],
            $report['skipped'],
            $report['created'],
            $report['errors']
        ));

        return $report;
    }

    private function findTeamsForLineupFix(int $teamId, int $limit, ?string $ownerType): array
    {
        $teamsTable = $this->fetchTable('Teams');
        $query = $teamsTable->find()
            ->select(['Teams.id'])
            ->contain(['Users' => ['fields' => ['id', 'group_id']]])
            ->orderBy(['Teams.id' => 'ASC']);

        if ($ownerType !== null) {
            if ($ownerType === 'bot') {
                $query->innerJoinWith('Users', fn($q) => $q->where(['Users.group_id' => 6]));
            } elseif ($ownerType === 'user') {
                $query->innerJoinWith('Users', fn($q) => $q->where(['Users.group_id !=' => 6]));
            } else {
                throw new \InvalidArgumentException('ownerType must be null, "bot", or "user"');
            }
        }

        if ($teamId > 0) {
            $query->where(['Teams.id' => $teamId]);
        }

        if ($limit > 0) {
            $query->limit($limit);
        }

        return $query->enableHydration(false)->all()->toList();
    }

    /**
     * @return list<array{placex:int,placey:int,position:string}>
     */
    private function getDefaultLineupTemplate(): array
    {
        return [
            ['placex' => 1, 'placey' => 3, 'position' => 'GK'],
            ['placex' => 2, 'placey' => 2, 'position' => 'DEF'],
            ['placex' => 2, 'placey' => 4, 'position' => 'DEF'],
            ['placex' => 3, 'placey' => 1, 'position' => 'DEF'],
            ['placex' => 3, 'placey' => 5, 'position' => 'DEF'],
            ['placex' => 5, 'placey' => 2, 'position' => 'MID'],
            ['placex' => 5, 'placey' => 4, 'position' => 'MID'],
            ['placex' => 6, 'placey' => 1, 'position' => 'MID'],
            ['placex' => 6, 'placey' => 5, 'position' => 'MID'],
            ['placex' => 8, 'placey' => 2, 'position' => 'ATT'],
            ['placex' => 8, 'placey' => 4, 'position' => 'ATT'],
        ];
    }

    /**
     * @return list<string>
     */
    private function getRepairPlayerFields(): array
    {
        return [
            'id', 'team_id', 'position', 'location', 'placex', 'placey', 'injury', 'suspended', 'iscaptain',
            'pacc', 'speed', 'power', 'accuracy', 'dexterity', 'placekick', 'tackling', 'curve', 'balance',
            'control', 'marking', 'playmaking', 'gktake', 'gkreflex', 'gkhandle', 'gkthrow', 'teamwork', 'stamina',
        ];
    }

    /**
     * @param list<array<string,mixed>> $players
     * @return list<string>
     */
    private function detectLineupProblems(array $players): array
    {
        $problems = [];
        $inPlayers = [];
        $coords = [];
        $gkAtMainSlot = 0;

        foreach ($players as $player) {
            if (($player['location'] ?? '') === 'in') {
                $inPlayers[] = $player;
            }
        }

        if (count($inPlayers) !== 11) {
            $problems[] = 'invalid_in_count=' . count($inPlayers);
        }

        foreach ($inPlayers as $player) {
            $playerId = (int)$player['id'];
            $position = (string)$player['position'];
            $placeX = (int)$player['placex'];
            $placeY = (int)$player['placey'];
            $coordKey = $placeX . ',' . $placeY;

            if (isset($coords[$coordKey])) {
                $problems[] = 'duplicate_coord=' . $coordKey;
            } else {
                $coords[$coordKey] = $playerId;
            }

            if (!$this->isValidLineupSlotForPosition($position, $placeX, $placeY)) {
                $problems[] = sprintf(
                    'wrong_slot:userplayer_id=%s position=%s coord=%s',
                    $playerId,
                    $position,
                    $coordKey
                );
            }

            if ($position === 'GK' && $placeX === 1 && $placeY === 3) {
                $gkAtMainSlot++;
            }
        }

        if ($gkAtMainSlot !== 1) {
            $problems[] = 'main_gk_slot_count=' . $gkAtMainSlot;
        }

        return array_values(array_unique($problems));
    }

    private function isValidLineupSlotForPosition(string $position, int $placeX, int $placeY): bool
    {
        if ($placeX < 1 || $placeX > 8 || $placeY < 1 || $placeY > 5) {
            return false;
        }

        return match ($position) {
            'GK'  => $placeX === 1 && $placeY === 3,
            'DEF' => in_array($placeX, [2, 3], true),
            'MID' => in_array($placeX, [4, 5, 6], true),
            'ATT' => in_array($placeX, [7, 8], true),
            default => false,
        };
    }

    private function isReadyForLineupRepair(array $player): bool
    {
        return (int)($player['injury'] ?? 0) === 0 && empty($player['suspended']);
    }

    private function compareRepairCandidates(array $a, array $b): int
    {
        $aReady = $this->isReadyForLineupRepair($a) ? 0 : 1;
        $bReady = $this->isReadyForLineupRepair($b) ? 0 : 1;
        if ($aReady !== $bReady) {
            return $aReady <=> $bReady;
        }

        $aIn = (($a['location'] ?? '') === 'in') ? 0 : 1;
        $bIn = (($b['location'] ?? '') === 'in') ? 0 : 1;
        if ($aIn !== $bIn) {
            return $aIn <=> $bIn;
        }

        $aPower = (int)($a['repair_power'] ?? 0);
        $bPower = (int)($b['repair_power'] ?? 0);
        if ($aPower !== $bPower) {
            return $bPower <=> $aPower;
        }

        return ((int)$a['id']) <=> ((int)$b['id']);
    }

    /**
     * @param list<array<string,mixed>> $players
     * @param array<int,bool> $usedIds
     */
    private function pickRepairPlayer(array $players, array $usedIds, bool $mustBeReady = true): ?array
    {
        foreach ($players as $player) {
            $playerId = (int)$player['id'];
            if (isset($usedIds[$playerId])) {
                continue;
            }
            if ($mustBeReady && !$this->isReadyForLineupRepair($player)) {
                continue;
            }

            return $player;
        }

        return null;
    }

    /**
     * @param list<array{slot:array<string,mixed>,player:array<string,mixed>}> $starters
     */
    private function pickRepairCaptainId(array $starters): int
    {
        foreach (['MID', 'DEF', 'ATT', 'GK'] as $position) {
            foreach ($starters as $starter) {
                if (($starter['player']['position'] ?? '') === $position) {
                    return (int)$starter['player']['id'];
                }
            }
        }

        return isset($starters[0]['player']['id']) ? (int)$starters[0]['player']['id'] : 0;
    }

    public function makeBotUserplayerWeak(int $limit = 1000): int
    {
        $rows = $this->find()
            ->select(['UserPlayers.id'])
            ->innerJoinWith('Teams.Users', function ($q) {
                return $q->where(['Users.group_id' => 6]);
            })
            ->where([
                'UserPlayers.team_id >' => 0,
                'UserPlayers.isretired' => 0,
                'UserPlayers.accuracy >' => 35,
            ])
            ->orderBy($this->query()->newExpr('RAND()'))
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $weakRoll = static fn(): int => rand(20, 35);
        $weakened = 0;

        foreach ($rows as $row) {
            $playerId = (int)$row['id'];
            $this->updateAll([
                'experience' => $weakRoll(),
                'pacc'       => $weakRoll(),
                'speed'      => $weakRoll(),
                'power'      => $weakRoll(),
                'accuracy'   => $weakRoll(),
                'dexterity'  => $weakRoll(),
                'placekick'  => $weakRoll(),
                'tackling'   => $weakRoll(),
                'curve'      => $weakRoll(),
                'balance'    => $weakRoll(),
                'amenity'    => $weakRoll(),
                'control'    => $weakRoll(),
                'marking'    => $weakRoll(),
                'playmaking' => $weakRoll(),
                'gktake'     => $weakRoll(),
                'gkreflex'   => $weakRoll(),
                'gkhandle'   => $weakRoll(),
                'gkthrow'    => $weakRoll(),
                'teamwork'   => $weakRoll(),
                'confidence' => $weakRoll(),
                'wfusage'    => $weakRoll(),
                'stamina'    => $weakRoll(),
                'cond'       => 100,
                'injury'     => 0,
            ], ['id' => $playerId]);
            $weakened++;
        }

        return $weakened;
    }

    private function pickEmergencyLineup(array $candidates, array $slotPositions): array
    {
        $selected = [];
        $usedIds = [];

        foreach ($slotPositions as $position) {
            $picked = null;

            foreach ($candidates as $player) {
                $playerId = (int)$player['id'];
                if (isset($usedIds[$playerId])) {
                    continue;
                }
                if ($player['position'] !== $position) {
                    continue;
                }
                $picked = $player;
                break;
            }

            if ($picked === null) {
                foreach ($candidates as $player) {
                    $playerId = (int)$player['id'];
                    if (isset($usedIds[$playerId])) {
                        continue;
                    }
                    $picked = $player;
                    break;
                }
            }

            if ($picked === null) {
                break;
            }

            $usedIds[(int)$picked['id']] = true;
            $selected[] = $picked;
        }

        return $selected;
    }

    public function resetTrainedUserplayer(): int
    {
        return $this->updateAll(['istrained' => 0], ['istrained !=' => 0]);
    }

    public function payUserplayerSalary(int $limit = 100): int
    {
        $now = time();
        $rows = $this->find()
            ->select(['UserPlayers.id', 'UserPlayers.name', 'UserPlayers.salary'])
            ->contain(['Teams' => ['fields' => ['user_id']]])
            ->where([
                'UserPlayers.team_id !=' => 0,
                'UserPlayers.salary_time <=' => $now,
            ])
            ->limit($limit)
            ->enableHydration(false)
            ->all()
            ->toList();

        if ($rows === []) {
            return 0;
        }

        $usersTable = $this->fetchTable('Users');
        $paid = 0;

        foreach ($rows as $row) {
            $userplayerId = (int)$row['id'];
            $userId = (int)($row['team']['user_id'] ?? $row['Teams']['user_id'] ?? 0);
            if ($userId <= 0) {
                $this->deleteAll(['id' => $userplayerId]);
                continue;
            }

            $conn = $this->getConnection();
            $conn->begin();
            try {
                $this->updateAll(['salary_time' => $now + 7 * 86400], ['id' => $userplayerId]);
                $usersTable->updateUserInfo([
                    'user_id'     => $userId,
                    'service'     => 'salary_player',
                    'description' => (string)$row['name'],
                    'coin'        => -(int)$row['salary'],
                ]);
                $conn->commit();
                $paid++;
            } catch (\Throwable $e) {
                $conn->rollback();
            }
        }

        return $paid;
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('team_id');
        $validator->allowEmptyString('player_id');
        $validator->allowEmptyString('name')->maxLength('name', 45);
        $validator->allowEmptyString('age');
        $validator->allowEmptyString('position');
        $validator->allowEmptyString('shirtnumber');
        $validator->allowEmptyString('foot');
        $validator->allowEmptyString('experience');
        $validator->allowEmptyString('mentality');
        $validator->allowEmptyString('pacc');
        $validator->allowEmptyString('speed');
        $validator->allowEmptyString('power');
        $validator->allowEmptyString('accuracy');
        $validator->allowEmptyString('dexterity');
        $validator->allowEmptyString('placekick');
        $validator->allowEmptyString('tackling');
        $validator->allowEmptyString('curve');
        $validator->allowEmptyString('balance');
        $validator->allowEmptyString('amenity');
        $validator->allowEmptyString('control');
        $validator->allowEmptyString('marking');
        $validator->allowEmptyString('playmaking');
        $validator->allowEmptyString('gktake');
        $validator->allowEmptyString('gkreflex');
        $validator->allowEmptyString('gkhandle');
        $validator->allowEmptyString('gkthrow');
        $validator->allowEmptyString('teamwork');
        $validator->allowEmptyString('confidence');
        $validator->allowEmptyString('wfusage');
        $validator->allowEmptyString('stamina');
        $validator->allowEmptyString('talent');
        $validator->allowEmptyString('salary');
        $validator->allowEmptyString('salary_time');
        $validator->allowEmptyString('form');
        $validator->allowEmptyString('cond');
        $validator->allowEmptyString('injury');
        $validator->allowEmptyString('startinjurytime');
        $validator->allowEmptyString('endinjurytime');
        $validator->allowEmptyString('suspended');
        $validator->allowEmptyString('location');
        $validator->allowEmptyString('placex');
        $validator->allowEmptyString('placey');
        $validator->allowEmptyString('iscaptain');
        $validator->allowEmptyString('istrained');
        $validator->allowEmptyString('coin_price');
        $validator->allowEmptyString('diamond_price');
        $validator->allowEmptyString('time');
        $validator->allowEmptyString('howmanytimeplayed');
        $validator->allowEmptyString('hasphoto');
        $validator->allowEmptyString('agechecker');
        $validator->allowEmptyString('isretired');
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['team_id'], 'Teams'), [
            'errorField' => 'team_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
}
}
