<?php
/**
 * Localization parity (fc5) — port of finance_language_test.php core checks.
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\localization_parity_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Service\LocaleService;
use Cake\Core\Configure;

$app = new Application(dirname(__DIR__, 2) . '/config');
$app->bootstrap();

$failures = 0;

function assertTrue(bool $condition, string $message): void
{
    global $failures;
    if ($condition) {
        echo "[OK] {$message}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$message}\n";
}

function assertContains(string $needle, string $haystack, string $message): void
{
    assertTrue(mb_strpos($haystack, $needle, 0, 'UTF-8') !== false, $message . ' (got: ' . $haystack . ')');
}

function assertNotContains(string $needle, string $haystack, string $message): void
{
    assertTrue(mb_strpos($haystack, $needle, 0, 'UTF-8') === false, $message . ' (got: ' . $haystack . ')');
}

$localeFiles = [
    'fa' => dirname(__DIR__, 2) . '/resources/locales/fa/default.po',
    'en' => dirname(__DIR__, 2) . '/resources/locales/en/default.po',
    'ar' => dirname(__DIR__, 2) . '/resources/locales/ar/default.po',
];
foreach ($localeFiles as $code => $path) {
    assertTrue(is_file($path) && filesize($path) > 1000, "locale file {$code}/default.po exists");
}

$expected = [
    'en' => [
        'staff'      => ['employed', 'استخدام'],
        'sponsor'    => ['Sponsor', 'پاداش روزانه'],
        'management' => ['management building', 'درآمد بدست'],
        'weekly'     => ['weekly top ranking', 'هفتگی'],
    ],
    'fa' => [
        'staff'      => ['استخدام', 'employed'],
        'sponsor'    => ['پاداش روزانه', 'Sponsor'],
        'management' => ['درآمد بدست', 'management building'],
        'weekly'     => ['هفتگی', 'weekly top ranking'],
    ],
    'ara' => [
        'staff'      => ['employed', 'استخدام'],
        'sponsor'    => ['جائزة', 'پاداش روزانه'],
        'management' => ['المردود', 'درآمد بدست'],
        'weekly'     => ['الأسبوعية', 'هفتگی'],
    ],
];

foreach (['en', 'fa', 'ara'] as $lang) {
    LocaleService::apply('fa');

    $langDuringCallback = null;
    $staffDesc = LocaleService::withLocale($lang, function () use (&$langDuringCallback) {
        $langDuringCallback = Configure::read('Config.language');
        return __('staff %s level %s employed', 'Ali', 'B');
    });
    assertTrue($langDuringCallback === $lang, "{$lang}: Configure inside callback uses locale");
    assertContains($expected[$lang]['staff'][0], $staffDesc, "{$lang}: staff salary description");
    assertNotContains($expected[$lang]['staff'][1], $staffDesc, "{$lang}: staff not wrong locale");

    $sponsorDesc = LocaleService::withLocale($lang, function () {
        return __('daily sponsor reward');
    });
    assertContains($expected[$lang]['sponsor'][0], $sponsorDesc, "{$lang}: daily sponsor reward");

    $mgmtDesc = LocaleService::withLocale($lang, function () {
        return __('you get this income by managment building level %s', '3');
    });
    assertContains($expected[$lang]['management'][0], $mgmtDesc, "{$lang}: management income");

    $weeklyDesc = LocaleService::withLocale($lang, function () {
        return __('you get %dth place in weekly scoreboard', 1);
    });
    assertContains($expected[$lang]['weekly'][0], $weeklyDesc, "{$lang}: weekly winner");

    assertTrue(Configure::read('Config.language') === 'fa', "{$lang}: Config.language restored to cron fa");
}

LocaleService::apply('fa');
$helpTitle = __('start-title');
assertContains('شروع', $helpTitle, 'fa help start-title translated');

LocaleService::apply('en');
$helpTitleEn = __('start-title');
assertContains('Where do I start', $helpTitleEn, 'en help start-title translated');

echo $failures === 0
    ? "\nAll localization parity tests passed.\n"
    : "\n{$failures} test(s) failed.\n";
exit($failures === 0 ? 0 : 1);
