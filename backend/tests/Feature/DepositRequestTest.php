<?php

namespace Tests\Feature;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Enums\UserRole;
use App\Filament\Admin\Resources\OrderResource\Pages\ViewOrder;
use App\Jobs\SendOrderWhatsApp;
use App\Models\Order;
use App\Services\DepositService;
use App\Services\OrderService;
use App\Support\OrderWhatsApp;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

/** A deposit asked for on an order keyed in by the admin, e.g. a lead from WhatsApp. */
class DepositRequestTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        config([
            'services.securepay' => ['uid' => 'uid-test', 'auth_token' => 'tok-test', 'checksum_token' => 'chk-test', 'sandbox' => true],
            'cucikarpet.deposit_percent' => 40,
            'cucikarpet.whatsapp_hub' => ['url' => 'https://hub.test', 'token' => null],
        ]);
        Http::fake([
            'sandbox.securepay.my/api/apis/payments' => Http::response(['payment_url' => 'https://sandbox.securepay.my/api/apis/abc/payment_session']),
            'sandbox.securepay.my/api/v1/payments/status/*' => fn ($request) => Http::response([
                'payment_status' => true, 'transaction_amount' => '69.12', 'transaction_amount_received' => '69.12',
                'order_number' => urldecode(basename($request->url())), 'payment_id' => 7, 'receipt_url' => 'https://sandbox.securepay.my/r/7',
            ]),
        ]);
    }

    /** An order keyed in by the admin: 6×9 standard = RM172.80, scheduled for pickup. */
    private function adminOrder(): Order
    {
        return app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 6, 9)],
            ['pickup_date' => today()->addDays(2)->toDateString(), 'pickup_slot' => 'Pagi (9–12)']);
    }

    private function asAdmin(): void
    {
        $this->actingAs($this->user(UserRole::Admin));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
    }

    public function test_the_customer_pays_the_requested_deposit_and_the_order_keeps_its_status(): void
    {
        $order = $this->adminOrder();
        $status = $order->status;
        $this->assertFalse($order->awaitsDeposit());

        $order = app(DepositService::class)->request($order, 69.12);
        $this->assertTrue($order->awaitsDeposit());
        $this->get($order->trackingUrl())->assertOk()->assertSee('Bayar deposit RM69.12');

        $this->post(route('track.pay', $order->tracking_token))->assertRedirect('https://sandbox.securepay.my/api/apis/abc/payment_session');
        $this->post('/bayaran/callback', ['order_number' => $order->number.'-1'])->assertOk();

        $order->refresh();
        $this->assertSame(DepositStatus::Paid, $order->deposit_status);
        $this->assertSame($status, $order->status);
        $this->assertEquals(172.80 - 69.12, $order->balanceDue());
    }

    public function test_an_unpaid_request_is_never_cancelled_by_the_hold_timer(): void
    {
        $order = app(DepositService::class)->request($this->adminOrder(), 69.12);
        Carbon::setTestNow(now()->addDays(3));

        $this->assertSame(0, app(DepositService::class)->expireUnpaid());
        $this->assertNotSame(OrderStatus::Batal, $order->fresh()->status);
    }

    public function test_zero_withdraws_the_request_and_paid_or_cancelled_orders_cannot_be_asked(): void
    {
        $deposits = app(DepositService::class);
        $order = $deposits->request($this->adminOrder(), 69.12);

        $order = $deposits->request($order, 0);
        $this->assertSame(DepositStatus::None, $order->deposit_status);
        $this->post(route('track.pay', $order->tracking_token))->assertRedirect($order->trackingUrl());

        $order->update(['status' => OrderStatus::Batal]);
        $this->assertFalse($deposits->canRequest($order->fresh()));
        $this->expectException(\DomainException::class);
        $deposits->request($order->fresh(), 50);
    }

    public function test_the_tracking_page_offers_duitnow_qr_and_the_admin_confirms_it(): void
    {
        config(['cucikarpet.manual_deposit' => ['qr' => 'assets/duitnow-qr.png', 'bank' => 'Maybank', 'account' => '5622 0971 9358', 'holder' => 'Contoh Sdn Bhd']]);
        $order = app(DepositService::class)->request($this->adminOrder(), 69.12);

        $this->get($order->trackingUrl())->assertOk()
            ->assertSee('Bayar dengan DuitNow QR')->assertSee('duitnow-qr.png')->assertSee('5622 0971 9358')->assertSee($order->number);

        $this->asAdmin();
        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->mountAction('confirmDeposit')
            ->assertActionDataSet(['amount' => 69.12, 'method' => 'DuitNow QR'])
            ->setActionData(['reference' => 'MBB123'])
            ->callMountedAction()
            ->assertNotified($order->number.': deposit RM69.12 disahkan');

        $order->refresh();
        $this->assertSame(DepositStatus::Paid, $order->deposit_status);
        $this->assertFalse($order->canConfirmDepositManually());
        $this->assertSame('manual', $order->payments()->sole()->gateway);
        $this->assertEquals(172.80 - 69.12, $order->balanceDue());
    }

    public function test_a_late_manual_deposit_brings_back_a_booking_the_hold_timer_cancelled(): void
    {
        $order = app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 6, 9)],
            ['pickup_date' => today()->addDays(2)->toDateString(), 'pickup_slot' => 'Pagi (9–12)', 'deposit' => 69.12]);
        Http::fake(['sandbox.securepay.my/*' => Http::response(['payment_status' => false])]);
        Carbon::setTestNow(now()->addHours(2));
        app(DepositService::class)->expireUnpaid();
        $this->assertSame(OrderStatus::Batal, $order->fresh()->status);

        $order = app(DepositService::class)->confirmManually($order->fresh(), 69.12, 'Pindahan bank');
        $this->assertSame(OrderStatus::Baru, $order->status);
        $this->assertSame(DepositStatus::Paid, $order->deposit_status);
    }

    public function test_the_qr_option_is_hidden_without_a_qr_or_an_account(): void
    {
        config(['cucikarpet.manual_deposit' => ['qr' => 'assets/missing.png', 'bank' => null, 'account' => null, 'holder' => null]]);
        $order = app(DepositService::class)->request($this->adminOrder(), 69.12);

        $this->get($order->trackingUrl())->assertOk()->assertDontSee('Bayar dengan DuitNow QR');
        $this->expectException(\DomainException::class);
        app(DepositService::class)->confirmManually($order, 0, 'DuitNow QR');
    }

    public function test_the_admin_button_suggests_the_percentage_and_can_send_it_by_whatsapp(): void
    {
        config(['cucikarpet.whatsapp_hub.token' => 'hub-token']);
        $order = $this->adminOrder();
        $this->asAdmin();

        Livewire::test(ViewOrder::class, ['record' => $order->getRouteKey()])
            ->mountAction('requestDeposit')
            ->assertActionDataSet(['amount' => 69.12, 'send' => true])
            ->callMountedAction()
            ->assertNotified($order->number.': deposit RM69.12 diminta');

        $this->assertTrue($order->fresh()->awaitsDeposit());
        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->template === 'deposit' && $job->key === '6912');
        $this->assertStringContainsString($order->trackingUrl(), OrderWhatsApp::text($order->fresh(), 'deposit'));
    }
}
