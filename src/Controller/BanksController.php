<?php
declare(strict_types=1);

namespace App\Controller;

use App\Lib\FormUrlencodedParser;
use App\Lib\Payment\PaymentService;
use App\Lib\ProcessLocker;
use App\Service\MobileIapService;
use Cake\Event\EventInterface;
use Cake\Log\Log;

class BanksController extends AppController
{
    use AdminWebTrait;
    use GameWebTrait;

    public function beforeFilter(EventInterface $event): void
    {
        parent::beforeFilter($event);
        $this->Authentication->allowUnauthenticated([
            'index',
            'zarinpalPayment',
            'sepVerify',
            'zibalVerify',
            'gateway',
        ]);
    }

    private function requireAuth(): ?array
    {
        $identity = $this->Authentication->getIdentity();
        if (!$identity) {
            $this->jsonFail('please login');
            return null;
        }
        $userId = (int)$identity->get('id');
        $userInfo = $this->fetchTable('Users')->getUserInfo($userId);
        return ['userId' => $userId, 'teamId' => (int)($userInfo['team_id'] ?? 0)];
    }

    public function index()
    {
        $banksTable = $this->fetchTable('Banks');
        $message = '';

        if (!empty($_POST['ResNum']) && !empty($_POST['RefNum'])) {
            $authority = $_POST['RefNum'];
            $orderid   = (int)$_POST['ResNum'];
            $bankStatus = $_POST['State'] ?? '';
            $identity  = $this->Authentication->getIdentity();
            $userId    = $identity ? (int)$identity->get('id') : 0;

            if ($bankStatus === 'OK') {
                $banksTable->updateAll(
                    ['state' => 2, 'tracecode' => $authority],
                    ['id' => $orderid, 'user_id' => $userId]
                );
                $message = 'Done';
            } else {
                $banksTable->updateAll(['state' => 3], ['id' => $orderid]);
                $message = 'Unsuccessful payment';
            }
        } elseif ($this->gameAuth() === false) {
            return $this->isLegacyApiRequest() ? null : $this->redirect('/');
        }

        $this->deliverGamePage(null, $message);
    }

    public function goToBank()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $money = (int)$this->request->getData('money');
        if ($money <= 0) {
            $this->jsonFail('invalid amount');
            return;
        }

        $orderId = $this->fetchTable('Banks')->saveToBank([
            'user_id'  => $auth['userId'],
            'type'     => 0,
            'money'    => $money,
            'paidtime' => (string)time(),
            'bankname' => 'سامان',
            'ip'       => $this->request->clientIp(),
            'state'    => 0,
        ]);

        if ($orderId === false) {
            $this->jsonFail('Could not save payment record');
            return;
        }

        $this->jsonSuccess($orderId);
    }

    public function submitPayment()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $type = (int)$this->request->getData('type');
        $money = (int)$this->request->getData('money');
        $fishbank = substr((string)$this->request->getData('fishbank'), 0, 50);
        $paidtime = (string)$this->request->getData('paidtime');
        $bankname = substr((string)$this->request->getData('bankname'), 0, 50);
        $tracecode = (string)$this->request->getData('tracecode');
        $accountnum = substr((string)$this->request->getData('accountnum'), 0, 50);

        $orderId = $this->fetchTable('Banks')->saveToBank([
            'user_id'    => $auth['userId'],
            'type'       => $type,
            'money'      => $money,
            'fishbank'   => $fishbank,
            'accountnum' => $accountnum,
            'timereg'    => time(),
            'paidtime'   => $paidtime,
            'bankname'   => $bankname,
            'tracecode'  => $tracecode,
            'ip'         => $this->request->clientIp(),
            'state'      => 0,
        ]);

        if ($orderId === false) {
            $this->jsonFail('Could not save payment record');
            return;
        }

        $this->jsonSuccess(null);
    }

    public function deletePayment()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $idsRaw = (string)$this->request->getData('ids');
        $ids = array_values(array_filter(array_map('intval', explode(',', $idsRaw))));
        if ($ids === []) {
            $this->jsonSuccess(null);
            return;
        }

        $this->fetchTable('Banks')->updateAll(
            ['del' => 1],
            ['id IN' => $ids, 'user_id' => $auth['userId']]
        );

        $this->jsonSuccess(null);
    }

    public function submitMobilePayment()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userId        = $auth['userId'];
        $teamId        = $auth['teamId'];
        $productId     = (string)$this->paymentFormField('productId');
        $purchaseToken = (string)$this->paymentFormField('purchaseToken');
        $storeName     = (string)$this->paymentFormField('storeName');

        $valid = (new MobileIapService())->validate($storeName, $productId, $purchaseToken, $userId);
        if (!$valid) {
            Log::debug("submitMobilePayment invalid userId=$userId productId=$productId storeName=$storeName");
            $this->jsonFail('this purchase is not valid');
            return;
        }

        $banksTable = $this->fetchTable('Banks');
        if ($banksTable->exists(['token' => $purchaseToken])) {
            Log::debug("submitMobilePayment duplicate token userId=$userId productId=$productId");
            $this->jsonFail('This token is used before');
            return;
        }

        if ($banksTable->completeMobilePurchase(
            $userId,
            $teamId,
            $productId,
            $storeName,
            $purchaseToken,
            $this->request->clientIp()
        )) {
            $this->jsonSuccess(null);
            return;
        }

        $this->jsonFail('rollback');
    }

    public function gatewayToken()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $storeId = (string)$this->paymentFormField('storeId');
        $gateway = PaymentService::pick($this->paymentFormField('desiredGateway'));

        $response = $this->startGatewayCheckout($auth['userId'], $storeId, $gateway);
        $this->set('response', [
            'status'  => $response['status'],
            'message' => $response['message'] ?? '',
            'data'    => $response['data'] ?? null,
        ]);
    }

    public function checkGetwayTransaction()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $userId = $auth['userId'];
        $token  = (string)$this->paymentFormField('token');
        $transaction = null;

        $bank = $this->fetchTable('Banks')->find()
            ->where([
                'user_id' => $userId,
                'token' => $token,
                'store_name IN' => PaymentService::gateways(),
            ])
            ->enableHydration(false)
            ->first();

        if ($bank) {
            $authority = (string)$bank['token'];
            $state = (int)$bank['state'];

            if ($state === 0) {
                $gateway = PaymentService::pick((string)$bank['store_name']);
                $verifyFields = ['amount' => (int)$bank['money'] * 10];
                if ($gateway === 'zarinpal') {
                    $verifyFields['authority'] = $authority;
                } elseif ($gateway === 'zibal') {
                    $verifyFields['trackId'] = $authority;
                } else {
                    $transaction = ['token' => $authority, 'status' => 'inProgress'];
                    $this->jsonSuccess($transaction);
                    return;
                }

                $verify = PaymentService::verify($verifyFields, $gateway);

                if ($verify && $verify != -1) {
                    $ok = $this->fetchTable('Banks')->acceptPayment(
                        (int)$bank['user_id'],
                        (string)$bank['item_store_id'],
                        (string)$bank['store_name'],
                        (int)$bank['id'],
                        $verify,
                        'checkGetwayTransaction',
                        $this->request->clientIp()
                    );
                    $transaction = ['token' => $authority, 'status' => $ok ? 'verified' : 'inProgress'];
                } elseif ($verify === false) {
                    $this->fetchTable('Banks')->updateAll(['state' => 2], ['id' => (int)$bank['id']]);
                    $transaction = ['token' => $authority, 'status' => 'canceled'];
                } else {
                    $transaction = ['token' => $authority, 'status' => 'inProgress'];
                }
            } elseif ($state === 1) {
                $transaction = ['token' => $authority, 'status' => 'done'];
            } else {
                $transaction = ['token' => $authority, 'status' => 'canceled'];
            }
        }

        $this->jsonSuccess($transaction);
    }

    public function showUserPaymentList()
    {
        $auth = $this->requireAuth();
        if (!$auth) {
            return;
        }

        $starttime = (int)$this->request->getData('starttime');
        $endtime   = (int)$this->request->getData('endtime');

        $result = $this->fetchTable('Banks')->getPaymentList([
            'user_id'   => $auth['userId'],
            'state'     => [0, 1],
            'starttime' => $starttime,
            'endtime'   => $endtime,
            'del'       => 0,
        ]);

        if ($result !== []) {
            $this->jsonSuccess($result);
            return;
        }

        $this->jsonFail('no payment with this condition');
    }

    public function showPaymentList()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $starttime = (int)$this->request->getData('starttime');
        $endtime   = (int)$this->request->getData('endtime');
        $stateRaw  = (string)$this->request->getData('state');
        $state     = $stateRaw === 'all' ? ['all'] : explode(',', $stateRaw);

        $result = $this->fetchTable('Banks')->getPaymentList([
            'state'     => $state,
            'starttime' => $starttime,
            'endtime'   => $endtime,
            'del'       => [0, 1],
        ]);

        if ($result !== []) {
            $this->jsonSuccess($result);
            return;
        }

        $this->jsonFail('no payment with this condition');
    }

    public function changeState()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        $id    = (int)$this->request->getData('id');
        $state = (int)$this->request->getData('state');
        $this->fetchTable('Banks')->updateAll(['state' => $state], ['id' => $id]);
        $this->jsonSuccess(null, 'payment accepted');
    }

    public function buyReport()
    {
        if (!$this->requireAdminStaff()) {
            return;
        }

        ini_set('memory_limit', '8048M');
        set_time_limit(600);

        $banksTable = $this->fetchTable('Banks');
        $bankInfo = $banksTable->find()
            ->select(['user_id', 'money'])
            ->where(['money >' => 0, 'state' => 1])
            ->enableHydration(false)
            ->all()
            ->toList();

        $userIds = array_column($bankInfo, 'user_id');
        $moneys  = array_column($bankInfo, 'money');
        $totalMoneyPaid = array_sum($moneys);
        $avgMoneyPaid = $moneys !== [] ? $totalMoneyPaid / count($moneys) : 0;
        $uniqueUserIds = array_values(array_unique($userIds));
        $counts = array_count_values($userIds);
        $buyBuckets = array_count_values(array_values($counts));

        $paymentStat = [
            'totalCountBuy'  => count($userIds),
            'totalMoneyPaid' => $totalMoneyPaid,
            'avgMoneyPaid'   => $avgMoneyPaid,
            'uniqueUserBuy'  => count($uniqueUserIds),
            'avgCountBuy'    => count($uniqueUserIds) > 0 ? round(count($userIds) / count($uniqueUserIds), 2) : 0,
            'oneBuy'         => (int)($buyBuckets[1] ?? 0),
            'twoBuy'         => (int)($buyBuckets[2] ?? 0),
            'threeBuy'       => (int)($buyBuckets[3] ?? 0),
            'fourBuy'        => (int)($buyBuckets[4] ?? 0),
            'fiveBuy'        => (int)($buyBuckets[5] ?? 0),
            'sixBuy'         => (int)($buyBuckets[6] ?? 0),
            'sevenBuy'       => (int)($buyBuckets[7] ?? 0),
            'eightBuy'       => (int)($buyBuckets[8] ?? 0),
            'nineBuy'        => (int)($buyBuckets[9] ?? 0),
            'tenBuy'         => (int)($buyBuckets[10] ?? 0),
        ];

        $matchesTable = $this->fetchTable('Matches');
        $teamsTable   = $this->fetchTable('Teams');
        $usersTable   = $this->fetchTable('Users');
        $matchStatistics = [];

        foreach ($uniqueUserIds as $uniqueUserId) {
            $cacheKey = "pay_info_stat_{$uniqueUserId}";
            $result = false;
            try {
                $result = \Cake\Cache\Cache::read($cacheKey, 'short');
            } catch (\Throwable $e) {
                $result = false;
            }

            if ($result === null) {
                $userInfo = $usersTable->getUserInfo((int)$uniqueUserId);
                $firstBuy = $banksTable->find()
                    ->select(['paidtime'])
                    ->where([
                        'user_id' => (int)$uniqueUserId,
                        'money >' => 0,
                        'state'   => 1,
                    ])
                    ->orderBy(['id' => 'ASC'])
                    ->enableHydration(false)
                    ->first();

                $firstBuyPaidTime = (int)($firstBuy['paidtime'] ?? 0);
                $registerTime = (int)($userInfo['registerdate'] ?? 0);
                $team = $teamsTable->find()
                    ->select(['id'])
                    ->where(['user_id' => (int)$uniqueUserId])
                    ->enableHydration(false)
                    ->first();
                $teamId = (int)($team['id'] ?? 0);
                $matchCount = 0;
                if ($teamId > 0 && $firstBuyPaidTime > 0) {
                    $matchCount = $matchesTable->find()
                        ->where([
                            'OR' => [
                                ['home_team_id' => $teamId],
                                ['away_team_id' => $teamId],
                            ],
                            'starttime <' => $firstBuyPaidTime,
                        ])
                        ->count();
                }

                $result = [
                    'userId'                       => (int)$uniqueUserId,
                    'matchPlayed'                  => $matchCount,
                    'diffRegisterTimeFirstBuyTime' => $firstBuyPaidTime - $registerTime,
                ];
                try {
                    \Cake\Cache\Cache::write($cacheKey, $result, 'short');
                } catch (\Throwable $e) {
                }
            }

            $matchStatistics[] = $result;
        }

        $this->jsonSuccess([
            'paymentStatistics' => $paymentStat,
            'matchStatistics'   => $matchStatistics,
        ]);
    }

    public function gateway()
    {
        $productId = $_GET['productId'] ?? null;
        $userId    = $_GET['userId'] ?? null;

        if ($productId && $userId) {
            $checkout = $this->startGatewayCheckout((int)$userId, (string)$productId, PaymentService::defaultGateway());
            if (($checkout['status'] ?? '') === 'success' && !empty($checkout['data']['redirect'])) {
                return $this->redirect($checkout['data']['redirect']);
            }
        }

        $this->jsonFail('Use the mobile payment endpoint');
    }

    public function zarinpalPayment()
    {
        $this->viewBuilder()->disableAutoLayout();

        $authority = $_GET['Authority'] ?? '';
        $status = $_GET['Status'] ?? '';

        if ($authority === '' || $status === '') {
            $paymentResponse = $this->payFail(__('This purchase is not valid'));
        } elseif ($status === 'NOK') {
            $paymentResponse = [
                'result'  => 'cancel',
                'status'  => __('Payment cancelled'),
                'data'    => null,
                'message' => __('You cancelled the payment. No charge was made.'),
            ];
        } elseif ($status === 'OK') {
            $paymentResponse = $this->finishPayment($authority, ['authority' => $authority]);
        } else {
            $paymentResponse = $this->payFail(__('This purchase is not valid'));
        }

        $this->set(compact('paymentResponse'));
        $this->render('zarinpal_payment');
    }

    public function sepVerify()
    {
        $this->viewBuilder()->disableAutoLayout();
        $data = $this->request->getData();

        if (
            empty($data['State']) || $data['State'] !== 'OK'
            || empty($data['Token']) || empty($data['RefNum'])
        ) {
            $paymentResponse = $this->payFail(__('This purchase is not valid'));
        } else {
            $paymentResponse = $this->finishPayment((string)$data['Token'], ['refNum' => (string)$data['RefNum']]);
        }

        $this->set(compact('paymentResponse'));
        $this->render('zarinpal_payment');
    }

    public function zibalVerify()
    {
        $this->viewBuilder()->disableAutoLayout();
        $query = $this->request->getQueryParams();

        if (
            empty($query['trackId'])
            || empty($query['success']) || (int)$query['success'] !== 1
            || empty($query['status']) || (int)$query['status'] !== 2
        ) {
            $paymentResponse = $this->payFail(__('This purchase is not valid'));
        } else {
            $trackId = (string)$query['trackId'];
            $paymentResponse = $this->finishPayment($trackId, ['trackId' => $trackId]);
        }

        $this->set(compact('paymentResponse'));
        $this->render('zarinpal_payment');
    }

    private function startGatewayCheckout(int $userId, string $storeId, ?string $gateway = null): array
    {
        $gateway = PaymentService::pick($gateway);
        $item = $this->fetchTable('ShopItems')->getItem($storeId, 'zarinpal');

        if (!$item || !empty($item['hide'])) {
            return ['status' => 'fail', 'data' => null, 'message' => 'Shop item not found'];
        }

        $price = (int)$item['priceafterdiscount'];
        $token = PaymentService::getToken([
            'amount' => $price * 10,
            'desc'   => (string)($item['itemname'] ?? $storeId),
            'resNum' => $userId . '_' . ($item['id'] ?? $storeId) . '_' . date('YmdHis'),
        ], $gateway);

        if ($token === false) {
            return ['status' => 'fail', 'data' => null, 'message' => 'Unable to connect to payment gateway'];
        }

        $bankId = $this->fetchTable('Banks')->saveToBank([
            'user_id'       => $userId,
            'item_store_id' => $storeId,
            'store_name'    => $gateway,
            'bankname'      => $gateway,
            'money'         => $price,
            'token'         => $token,
            'paidtime'      => (string)time(),
            'ip'            => $this->request->clientIp(),
            'state'         => 0,
        ]);

        if ($bankId === false) {
            return ['status' => 'fail', 'data' => null, 'message' => 'Could not save payment record'];
        }

        $data = [
            'token'    => $token,
            'bankId'   => $bankId,
            'redirect' => PaymentService::redirectUrl($token, $gateway),
            'gateway'  => $gateway,
        ];
        if ($gateway === 'zarinpal') {
            $data['sandbox'] = PaymentService::create('zarinpal')->isSandbox();
        }

        return ['status' => 'success', 'data' => $data, 'message' => 'Done'];
    }

    private function finishPayment(string $token, array $verifyFields): array
    {
        $bank = $this->fetchTable('Banks')->find()
            ->where(['token' => $token])
            ->enableHydration(false)
            ->first();

        if (!$bank) {
            return $this->payFail(__('This purchase is not valid'));
        }

        if ((int)$bank['state'] !== 0) {
            $ok = (int)$bank['state'] === 1;
            return [
                'result'  => $ok ? 'success' : 'fail',
                'status'  => $ok ? __('Success payment') : __('Fail'),
                'data'    => null,
                'message' => __('This purchase is already verified.'),
            ];
        }

        $gateway = PaymentService::pick((string)$bank['store_name']);
        $verifyFields['amount'] = (int)$bank['money'] * 10;
        $bankId = (int)$bank['id'];
        $userId = (int)$bank['user_id'];
        $storeId = (string)$bank['item_store_id'];
        $money = (int)$bank['money'];

        $result = ProcessLocker::lock("Lock_Payment_{$userId}_{$token}", function () use ($bankId, $userId, $storeId, $money, $gateway, $verifyFields, $token) {
            $refId = PaymentService::verify($verifyFields, $gateway);

            if ($refId && $refId != -1) {
                $ok = $this->fetchTable('Banks')->acceptPayment($userId, $storeId, $gateway, $bankId, $refId, '', $this->request->clientIp());
                if (!$ok) {
                    $paid = $this->fetchTable('Banks')->exists(['id' => $bankId, 'state' => 1]);
                    if (!$paid) {
                        return [
                            'result'  => 'fail',
                            'status'  => __('Fail'),
                            'data'    => ['refId' => $refId],
                            'message' => __('Payment verified but reward was not granted. Contact support with ref: {0}', $refId),
                        ];
                    }
                }
                return [
                    'result'  => 'success',
                    'status'  => __('Success payment'),
                    'data'    => ['refId' => $refId, 'money' => $money, 'storeId' => $storeId],
                    'message' => __('Your payment was successful. Please return to the game to receive your purchase.'),
                ];
            }

            if ($refId === false) {
                $this->fetchTable('Banks')->updateAll(['state' => 2], ['id' => $bankId]);
                return $this->payFail(__('This purchase is not verified'));
            }

            return $this->payFail(__('rollback'));
        });

        return is_array($result) ? $result : $this->payFail(__('rollback'));
    }

    private function payFail(string $message): array
    {
        return [
            'result'  => 'fail',
            'status'  => __('Fail'),
            'data'    => null,
            'message' => $message,
        ];
    }

    private function paymentFormField(string $name): mixed
    {
        $parsed = $this->request->getData($name);

        return FormUrlencodedParser::field(
            (string)$this->request->getBody(),
            $name,
            $parsed
        );
    }
}
