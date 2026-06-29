<?php
/**
 * @var \App\View\AppView $this
 * @var array $paymentResponse
 */
use Cake\Core\Configure;
use Cake\Routing\Router;

$response = $paymentResponse ?? [];
$result = $response['result'] ?? 'fail';
$status = $response['status'] ?? __('Fail');
$message = $response['message'] ?? '';
$data = is_array($response['data'] ?? null) ? $response['data'] : [];

$refId = (string)($data['refId'] ?? '');
$money = (int)($data['money'] ?? 0);
$storeId = (string)($data['storeId'] ?? '');

$isSuccess = ($result === 'success');
$isCancel = ($result === 'cancel');

$homeUrl = (string)Configure::read('App.fullBaseUrl');
if ($homeUrl === '' || $homeUrl === '0' || $homeUrl === 'false') {
    $homeUrl = rtrim(Router::fullBaseUrl(), '/');
}
if ($homeUrl === '') {
    $homeUrl = 'https://www.profc.ir';
}

$themes = [
    'success' => ['accent' => '#29a046', 'accentDark' => '#1f7a34', 'icon' => '✓'],
    'cancel'  => ['accent' => '#e67e22', 'accentDark' => '#c06512', 'icon' => '!'],
    'fail'    => ['accent' => '#d64545', 'accentDark' => '#b33636', 'icon' => '×'],
];
$theme = $isSuccess ? $themes['success'] : ($isCancel ? $themes['cancel'] : $themes['fail']);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h(__('Payment result')) ?> — Pro FC</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: Tahoma, "Segoe UI", sans-serif;
            background: linear-gradient(160deg, #0f3d1c 0%, #1a5c2e 45%, #0d2818 100%);
            color: #1f2933;
            padding: 24px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 18px 48px rgba(0, 0, 0, 0.28);
        }
        .card-head {
            background: <?= h($theme['accent']) ?>;
            color: #fff;
            text-align: center;
            padding: 28px 20px 24px;
        }
        .icon-ring {
            width: 72px;
            height: 72px;
            margin: 0 auto 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 3px solid rgba(255, 255, 255, 0.55);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            line-height: 1;
        }
        .card-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: bold;
        }
        .card-head .brand {
            margin-top: 6px;
            font-size: 13px;
            opacity: 0.9;
        }
        .card-body {
            padding: 24px 22px 26px;
        }
        .message {
            margin: 0 0 18px;
            line-height: 1.9;
            font-size: 15px;
            color: #374151;
            text-align: center;
        }
        .details {
            background: #f3f7f4;
            border: 1px solid #dce8df;
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 22px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 7px 0;
            font-size: 14px;
            border-bottom: 1px dashed #d5e3d9;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-row span:first-child { color: #6b7280; }
        .detail-row strong { color: #111827; font-weight: bold; }
        .btn {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: <?= h($theme['accent']) ?>;
            color: #fff !important;
            border: none;
            border-radius: 10px;
            padding: 14px 16px;
            font-size: 16px;
            font-family: inherit;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn:hover { background: <?= h($theme['accentDark']) ?>; }
        .hint {
            margin: 14px 0 0;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
            line-height: 1.7;
        }
    </style>
</head>
<body>
<div class="card">
    <div class="card-head">
        <div class="icon-ring"><?= h($theme['icon']) ?></div>
        <h1><?= h($status) ?></h1>
        <div class="brand">Pro FC</div>
    </div>
    <div class="card-body">
        <p class="message"><?= h($message) ?></p>

        <?php if ($isSuccess && ($refId !== '' || $money > 0 || $storeId !== '')): ?>
        <div class="details">
            <?php if ($refId !== ''): ?>
            <div class="detail-row">
                <span><?= h(__('Reference number')) ?></span>
                <strong><?= h($refId) ?></strong>
            </div>
            <?php endif; ?>
            <?php if ($money > 0): ?>
            <div class="detail-row">
                <span><?= h(__('Amount')) ?></span>
                <strong><?= h(number_format($money)) ?> <?= h(__('Toman')) ?></strong>
            </div>
            <?php endif; ?>
            <?php if ($storeId !== ''): ?>
            <div class="detail-row">
                <span><?= h(__('Product')) ?></span>
                <strong><?= h($storeId) ?></strong>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <a class="btn" href="<?= h($homeUrl) ?>"><?= h(__('Return to game')) ?></a>

        <?php if ($isSuccess): ?>
        <p class="hint"><?= h(__('If diamonds do not appear immediately, reopen the game or wait a few seconds.')) ?></p>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
