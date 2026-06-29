<?php
declare(strict_types=1);

namespace App\Model\Table;

use App\Lib\Payment\PaymentService;
use Cake\Log\Log;
use Cake\ORM\Locator\LocatorAwareTrait;
use Cake\ORM\Table;

class BanksTable extends Table
{
    use LocatorAwareTrait;

    public static function defaultConnectionName(): string
    {
        return 'game';
    }

    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('banks');
        $this->belongsTo('Users', ['foreignKey' => 'user_id']);
    }

    /**
     * @return int|false Insert id on success, false on failure.
     */
    public function saveToBank(array $data)
    {
        $defaults = [
            'type'       => 0,
            'bankname'   => 'zarinpal',
            'timereg'    => time(),
            'del'        => 0,
            'tracecode'  => '',
            'accountnum' => '',
            'fishbank'   => '',
        ];
        $data = array_merge($defaults, $data);
        if (isset($data['paidtime']) && is_numeric($data['paidtime'])) {
            $data['paidtime'] = (string)$data['paidtime'];
        }

        $entity = $this->newEntity($data);
        if (!$this->save($entity)) {
            return false;
        }

        return (int)$entity->get('id');
    }

    public function completeMobilePurchase(
        int $userId,
        int $teamId,
        string $productId,
        string $storeName,
        string $purchaseToken,
        string $ip
    ): bool {
        if ($this->exists(['token' => $purchaseToken])) {
            return false;
        }

        $item = $this->fetchTable('ShopItems')->getItem($productId, $storeName);
        if (!$item) {
            return false;
        }

        $conn = $this->getConnection();
        $conn->begin();

        try {
            $bankId = $this->saveToBank([
                'user_id'       => $userId,
                'type'          => 3,
                'item_store_id' => $productId,
                'store_name'    => $storeName,
                'money'         => (int)$item['priceafterdiscount'],
                'token'         => $purchaseToken,
                'paidtime'      => (string)time(),
                'ip'            => $ip,
                'state'         => 1,
            ]);

            if ($bankId === false) {
                throw new \RuntimeException('bank save failed');
            }

            $this->Users->updateUserInfo([
                'user_id'     => $userId,
                'diamond'     => (int)$item['diamond'],
                'service'     => 'buy_diamond',
                'description' => $productId,
            ]);

            if (!empty($item['building'])) {
                foreach (explode(',', (string)$item['building']) as $buildingInfo) {
                    $parts = explode(' ', trim($buildingInfo));
                    if (count($parts) < 2) {
                        continue;
                    }
                    $this->fetchTable('UserBuildings')->buildingPromotion(
                        $userId,
                        $teamId,
                        $parts[0],
                        $parts[1]
                    );
                }
            }

            $conn->commit();

            return true;
        } catch (\Throwable $e) {
            $conn->rollback();
            Log::error('completeMobilePurchase: ' . $e->getMessage());

            return false;
        }
    }

    public function acceptPayment(
        int $userId,
        string $storeId,
        string $storeName,
        int $bankId,
        $refId,
        string $note = '',
        string $ip = ''
    ): bool {
        $bank = $this->find()
            ->where(['id' => $bankId, 'user_id' => $userId, 'state' => 0])
            ->first();

        if (!$bank) {
            return false;
        }

        $shopStoreName = PaymentService::isWebGateway($storeName) ? 'zarinpal' : $storeName;
        $item = $this->fetchTable('ShopItems')->getItem($storeId, $shopStoreName);
        if (!$item) {
            Log::error("acceptPayment: shop item not found userId=$userId storeId=$storeId");
            return false;
        }

        $userInfo = $this->Users->getUserInfo($userId);
        $teamId = (int)($userInfo['team_id'] ?? 0);
        if ($teamId <= 0) {
            Log::error("acceptPayment: team not found for userId=$userId");
            return false;
        }

        $conn = $this->getConnection();
        $conn->begin();

        try {
            $bankUpdate = [
                'state'     => 1,
                'tracecode' => (string)$refId,
                'paidtime'  => (string)time(),
            ];
            if ($ip !== '') {
                $bankUpdate['ip'] = $ip;
            }
            if (!$this->updateAll($bankUpdate, ['id' => $bankId])) {
                throw new \RuntimeException('bank update failed');
            }

            $this->Users->updateUserInfo([
                'user_id'     => $userId,
                'diamond'     => (int)$item['diamond'],
                'service'     => 'buy_diamond',
                'description' => $storeName . ' ' . $storeId . ' ' . $note,
            ]);

            if (!empty($item['building'])) {
                foreach (explode(',', (string)$item['building']) as $buildingInfo) {
                    $parts = explode(' ', trim($buildingInfo));
                    if (count($parts) < 2) {
                        continue;
                    }
                    $this->fetchTable('UserBuildings')->buildingPromotion(
                        $userId,
                        $teamId,
                        $parts[0],
                        $parts[1]
                    );
                }
            }

            $conn->commit();
            return true;
        } catch (\Throwable $e) {
            $conn->rollback();
            Log::error('acceptPayment: ' . $e->getMessage());
            return false;
        }
    }

    public function validationDefault(\Cake\Validation\Validator $validator): \Cake\Validation\Validator
    {
        $validator->allowEmptyString('user_id');
        $validator->allowEmptyString('type');
        $validator->allowEmptyString('money');
        $validator->allowEmptyString('fishbank')->maxLength('fishbank', 50);
        $validator->allowEmptyString('timereg');
        $validator->allowEmptyString('paidtime')->maxLength('paidtime', 50);
        $validator->allowEmptyString('bankname')->maxLength('bankname', 50);
        $validator->allowEmptyString('tracecode')->maxLength('tracecode', 50);
        $validator->allowEmptyString('accountnum')->maxLength('accountnum', 50);
        $validator->allowEmptyString('item_store_id')->maxLength('item_store_id', 30);
        $validator->allowEmptyString('store_name')->maxLength('store_name', 30);
        $validator->allowEmptyString('token')->maxLength('token', 70);
        $validator->allowEmptyString('del');
        $validator->allowEmptyString('ip')->maxLength('ip', 20);
        $validator->allowEmptyString('state');

        return $validator;
    }
    public function buildRules(\Cake\ORM\RulesChecker $rules): \Cake\ORM\RulesChecker
    {
        $rules->add($rules->existsIn(['user_id'], 'Users'), [
            'errorField' => 'user_id',
            'allowNullableNulls' => true,
        ]);

        return $rules;
    }

    /**
     * Admin payment list (Cake2 Bank::getPaymentList parity).
     *
     * @param array<string, mixed> $data
     * @return list<array<string, mixed>>
     */
    public function getPaymentList(array $data = []): array
    {
        $defaults = [
            'state'     => 0,
            'starttime' => 0,
            'endtime'   => 0,
            'del'       => 0,
        ];
        $data = array_merge($defaults, $data);

        $query = $this->find()
            ->select([
                'id', 'user_id', 'type', 'money', 'fishbank', 'timereg',
                'paidtime', 'bankname', 'tracecode', 'accountnum', 'state',
            ])
            ->contain(['Users' => function ($q) {
                return $q->select(['teamname']);
            }])
            ->orderBy(['Banks.id' => 'DESC']);

        $state = $data['state'];
        if (is_array($state)) {
            $states = array_values(array_filter(array_map('strval', $state), static fn($v) => $v !== ''));
            if ($states !== [] && !in_array('all', $states, true)) {
                $query->where(['Banks.state IN' => array_map('intval', $states)]);
            }
        } elseif ((string)$state !== '' && (string)$state !== 'all') {
            $query->where(['Banks.state' => (int)$state]);
        }

        $del = $data['del'];
        if (is_array($del)) {
            $query->where(['Banks.del IN' => array_map('intval', $del)]);
        } else {
            $query->where(['Banks.del' => (int)$del]);
        }

        if ((int)$data['starttime'] > 0) {
            $query->where([
                'Banks.timereg >=' => (int)$data['starttime'],
                'Banks.timereg <=' => (int)$data['endtime'],
            ]);
        }

        if (!empty($data['user_id'])) {
            $query->where(['Banks.user_id' => (int)$data['user_id']]);
        }

        $rows = [];
        foreach ($query->enableHydration(false)->all() as $row) {
            $user = $row['user'] ?? [];
            unset($row['user']);
            $rows[] = [
                'Bank' => $row,
                'User' => ['teamname' => $user['teamname'] ?? ''],
            ];
        }

        return $rows;
    }
}
