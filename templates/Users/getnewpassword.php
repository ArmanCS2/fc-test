<?php
/**
 * @var \App\View\AppView $this
 * @var array $newPass
 */
$status = $newPass['status'] ?? 'fail';
$code = $newPass['data'] ?? '';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>رمز جدید</title>
</head>
<body>
<?php if ($status === 'success'): ?>
    <div id="reset-form" data-code="<?= h($code) ?>">
        <h1>رمز جدید</h1>
        <p>لینک فعال است. رمز جدید را وارد کنید.</p>
        <form id="forgotPass" method="post" action="/users/setnewpassword">
            <input type="hidden" name="link" value="<?= h($code) ?>">
            <label>رمز عبور: <input type="password" name="newPassword" minlength="4" required></label><br>
            <label>تکرار رمز: <input type="password" name="repeatNewPass" minlength="4" required></label><br>
            <button type="submit">ثبت</button>
        </form>
    </div>
<?php else: ?>
    <p>لینک بازیابی رمز نامعتبر یا منقضی شده است.</p>
<?php endif; ?>
</body>
</html>
