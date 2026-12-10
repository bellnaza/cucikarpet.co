<?php

namespace Tests\Feature;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\EmailLog;
use App\Models\Order;
use App\Models\Payment;
use App\Services\DepositService;
use App\Services\OrderService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

class DepositFlowTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        config([
            'services.securepay' => ['uid' => 'uid-test', 'auth_token' => 'tok-test', 'checksum_token' => 'chk-test', 'sandbox' => true],
            'cucikarpet.deposit_percent' => 40,
            'cucikarpet.slot_capacity' => 2,
            'cucikarpet.admin_notify_email' => 'admin@example.com',
        ]);
    }

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Aminah', 'phone' => '012-345 6789', 'email' => 'aminah@example.com',
            'address' => '12, Jalan SS2/24, Petaling Jaya', 'area' => 'Selangor',
            'pickup_date' => today()->addDays(3)->toDateString(), 'pickup_slot' => 'Pagi (9–12)',
            'items_json' => json_encode([['type' => 'standard', 'w' => 5, 'l' => 7, 'q' => 2]]),
        ], $overrides);
    }

    private function fakeGateway(bool $paid = true, string $amount = '89.60'): void
    {
        Http::fake([
            'sandbox.securepay.my/api/apis/payments' => Http::response(['payment_url' => 'https://sandbox.securepay.my/api/apis/abc/payment_session', 'data' => []]),
            'sandbox.securepay.my/api/v1/payments/status/*' => fn ($request) => Http::response([
                'payment_status' => $paid, 'transaction_amount' => $amount, 'transaction_amount_received' => $paid ? $amount : '0.00',
                'order_number' => urldecode(basename($request->url())), 'payment_id' => 991, 'receipt_url' => 'https://sandbox.securepay.my/r/991',
            ]),
        ]);
    }

    private function book(): Order
    {
        $this->post('/tempah', $this->payload())->assertRedirect('https://sandbox.securepay.my/api/apis/abc/payment_session');

        return Order::sole();
    }

    public function test_booking_holds_the_slot_and_sends_the_customer_to_securepay(): void
    {
        $this->fakeGateway();
        $order = $this->book();

        $this->assertSame(OrderStatus::Deposit, $order->status);
        $this->assertSame(DepositStatus::Pending, $order->deposit_status);
        $this->assertEquals(89.60, $order->deposit_amount); // 40% of 2 × 5×7 standard = RM224
        $this->assertSame(0, EmailLog::count()); // nothing until the deposit is paid
        $this->assertSame(0, Order::active()->count()); // admin's list ignores unpaid holds
        Http::assertSent(fn ($r) => str_contains($r->url(), '/apis/payments')
            && $r['transaction_amount'] === '89.60' && $r['order_number'] === $order->number.'-1'
            && $r->hasHeader('Authorization', 'Basic '.base64_encode('uid-test:tok-test')));
    }

    public function test_a_rejected_payment_request_logs_securepays_reply(): void
    {
        Http::fake(['*/apis/payments' => Http::response(['error' => 'Unauthorized. Invalid or expired token.'], 401)]);
        $payment = new Payment(['reference' => 'CK-TEST-1', 'amount' => 20]);
        $order = new Order(['number' => 'CK-TEST', 'tracking_token' => str_repeat('a', 32)]);
        $order->setRelation('customer', new \App\Models\Customer(['name' => 'Aminah', 'phone' => '0123456789', 'email' => 'aminah@example.com']));
        $payment->setRelation('order', $order);

        try {
            app(\App\Services\SecurePay::class)->createPaymentUrl($payment);
            $this->fail('Expected an exception');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('(sandbox): HTTP 401', $e->getMessage());
            $this->assertStringContainsString('Invalid or expired token', $e->getMessage());
            $this->assertStringNotContainsString('tok-test', $e->getMessage());
        }
    }

    public function test_callback_confirms_with_securepay_then_marks_the_deposit_paid_once(): void
    {
        $this->fakeGateway();
        $order = $this->book();

        $this->post('/bayaran/callback', ['order_number' => $order->number.'-1', 'payment_status' => 'true'])->assertOk();
        $this->post('/bayaran/callback', ['order_number' => $order->number.'-1', 'payment_status' => 'true'])->assertOk();

        $order->refresh();
        $this->assertSame(OrderStatus::Baru, $order->status);
        $this->assertSame(DepositStatus::Paid, $order->deposit_status);
        $this->assertSame(['diterima', 'admin_baru'], EmailLog::orderBy('id')->pluck('template')->all());
        $this->assertSame('paid', Payment::sole()->status);
    }

    public function test_a_forged_paid_post_does_nothing_when_securepay_says_unpaid(): void
    {
        $this->fakeGateway(paid: false);
        $order = $this->book();

        $this->post('/bayaran/kembali', ['order_number' => $order->number.'-1', 'payment_status' => 'true', 'checksum' => 'x'])
            ->assertRedirect(route('track.show', $order->tracking_token));

        $this->assertSame(OrderStatus::Deposit, $order->fresh()->status);
        $this->assertSame('failed', Payment::sole()->status);
    }

    public function test_underpaid_deposit_is_not_accepted(): void
    {
        $this->fakeGateway(amount: '2.00');
        $order = $this->book();

        $this->post('/bayaran/callback', ['order_number' => $order->number.'-1'])->assertOk();

        $this->assertSame(DepositStatus::Pending, $order->fresh()->deposit_status);
    }

    public function test_full_slot_is_rejected_and_unpaid_holds_expire(): void
    {
        $this->fakeGateway(paid: false);
        $this->book();
        $this->post('/tempah', $this->payload(['phone' => '013-111 2222']))->assertRedirect();
        $this->post('/tempah', $this->payload(['phone' => '014-111 2222']))->assertSessionHasErrors('pickup_slot');
        $this->getJson('/tempah/slot?tarikh='.today()->addDays(3)->toDateString())->assertJson(['full' => ['Pagi (9–12)']]);

        $this->travel(61)->minutes();
        $this->assertSame(2, app(DepositService::class)->expireUnpaid());

        $this->assertSame(2, Order::where('status', OrderStatus::Batal->value)->count());
        $this->getJson('/tempah/slot?tarikh='.today()->addDays(3)->toDateString())->assertJson(['full' => []]);
    }

    public function test_tracking_page_needs_the_token_or_number_plus_phone(): void
    {
        $this->fakeGateway();
        $order = $this->book();

        $this->get('/semak/'.$order->tracking_token)->assertOk()->assertSee($order->number)->assertSee('Bayar deposit');
        $this->get('/semak/wrong-token')->assertNotFound();
        $this->post('/semak', ['number' => $order->number, 'phone' => '019-000 0000'])->assertSessionHasErrors('number');
        $this->post('/semak', ['number' => strtolower($order->number), 'phone' => '+60 12-345 6789'])
            ->assertRedirect(route('track.show', $order->tracking_token));
    }

    public function test_driver_collects_the_balance_after_the_deposit(): void
    {
        $this->fakeGateway();
        $order = $this->book();
        $this->post('/bayaran/callback', ['order_number' => $order->number.'-1']);
        $order->refresh();

        $this->assertEquals(224 - 89.60, $order->balanceDue()); // 2 × 5×7 standard = RM224, free pickup
        $this->assertSame(OrderStatus::Selesai, app(OrderService::class)->completeDelivery($order, \App\Enums\PaymentMethod::Tunai)->status);
        $this->assertSame(PaymentStatus::Paid, $order->fresh()->payment_status);
        $this->assertEquals(0, $order->fresh()->balanceDue());
    }

    public function test_the_deposit_is_a_percentage_of_the_total_to_the_sen(): void
    {
        $this->assertSame(69.12, \App\Services\OrderPricing::depositFor(172.80)); // 6×9 standard
        $this->assertSame(6.20, \App\Services\OrderPricing::depositFor(15.50));   // tiny rug + RM15 pickup fee
        $this->assertSame(0.0, \App\Services\OrderPricing::depositFor(0));

        config(['cucikarpet.deposit_percent' => 0]);
        $this->assertSame(0.0, \App\Services\OrderPricing::depositFor(172.80));
    }

    private function paidOrder(string $pickupDate, string $slot = 'Pagi (9–12)'): Order
    {
        $order = app(OrderService::class)->create($this->customer(), [$this->carpet('standard', 5, 7)],
            ['pickup_date' => $pickupDate, 'pickup_slot' => $slot, 'deposit' => 20]);
        $order->update(['status' => OrderStatus::Disahkan, 'deposit_status' => DepositStatus::Paid]);

        return $order->fresh();
    }

    public function test_cancelling_a_day_or_more_ahead_refunds_the_deposit(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $order = $this->paidOrder('2026-12-08'); // pickup 9:00 tomorrow = 25 hours away

        $this->post('/semak/'.$order->tracking_token.'/batal', ['confirm' => '1'])->assertSessionHasErrors('refund_details');
        $this->post('/semak/'.$order->tracking_token.'/batal', ['confirm' => '1', 'refund_details' => 'Maybank 1234 Aminah'])->assertRedirect();

        $order->refresh();
        $this->assertSame(OrderStatus::Batal, $order->status);
        $this->assertSame(DepositStatus::RefundDue, $order->deposit_status);
        $this->assertSame('Maybank 1234 Aminah', $order->refund_details);

        app(DepositService::class)->markRefunded($order);
        $this->assertSame(DepositStatus::Refunded, $order->fresh()->deposit_status);
    }

    public function test_cancelling_less_than_a_day_ahead_keeps_the_deposit(): void
    {
        Carbon::setTestNow('2026-12-07 10:00:00');
        $order = $this->paidOrder('2026-12-08'); // 23 hours away

        $this->post('/semak/'.$order->tracking_token.'/batal', ['confirm' => '1'])->assertRedirect();

        $this->assertSame(DepositStatus::Forfeited, $order->fresh()->deposit_status);
    }

    public function test_the_refund_cutoff_is_inclusive_and_needs_a_paid_deposit(): void
    {
        $order = $this->paidOrder('2026-12-08'); // Pagi slot starts 09:00

        $this->assertSame(DepositStatus::RefundDue, $order->cancellationOutcome(Carbon::parse('2026-12-07 09:00:00'))); // exactly 24h
        $this->assertSame(DepositStatus::Forfeited, $order->cancellationOutcome(Carbon::parse('2026-12-07 09:00:01')));
        $this->assertSame(DepositStatus::Forfeited, $order->cancellationOutcome(Carbon::parse('2026-12-08 10:00:00'))); // slot passed

        $order->deposit_status = DepositStatus::Pending;
        $this->assertNull($order->cancellationOutcome(Carbon::parse('2026-12-01 09:00:00')));
    }

    public function test_orders_already_picked_up_cannot_be_cancelled_online(): void
    {
        $order = $this->paidOrder(today()->addDays(5)->toDateString());
        $order->update(['status' => OrderStatus::Diambil]);

        $this->post('/semak/'.$order->tracking_token.'/batal', ['confirm' => '1'])->assertSessionHasErrors('cancel');
        $this->assertSame(OrderStatus::Diambil, $order->fresh()->status);
    }
}
