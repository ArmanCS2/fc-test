<?php
declare(strict_types=1);

$this->disableAutoLayout();
?>
<!doctype html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ProFC API</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Tahoma, Arial, sans-serif;
            background: #f6f7f9;
            color: #1f2933;
        }

        main {
            width: min(92vw, 560px);
            padding: 32px;
            text-align: center;
            background: #fff;
            border: 1px solid #e3e7ee;
            border-radius: 8px;
        }

        h1 {
            margin: 0 0 12px;
            font-size: 28px;
        }

        p {
            margin: 8px 0;
            line-height: 1.8;
            color: #52606d;
        }

        code {
            direction: ltr;
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            background: #eef2f7;
            color: #243b53;
        }
    </style>
</head>
<body>
    <main>
        <h1>به ProFC API خوش آمدید</h1>
        <p>پروژه CakePHP 5 آماده اجرا است.</p>
        <p>مسیر APIها بدون تغییر طبق Unity و Postman حفظ می‌شود.</p>
        <p><code><?= h(date('Y-m-d H:i:s')) ?></code></p>
    </main>
</body>
</html>
