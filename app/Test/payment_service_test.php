<?php
/**
 * PaymentService unit smoke (fc5).
 * Usage: C:\xampp2\php\php.exe fc5\app\Test\payment_service_test.php
 */
declare(strict_types=1);

require dirname(__DIR__, 2) . '/vendor/autoload.php';

use App\Application;
use App\Lib\Payment\PaymentService;
use App\Lib\Payment\Sep;
use App\Lib\Payment\Zarinpal;
use App\Lib\Payment\Zibal;
use Cake\Core\Configure;

(new Application(dirname(__DIR__, 2) . '/config'))->bootstrap();
Configure::write('Payment.defaultGateway', 'zarinpal');

$failures = 0;

function ok(bool $condition, string $message): void
{
    global $failures;
    if ($condition) {
        echo "[OK] {$message}\n";
        return;
    }
    $failures++;
    echo "[FAIL] {$message}\n";
}

ok(PaymentService::defaultGateway() === 'zarinpal', 'default is zarinpal');
ok(PaymentService::pick('sep') === 'sep', 'pick sep');
ok(PaymentService::pick('zibal') === 'zibal', 'pick zibal');
ok(PaymentService::pick('x') === 'zarinpal', 'bad name -> default');
ok(in_array('zibal', PaymentService::gateways(), true), 'gateways list');
ok(PaymentService::create('zarinpal') instanceof Zarinpal, 'create zarinpal');
ok(PaymentService::create('sep') instanceof Sep, 'create sep');
ok(PaymentService::create('zibal') instanceof Zibal, 'create zibal');

echo $failures ? "\n{$failures} failed.\n" : "\nAll tests passed.\n";
exit($failures ? 1 : 0);
