<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;

use App\Service\TransferAuctionService;
use Cake\ORM\Locator\LocatorAwareTrait;

class UserBidsTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('user_bids');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
        $this->belongsTo('Transfers', ['foreignKey' => 'transfer_id']);
    }

    public function bidTransfer(int $transferId, int $userId, int $teamId, bool $isBot = false): array
    {
        $usersTable = $this->fetchTable('Users');
        $transfersTable = $this->fetchTable('Transfers');
        $auctionsTable = $this->fetchTable('UserAuctions');
        $playersTable = $this->fetchTable('UserPlayers');
        $staffsTable = $this->fetchTable('UserStaffs');
        $auctionService = new TransferAuctionService();

        $userInfo = $usersTable->getUserInfo($userId);
        if (!$userInfo) {
            if (!$isBot) {
                return ['status' => 'fail', 'message' => 'not your auction', 'data' => null];
            }
            $userInfo = ['coin' => 0, 'diamond' => 0, 'teamname' => ''];
        }
        $teamRow = $this->fetchTable('Teams')->getInfoSimple($teamId);
        if (!$teamRow && $isBot) {
            $teamRow = ['player_transfers' => 0];
        }
        $transfer = $auctionService->transferDetail($transferId);

        if (!$transfer || empty($transfer['Transfer'])) {
            return ['status' => 'fail', 'message' => 'not your auction', 'data' => null];
        }

        $coin = (int)$transfer['Transfer']['mincoin'];
        $diamond = (int)$transfer['Transfer']['mindiamond'];
        $extratime = (int)$transfer['Transfer']['extratime'];

        $lastBid = $this->lastBid($transferId);
        if ($lastBid) {
            $coin = (int)$lastBid['coin'];
            $diamond = (int)$lastBid['diamond'];
        }

        $nextBidCoin = $coin + 10000;
        $nextBidDiamond = $diamond + 1;
        $userCoin = (int)($userInfo['coin'] ?? 0);
        $userDiamond = (int)($userInfo['diamond'] ?? 0);
        $playerTransfers = (int)($teamRow['player_transfers'] ?? 0);
        $transferManager = $staffsTable->getTransferManager($userId);
        $maxTransfer = $transferManager ? (int)($transferManager['max_transfer'] ?? 0) : null;
        $teamPlayerCount = $playersTable->find()
            ->where(['team_id' => $teamId, 'isretired' => 0])
            ->count();

        if (!$isBot && $teamPlayerCount >= 23) {
            return ['status' => 'fail', 'message' => 'you cant have more than 23 players', 'data' => null];
        }
        if (!$isBot && $maxTransfer !== null && $playerTransfers >= $maxTransfer) {
            return ['status' => 'fail', 'message' => 'buy season transfer', 'data' => null];
        }
        if (!$isBot && !$auctionsTable->isUserRegisteredInAuction($teamId, $transferId)) {
            return ['status' => 'fail', 'message' => 'not your auction', 'data' => null];
        }
        if (!$isBot && $userCoin < $nextBidCoin) {
            return [
                'status'  => 'not enough resource',
                'message' => 'not enough coin',
                'data'    => json_encode(['resource' => 'coin', 'amount' => $nextBidCoin - $userCoin]),
            ];
        }
        if (!$isBot && $userDiamond < $nextBidDiamond) {
            return [
                'status'  => 'not enough resource',
                'message' => 'not enough diamond',
                'data'    => json_encode(['resource' => 'diamond', 'amount' => $nextBidDiamond - $userDiamond]),
            ];
        }

        $teamName = (string)($userInfo['teamname'] ?? '');
        if (!$this->placeBid($transferId, $userId, $nextBidCoin, $nextBidDiamond)) {
            return ['status' => 'fail', 'message' => 'fail', 'data' => null];
        }

        $time = time();
        if ($extratime < $time + 30) {
            $transfersTable->updateAll(['extratime' => $time + 30], ['id' => $transferId]);
        }

        return [
            'status'  => 'success',
            'message' => 'Done',
            'data'    => $auctionService->transferDetail($transferId),
        ];
    }

    public function lastBid(int $transferId): ?array
    {
        return $this->find()
            ->where(['transfer_id' => $transferId])
            ->orderBy(['coin' => 'DESC'])
            ->enableHydration(false)
            ->first();
    }

    private function placeBid(int $transferId, int $userId, int $coin, int $diamond): bool
    {
        $entity = $this->newEntity([
            'transfer_id' => $transferId,
            'user_id'     => $userId,
            'coin'        => $coin,
            'diamond'     => $diamond,
            'time'        => time(),
        ]);

        return (bool)$this->save($entity);
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('transfer_id');
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('coin');
        $validator->allowEmptyString('diamond');
        $validator->allowEmptyString('time');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);
        $rules->add($rules->existsIn(['transfer_id'], 'Transfers'), [
            'errorField' => 'transfer_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }
}
