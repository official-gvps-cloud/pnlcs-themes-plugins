<?php

use App\Events\InvoicePaid;
use App\Listeners\AutoAcceptOrderListener;
use App\Listeners\RenewOnPaymentListener;
use App\Models\Client;
use App\Models\Order;
use App\Models\Service;
use App\Services\{FraudDetectionService,InvoiceService,NotificationService,OrderService,ProvisioningService};
use Illuminate\Support\Facades\{Artisan,DB,Event,Http,Mail};
use Modules\Addons\CheckoutCredit\CheckoutOrders;

if (PHP_SAPI !== 'cli') {
    exit;
}

$database = $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE');
if (!preg_match('/^checkout_[a-f0-9]{10}$/D', (string) $database) || is_file('bootstrap/cache/config.php')) {
    throw new RuntimeException('Use a disposable checkout database and uncached configuration.');
}
foreach (['QUEUE_CONNECTION'=>'database','CACHE_STORE'=>'array','MAIL_MAILER'=>'array',
    'SESSION_DRIVER'=>'array','LOG_CHANNEL'=>'stderr'] as $key=>$value) {
    $_SERVER[$key] = $_ENV[$key] = $value;
}
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

function checkCheckout(bool $ok, string $message): void
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$connection = DB::selectOne('select database() as db, substring_index(current_user(), "@", 1) as account');
checkCheckout($connection->db === $database && $connection->account === $database, 'Unsafe database');
foreach (['orders','jobs','servers','failed_jobs'] as $table) {
    checkCheckout(!DB::table($table)->exists(), "Expected empty $table");
}
checkCheckout(get_class(app(InvoiceService::class)) === InvoiceService::class, 'Global invoices changed');
checkCheckout((app(OrderService::class) instanceof CheckoutOrders) === !in_array('--stock',$argv,true), 'Unexpected binding');
config(['logging.default'=>'null']);
Http::preventStrayRequests();
Mail::fake();
$app->instance(NotificationService::class, new class extends NotificationService {
    public function dispatch(string $eventType, array $data = []): void {}
});
$screen = new class extends FraudDetectionService {
    public bool $done = false;
    public bool $hold = false;
    public function evaluate(Order $order): array
    {
        $this->done = true;
        return ['score'=>$this->hold ? 90 : 0];
    }
};
$app->instance(FraudDetectionService::class, $screen);
$module = new class extends ProvisioningService {
    public int $calls = 0;
    public bool $fail = false;
    public function __construct() {}
    public function createAccount(Service $service, bool $queueOnFail = true): array
    {
        ++$this->calls;
        if ($this->fail) {
            return ['success'=>false,'message'=>'Simulated failure'];
        }
        $service->update(['status'=>'active']);
        return ['success'=>true];
    }
    public function renewAccount(Service $service, bool $queueOnFail = true): ?array
    {
        throw new LogicException('Unexpected renewal');
    }
};
$app->instance(ProvisioningService::class, $module);
Event::forget(InvoicePaid::class);
$payments = 0;
Event::listen(InvoicePaid::class, function ($event) use ($screen, &$payments) {
    ++$payments;
    checkCheckout($screen->done && Order::where('invoice_id',$event->invoice->id)->exists(), 'Paid too early');
});
Event::listen(InvoicePaid::class, [AutoAcceptOrderListener::class,'handleInvoicePaid']);
Event::listen(InvoicePaid::class, [RenewOnPaymentListener::class,'handleInvoicePaid']);
Illuminate\Support\Carbon::setTestNow('2026-12-18 10:00:00');
$orders = app(OrderService::class);
foreach (['full'=>100,'partial'=>1,'ordinary'=>0,'manual'=>100,'failure'=>100,'fraud'=>100] as $case=>$credit) {
    $module->calls = $payments = 0;
    $screen->done = false;
    $screen->hold = $case === 'fraud';
    $module->fail = $case === 'failure';
    DB::table('products')->where('id',1)->update(['auto_setup'=>$case === 'manual'?'manual':'payment']);
    DB::table('clients')->where('id',1)->update(['credit'=>$credit]);
    $order = $orders->processOrder(Client::findOrFail(1), [[
        'product_id'=>1,'type'=>'service','domain'=>"$case.example",'billing_cycle'=>'monthly','amount'=>3.99
    ]], $credit >= 3.99 ? 'credit' : 'manual');
    $invoice = $order->invoice;
    if ($screen->hold) {
        checkCheckout($order->status==='fraud' && !$payments && !$module->calls, 'Fraud hold');
        checkCheckout((float)Client::find(1)->credit===100.0 && !DB::table('jobs')->exists(), 'Fraud side effects');
        echo "PASS fraud\n";
        continue;
    }
    checkCheckout(round((float)$invoice->credit,2) === min((float)$credit,3.99), "$case credit");
    if ($credit < 3.99) {
        checkCheckout(!$payments && !$module->calls && $order->status==='pending', "$case premature acceptance");
        app(InvoiceService::class)->markPaid($invoice);
    }
    $svc = Service::where('order_id',$order->id)->firstOrFail();
    checkCheckout(!$module->calls && $svc->status==='pending', "$case checkout blocked on provisioning");
    checkCheckout($order->fresh()->status===($case==='manual'?'pending':'active'), "$case acceptance before worker");
    $jobs = DB::table('jobs')->where('payload','like','%ProvisionOrderedService%')->count();
    checkCheckout($jobs===($case==='manual'?0:1), "$case queued job count");
    Artisan::call('queue:work', ['connection'=>'database','--stop-when-empty'=>true,'--sleep'=>0,'--tries'=>1]);
    checkCheckout(!DB::table('failed_jobs')->exists(), "$case worker failure");
    $svc->refresh();
    checkCheckout($invoice->fresh()->status==='paid' && $payments===1, "$case payment");
    checkCheckout($module->calls===($case==='manual'?0:1), "$case provisioning calls");
    checkCheckout($svc->status===(in_array($case,['manual','failure'])?'pending':'active'), "$case service");
    checkCheckout($svc->next_due_date->toDateString()==='2027-01-18', "$case renewal date");
    checkCheckout(round((float)Client::find(1)->credit,2)===max(0.0,round($credit-3.99,2)), "$case balance");
    echo "PASS $case\n";
}
Http::assertNothingSent();
