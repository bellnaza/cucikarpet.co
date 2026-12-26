<?php

namespace Tests\Feature;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Jobs\SendOrderWhatsApp;
use App\Models\Order;
use App\Services\DepositService;
use App\Services\OrderService;
use App\Services\WhatsAppHub;
use App\Support\OrderWhatsApp;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

/** WhatsApp around the deposit: one reminder while it is unpaid, and a receipt once it is paid. */
class DepositReminderTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-28 14:00', 'Asia/Kuala_Lumpur'));
        config([
            'cucikarpet.deposit_percent' => 40,
            'cucikarpet.deposit_hold_minutes' => 60,
            'cucikarpet.deposit_reminder_minutes' => 10,
            'cucikarpet.whatsapp_hub' => ['url' => 'https://hub.test', 'token' => 'hub-token'],
        ]);
        Http::fake(['hub.test/*' => Http::response(['id' => 'm1', 'status' => 'QUEUED'], 202)]);
    }

    /** 6×9 standard = RM172.80, deposit 40% = RM69.12. */
    private function order(float $deposit = 69.12): Order
    {
        $customer = $this->customer();
        $customer->update(['phone' => '012-345 6789']);

        return app(OrderService::class)->create($customer, [$this->carpet('standard', 6, 9)],
            ['pickup_date' => '2026-12-30', 'pickup_slot' => 'Pagi (9–12)', 'deposit' => $deposit]);
    }

    private function runReminder(Order $order): void
    {
        (new SendOrderWhatsApp($order->id, 'peringatan'))->handle(app(WhatsAppHub::class));
    }

    public function test_an_unpaid_booking_gets_one_reminder_ten_minutes_later(): void
    {
        $order = $this->order();

        Queue::assertPushed(SendOrderWhatsApp::class, 1);
        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->template === 'peringatan' && $job->delay->eq(now()->addMinutes(10)));

        $this->travel(10)->minutes();
        $this->runReminder($order);
        Http::assertSent(fn ($r) => str_contains($r['text'], 'Deposit 40%: *RM69.12*')
            && str_contains($r['text'], '3:00 pm') && str_contains($r['text'], $order->trackingUrl()));
    }

    public function test_no_reminder_once_paid_cancelled_expired_or_at_night(): void
    {
        $paid = $this->order();
        app(DepositService::class)->confirmManually($paid, 69.12, 'DuitNow QR');
        $cancelled = $this->order();
        app(DepositService::class)->cancelByCustomer($cancelled);
        $expired = $this->order();

        $this->runReminder($paid);
        $this->runReminder($cancelled);
        $this->travel(60)->minutes();
        $this->runReminder($expired);

        Carbon::setTestNow(Carbon::parse('2026-12-28 21:45', 'Asia/Kuala_Lumpur'));
        $late = $this->order();
        $this->travel(20)->minutes(); // a retry at 10:05pm
        $this->runReminder($late);

        Http::assertNothingSent();
    }

    public function test_reminder_time(): void
    {
        $at = fn (string $t) => OrderWhatsApp::reminderAt(Carbon::parse($t, 'Asia/Kuala_Lumpur'))?->format('H:i');

        $this->assertSame('14:10', $at('2026-12-28 14:00'));
        $this->assertSame('21:59', $at('2026-12-28 21:49'));
        $this->assertNull($at('2026-12-28 21:50'));
        $this->assertNull($at('2026-12-28 02:00'));
        $this->assertSame('08:00', $at('2026-12-28 07:50'));

        config(['cucikarpet.deposit_reminder_minutes' => 0]);
        $this->assertNull($at('2026-12-28 14:00'));
    }

    public function test_a_paid_website_booking_gets_the_success_message_with_the_balance(): void
    {
        $order = app(DepositService::class)->confirmManually($this->order(), 69.12, 'DuitNow QR');

        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->template === 'diterima');
        Queue::assertNotPushed(SendOrderWhatsApp::class, fn ($job) => $job->template === 'deposit_berjaya');
        $text = OrderWhatsApp::text($order, 'diterima');
        $this->assertStringContainsString('Bayaran berjaya', $text);
        $this->assertStringContainsString('Deposit 40% sebanyak *RM69.12*', $text);
        $this->assertStringContainsString('*RM103.68*', $text);
    }

    public function test_a_deposit_asked_for_by_the_admin_gets_a_success_message_too(): void
    {
        $deposits = app(DepositService::class);
        $order = $this->order(0);
        $order->update(['status' => OrderStatus::Disahkan]);
        $order = $deposits->confirmManually($deposits->request($order, 50), 50, 'Pindahan bank');

        $this->assertSame(DepositStatus::Paid, $order->deposit_status);
        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->template === 'deposit_berjaya');
        // RM50 is not 40% of RM172.80, so no percentage is claimed.
        $this->assertStringContainsString('Deposit sebanyak *RM50.00*', OrderWhatsApp::text($order, 'deposit_berjaya'));
        $this->assertStringContainsString('*RM122.80*', OrderWhatsApp::text($order, 'deposit_berjaya'));
    }
}
