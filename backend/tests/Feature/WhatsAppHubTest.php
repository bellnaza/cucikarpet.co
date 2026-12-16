<?php

namespace Tests\Feature;

use App\Jobs\SendOrderWhatsApp;
use App\Models\Order;
use App\Services\OrderService;
use App\Services\WhatsAppHub;
use App\Services\WhatsAppHubException;
use App\Support\OrderWhatsApp;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;

class WhatsAppHubTest extends CkTestCase
{
    private const URL = 'https://hub.test/api/integrations/whatsapp/send';

    protected function setUp(): void
    {
        parent::setUp();
        config(['cucikarpet.whatsapp_hub' => ['url' => 'https://hub.test', 'token' => 'secret-token']]);
    }

    private function order(): Order
    {
        Queue::fake();
        $customer = $this->customer();
        $customer->update(['phone' => '012-345 6789']);

        return app(OrderService::class)->create($customer, [$this->carpet('standard', 6, 9)]);
    }

    public function test_an_order_event_queues_a_whatsapp_next_to_the_email(): void
    {
        $order = $this->order();

        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->orderId === $order->id && $job->template === 'diterima');
    }

    public function test_nothing_is_queued_while_the_token_is_empty(): void
    {
        config(['cucikarpet.whatsapp_hub.token' => null]);
        $this->order();

        Queue::assertNotPushed(SendOrderWhatsApp::class);
    }

    public function test_the_job_sends_the_order_text_with_the_token_and_a_stable_ref(): void
    {
        $order = $this->order();
        Http::fake([self::URL => Http::response(['id' => 'm1', 'status' => 'QUEUED'], 202)]);

        (new SendOrderWhatsApp($order->id, 'diterima'))->handle(app(WhatsAppHub::class));

        Http::assertSent(fn (Request $r) => $r->url() === self::URL
            && $r->hasHeader('Authorization', 'Bearer secret-token')
            && $r['phone'] === '60123456789'
            && $r['ref'] === "order:{$order->number}:diterima"
            && str_contains($r['text'], $order->number));
    }

    public function test_an_offline_line_is_retried(): void
    {
        $order = $this->order();
        $job = fn () => (new SendOrderWhatsApp($order->id, 'pickup'))->handle(app(WhatsAppHub::class));

        Http::fake([self::URL => Http::response(['error' => ['code' => 'CHANNEL_OFFLINE', 'message' => 'offline']], 409)]);
        try {
            $job();
            $this->fail('expected a retryable error');
        } catch (WhatsAppHubException $e) {
            $this->assertTrue($e->retryable);
        }

    }

    public function test_a_bad_token_is_not_retried(): void
    {
        $hub = app(WhatsAppHub::class);
        Http::fake([self::URL => Http::response(['error' => ['code' => 'UNAUTHORIZED', 'message' => 'Unknown token']], 401)]);
        try {
            $hub->send('60123456789', 'x');
            $this->fail('expected an error');
        } catch (WhatsAppHubException $e) {
            $this->assertFalse($e->retryable);
        }
    }

    public function test_every_customer_template_has_a_text_and_the_balance_shows_on_delivery(): void
    {
        $order = $this->order();
        foreach (['diterima', 'disahkan', 'pickup', 'hantar', 'selesai', 'batal', 'dipulangkan'] as $t) {
            $this->assertNotNull(OrderWhatsApp::text($order, $t), $t);
        }
        $this->assertNull(OrderWhatsApp::text($order, 'admin_baru'));
        $this->assertStringContainsString('RM172.80', OrderWhatsApp::text($order, 'hantar'));
    }

    public function test_quiet_hours_hold_messages_from_10pm_until_8am(): void
    {
        $at = fn (string $t) => \App\Support\OrderWhatsApp::sendAt(\Illuminate\Support\Carbon::parse($t, 'Asia/Kuala_Lumpur'))?->format('Y-m-d H:i');

        $this->assertNull($at('2026-12-18 08:00'));
        $this->assertNull($at('2026-12-18 21:59'));
        $this->assertSame('2026-12-19 08:00', $at('2026-12-18 22:00'));
        $this->assertSame('2026-12-19 08:00', $at('2026-12-18 23:45'));
        $this->assertSame('2026-12-18 08:00', $at('2026-12-18 00:10'));
        $this->assertSame('2026-12-18 08:00', $at('2026-12-18 07:59'));
        $this->assertSame('2027-01-01 08:00', $at('2026-12-31 23:00')); // over the new year
    }
}
