<?php
declare(strict_types=1);

namespace App\Service;

use App\Lib\ProcessLocker;
use App\Service\LocaleService;
use App\Service\PlayerLogoFixerService;
use Cake\Log\Log;
use Cake\ORM\TableRegistry;

class TransferAuctionService
{
    public function userAuction(int $userId, int $teamId): ?array
    {
        $transfersTable = TableRegistry::getTableLocator()->get('Transfers');
        $auctionsTable = TableRegistry::getTableLocator()->get('UserAuctions');
        $leagueTables = TableRegistry::getTableLocator()->get('LeagueTables');

        $leagueRow = $leagueTables->teamLeagueTable($teamId);
        $division = (int)($leagueRow['League']['division'] ?? 100);
        $time = time();

        $joined = $auctionsTable->find()
            ->select(['transfer_id'])
            ->where(['team_id' => $teamId])
            ->orderBy(['transfer_id' => 'ASC'])
            ->enableHydration(false)
            ->all()
            ->extract('transfer_id')
            ->toList();

        $joinedIds = array_values(array_unique(array_map('intval', $joined)));
        sort($joinedIds, SORT_NUMERIC);

        if (count($joinedIds) < 10) {
            $need = 10 - count($joinedIds);
            $query = $transfersTable->find()
                ->select(['id'])
                ->where([
                    'state' => 0,
                    'type' => 'auction',
                    'endtime >' => $time,
                    'starttime <=' => $time,
                    'mindivision <=' => $division,
                    'maxdivision >=' => $division,
                    'registered_user <' => 15,
                ])
                ->order('rand()')
                ->limit($need);

            if ($joinedIds !== []) {
                $query->where(['id NOT IN' => $joinedIds]);
            }

            $newIds = $query->enableHydration(false)->all()->extract('id')->map(fn($id) => (int)$id)->toList();
            foreach ($newIds as $transferId) {
                if ($auctionsTable->exists(['team_id' => $teamId, 'transfer_id' => $transferId])) {
                    continue;
                }
                $auctionsTable->save($auctionsTable->newEntity([
                    'transfer_id' => $transferId,
                    'team_id'     => $teamId,
                ]));
                $transfersTable->updateAll(
                    ['registered_user' => $transfersTable->query()->newExpr('registered_user + 1')],
                    ['id' => $transferId]
                );
                $joinedIds[] = $transferId;
            }
            $joinedIds = array_values(array_unique($joinedIds));
        }

        if ($joinedIds !== []) {
            $this->botBidder($joinedIds);
        }

        if ($joinedIds === []) {
            return null;
        }

        $rows = $transfersTable->find()
            ->where([
                'Transfers.id IN' => $joinedIds,
                'Transfers.starttime <=' => $time,
                'Transfers.state' => 0,
            ])
            ->orderBy(['Transfers.id' => 'ASC'])
            ->contain([
                'UserBids' => function ($q) {
                    return $q->orderBy(['UserBids.coin' => 'DESC'])
                        ->contain(['Users' => ['fields' => ['id', 'teamname']]]);
                },
                'UserPlayers',
                'Players',
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $result = [];
        foreach ($rows as $row) {
            $item = $this->formatAuctionRow($row);
            if ((int)($item['Transfer']['extratime'] ?? 0) > (int)($item['Transfer']['endtime'] ?? 0)) {
                $hasBid = false;
                foreach ($item['Userbid'] ?? [] as $bid) {
                    if ((int)($bid['user_id'] ?? 0) === $userId) {
                        $hasBid = true;
                        break;
                    }
                }
                if (!$hasBid) {
                    continue;
                }
            }
            if (!empty($item['Userbid'][0])) {
                $item['Userbid'][0]['coin'] = (int)$item['Userbid'][0]['coin'] + 10000;
                $item['Userbid'][0]['diamond'] = (int)$item['Userbid'][0]['diamond'] + 1;
            } else {
                $item['Transfer']['mincoin'] = (int)$item['Transfer']['mincoin'] + 10000;
                $item['Transfer']['mindiamond'] = (int)$item['Transfer']['mindiamond'] + 1;
            }
            $result[] = $item;
        }

        return $result === [] ? null : $result;
    }

    public function transferDetail(int $transferId): ?array
    {
        $row = TableRegistry::getTableLocator()->get('Transfers')->find()
            ->where(['Transfers.id' => $transferId])
            ->contain([
                'UserBids' => function ($q) {
                    return $q->orderBy(['UserBids.coin' => 'DESC'])
                        ->contain(['Users' => ['fields' => ['id', 'teamname']]]);
                },
                'UserPlayers',
                'Players',
            ])
            ->enableHydration(false)
            ->first();

        return $row ? $this->formatAuctionRow($row) : null;
    }

    public function endAuctionTime(): int
    {
        $time = time();
        $hour = (int)date('G', $time);
        if ($hour > 2 && $hour < 8) {
            $hour = 8;
        }

        return mktime($hour, 0, 0, (int)date('n', $time), (int)date('j', $time), (int)date('Y', $time)) + 3600;
    }

    public function createAuction(): int
    {
        $settingsTable = TableRegistry::getTableLocator()->get('Settings');
        $leaguesTable = TableRegistry::getTableLocator()->get('Leagues');
        $playersTable = TableRegistry::getTableLocator()->get('Players');
        $transfersTable = TableRegistry::getTableLocator()->get('Transfers');

        $season = (int)($settingsTable->getSetting('season') ?? 0);
        $time = time();
        $endAuctionTime = $this->endAuctionTime() + 3600;

        $divisions = $leaguesTable->find()
            ->select(['division'])
            ->where(['season' => $season])
            ->groupBy(['division'])
            ->enableHydration(false)
            ->all()
            ->extract('division')
            ->map(fn($d) => (int)$d)
            ->toList();

        $entities = [];
        foreach ($divisions as $division) {
            $players = $playersTable->find()
                ->select(['id', 'coin_price', 'diamond_price'])
                ->where(['division' => $division])
                ->enableHydration(false)
                ->all()
                ->toList();

            if ($players === []) {
                continue;
            }

            $maxDivision = $division >= 10 ? 100 : $division;
            foreach ($players as $player) {
                $entities[] = $transfersTable->newEntity([
                    'player_id'        => (int)$player['id'],
                    'type'             => 'auction',
                    'mindivision'      => $division,
                    'maxdivision'      => $maxDivision,
                    'mincoin'          => (int)$player['coin_price'],
                    'mindiamond'       => (int)$player['diamond_price'],
                    'starttime'        => $time,
                    'endtime'          => $endAuctionTime,
                    'extratime'        => $endAuctionTime,
                    'state'            => 0,
                    'registered_user'  => 0,
                ]);
            }
        }

        if ($entities === []) {
            return 0;
        }

        $transfersTable->saveMany($entities);

        return count($entities);
    }

    public function applyAuction(): int
    {
        $time = time();
        $rows = TableRegistry::getTableLocator()->get('Transfers')->find()
            ->select(['id'])
            ->where([
                'state'      => 0,
                'type'       => 'auction',
                'extratime <' => $time,
            ])
            ->enableHydration(false)
            ->all()
            ->toList();

        $processed = 0;
        foreach ($rows as $row) {
            $this->whoIsAuctionWinner((int)$row['id']);
            $processed++;
        }

        return $processed;
    }

    public function whoIsAuctionWinner(int $transferId): void
    {
        $locked = ProcessLocker::lock("lock:auction:winner:{$transferId}", function () use ($transferId) {
            $transfersTable = TableRegistry::getTableLocator()->get('Transfers');
            $usersTable = TableRegistry::getTableLocator()->get('Users');
            $teamsTable = TableRegistry::getTableLocator()->get('Teams');
            $playersTable = TableRegistry::getTableLocator()->get('UserPlayers');
            $notificationsTable = TableRegistry::getTableLocator()->get('UserNotifications');
            $connection = $transfersTable->getConnection();

            $transferInfo = $this->transferDetail($transferId);

            try {
                $connection->transactional(function () use (
                    $transferId,
                    $transferInfo,
                    $transfersTable,
                    $usersTable,
                    $teamsTable,
                    $playersTable,
                    $notificationsTable
                ) {
                    if (empty($transferInfo) || (int)($transferInfo['Transfer']['state'] ?? -1) !== 0) {
                        return;
                    }

                    $transfersTable->updateAll(['state' => 2], ['id' => $transferId, 'state' => 0]);

                    if (empty($transferInfo['Userbid'])) {
                        return;
                    }

                    $playerName = (string)($transferInfo['Player']['name'] ?? '');
                    $userId = (int)$transferInfo['Userbid'][0]['user_id'];
                    $coin = (int)$transferInfo['Userbid'][0]['coin'];
                    $diamond = (int)$transferInfo['Userbid'][0]['diamond'];

                    $userInfo = $usersTable->getUserInfo($userId);
                    if (!$userInfo) {
                        return;
                    }

                    $teamId = (int)($userInfo['team_id'] ?? 0);
                    if ($teamId <= 0) {
                        return;
                    }

                    $teamPlayerCount = $playersTable->find()
                        ->where(['team_id' => $teamId, 'isretired' => 0])
                        ->count();

                    if ($teamPlayerCount >= 23) {
                        Log::debug(
                            "Auction winner skipped roster full transferId={$transferId} userId={$userId} teamId={$teamId}"
                        );
                        return;
                    }

                    $description = LocaleService::withUserLanguage($userId, function () use ($playerName) {
                        return __('you won %s in auction', $playerName);
                    });
                    $usersTable->updateUserInfo([
                        'user_id'     => $userId,
                        'coin'        => -$coin,
                        'diamond'     => -$diamond,
                        'service'     => 'transfer_auction',
                        'description' => $description,
                    ]);

                    $teamsTable->incrementPlayerTransfers($teamId);

                    $catalogPlayer = $transferInfo['Player'] ?? null;
                    if (!$catalogPlayer) {
                        return;
                    }

                    $entity = $playersTable->newEntity([
                        'age'         => (int)$catalogPlayer['age'],
                        'team_id'     => $teamId,
                        'name'        => $playerName,
                        'foot'        => $catalogPlayer['foot'] ?? 'right',
                        'position'    => (string)$catalogPlayer['position'],
                        'talent'      => (int)$catalogPlayer['talent'],
                        'shirtnumber' => rand(58, 100),
                        'experience'  => 30,
                        'pacc'        => (int)$catalogPlayer['pacc'],
                        'speed'       => (int)$catalogPlayer['speed'],
                        'power'       => (int)$catalogPlayer['power'],
                        'accuracy'    => (int)$catalogPlayer['accuracy'],
                        'dexterity'   => (int)$catalogPlayer['dexterity'],
                        'placekick'   => (int)$catalogPlayer['placekick'],
                        'tackling'    => (int)$catalogPlayer['tackling'],
                        'curve'       => (int)$catalogPlayer['curve'],
                        'balance'     => (int)$catalogPlayer['balance'],
                        'amenity'     => (int)$catalogPlayer['amenity'],
                        'control'     => (int)$catalogPlayer['control'],
                        'marking'     => (int)$catalogPlayer['marking'],
                        'playmaking'  => (int)$catalogPlayer['playmaking'],
                        'gktake'      => (int)$catalogPlayer['gktake'],
                        'gkreflex'    => (int)$catalogPlayer['gkreflex'],
                        'gkhandle'    => (int)$catalogPlayer['gkhandle'],
                        'gkthrow'     => (int)$catalogPlayer['gkthrow'],
                        'teamwork'    => (int)$catalogPlayer['teamwork'],
                        'confidence'  => (int)$catalogPlayer['confidence'],
                        'wfusage'     => (int)$catalogPlayer['wfusage'],
                        'stamina'     => (int)$catalogPlayer['stamina'],
                        'salary'      => (int)$catalogPlayer['salary'],
                        'form'        => 5,
                        'cond'        => '100',
                        'injury'      => 0,
                        'isretired'   => 0,
                        'location'    => 'out',
                        'placex'      => 0,
                        'placey'      => 0,
                        'iscaptain'   => 0,
                    ]);

                    if (!$playersTable->save($entity)) {
                        throw new \RuntimeException('Failed to save auction winner player');
                    }

                    $userplayerId = (int)$entity->get('id');
                    PlayerLogoFixerService::fix($userplayerId);

                    $notificationsTable->saveNotification(
                        $userId,
                        $userplayerId,
                        $playerName,
                        null,
                        'won auction'
                    );
                });
            } catch (\Throwable $e) {
                Log::error('whoIsAuctionWinner failed transferId=' . $transferId . ' message=' . $e->getMessage());
                throw $e;
            }
        });

        if ($locked === false) {
            Log::debug("whoIsAuctionWinner skipped locked transferId={$transferId}");
        }
    }

    public function botBidder(array $transferIds): void
    {
        if ($transferIds === []) {
            return;
        }
        $sorted = array_values(array_unique(array_map('intval', $transferIds)));
        sort($sorted, SORT_NUMERIC);
        $transferId = (int)$sorted[0];
        $bot = $this->botFinder($transferId);
        TableRegistry::getTableLocator()->get('UserBids')->bidTransfer(
            $transferId,
            (int)$bot['userId'],
            (int)$bot['teamId'],
            true
        );
    }

    private function botFinder(int $transferId): array
    {
        $teamsTable = TableRegistry::getTableLocator()->get('Teams');
        $team100 = $teamsTable->find()
            ->select(['id'])
            ->where(['user_id' => 100])
            ->enableHydration(false)
            ->first();
        if ($team100) {
            return ['userId' => 100, 'teamId' => (int)$team100['id']];
        }

        $transferInfo = $this->transferDetail($transferId);
        if (!$transferInfo) {
            return ['userId' => 100, 'teamId' => 100];
        }

        $minDivision = (int)$transferInfo['Transfer']['mindivision'];
        $maxDivision = (int)$transferInfo['Transfer']['maxdivision'];
        $leagueTablesTable = TableRegistry::getTableLocator()->get('LeagueTables');

        $rows = $leagueTablesTable->find()
            ->contain([
                'Leagues',
                'Teams' => [
                    'Users' => ['fields' => ['id', 'group_id']],
                ],
            ])
            ->matching('Leagues', function ($q) use ($minDivision, $maxDivision) {
                return $q->where([
                    'Leagues.division <=' => $minDivision + 1,
                    'Leagues.division >=' => $maxDivision,
                    'Leagues.endtime >'   => time(),
                ]);
            })
            ->enableHydration(false)
            ->all()
            ->toList();

        shuffle($rows);
        foreach ($rows as $row) {
            $team = $row['team'] ?? $row['teams'] ?? [];
            $user = $team['user'] ?? $team['users'] ?? [];
            if ((int)($user['group_id'] ?? 0) === 6) {
                return [
                    'userId' => (int)($team['user_id'] ?? $user['id'] ?? 100),
                    'teamId' => (int)($team['id'] ?? 100),
                ];
            }
        }

        return ['userId' => 100, 'teamId' => 100];
    }

    private function formatAuctionRow(array $row): array
    {
        $bids = [];
        foreach ($row['user_bids'] ?? $row['userbids'] ?? [] as $bid) {
            $user = $bid['user'] ?? $bid['users'] ?? $bid['User'] ?? [];
            unset($bid['user'], $bid['users'], $bid['User']);
            $bids[] = array_merge($bid, ['User' => $user]);
        }

        $player = $row['user_player'] ?? $row['userplayer'] ?? $row['userplayers'] ?? null;
        if ($player === null) {
            $player = $this->emptyUserplayer();
        }

        $catalogPlayer = $row['player'] ?? $row['players'] ?? null;
        unset(
            $row['user_bids'],
            $row['userbids'],
            $row['user_player'],
            $row['userplayer'],
            $row['userplayers'],
            $row['player'],
            $row['players']
        );

        return [
            'Transfer'   => $row,
            'Userbid'    => $bids,
            'Userplayer' => $player,
            'Player'     => $catalogPlayer,
        ];
    }

    private function emptyUserplayer(): array
    {
        $fields = [
            'id', 'team_id', 'name', 'age', 'position', 'foot', 'talent', 'shirtnumber', 'experience',
            'pacc', 'speed', 'power', 'accuracy', 'dexterity', 'placekick', 'tackling', 'curve', 'balance',
            'amenity', 'control', 'marking', 'playmaking', 'gktake', 'gkreflex', 'gkhandle', 'gkthrow',
            'teamwork', 'confidence', 'wfusage', 'stamina', 'salary', 'form', 'cond', 'injury', 'isretired',
            'location', 'placex', 'placey', 'iscaptain', 'state', 'coin_price', 'diamond_price', 'time',
            'agechecker', 'mentality', 'endinjurytime', 'hasphoto', 'howmanytimeplayed', 'istrained',
            'player_id', 'salary_time', 'startinjurytime', 'suspended',
        ];
        $row = [];
        foreach ($fields as $field) {
            $row[$field] = null;
        }

        return $row;
    }
}
