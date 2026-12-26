<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Admin\Resources\WhatsAppLogResource\Pages\ListWhatsAppLogs;
use App\Jobs\SendOrderWhatsApp;
use App\Models\Order;
use App\Models\WhatsAppLog;
use App\Services\DepositService;
use App\Services\OrderService;
use App\Services\WhatsAppHub;
use App\Services\WhatsAppHubException;
use Filament\Facades\Filament;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Livewire\Livewire;

/** Every automatic WhatsApp is listed in Admin › WhatsApp pelanggan with what became of it. */
class WhatsAppLogTest extends CkTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Queue::fake();
        Carbon::setTestNow(Carbon::parse('2026-12-28 14:00', 'Asia/Kuala_Lumpur'));
        config(['cucikarpet.whatsapp_hub' => ['url' => 'https://hub.test', 'token' => 'hub-token']]);
    }

    private function order(array $attributes = []): Order
    {
        $customer = $this->customer();
        $customer->update(['phone' => '012-345 6789']);

        return app(OrderService::class)->create($customer, [$this->carpet('standard', 6, 9)], $attributes);
    }

    private function hub(int $status, array $body = []): void
    {
        Http::fake(['hub.test/*' => Http::response($body, $status)]);
    }

    private function runJob(WhatsAppLog $log): void
    {
        (new SendOrderWhatsApp($log->order_id, $log->template, $log->key, $log->id))->handle(app(WhatsAppHub::class));
    }

    public function test_a_message_is_logged_when_queued_and_keeps_its_text_when_sent(): void
    {
        $this->hub(202);
        $order = $this->order();
        $log = WhatsAppLog::sole();
        $this->assertSame(['queued', 'diterima', '60123456789'], [$log->status, $log->template, $log->to]);
        Queue::assertPushed(SendOrderWhatsApp::class, fn ($job) => $job->logId === $log->id);

        $this->runJob($log);
        $log->refresh();
        $this->assertSame('sent', $log->status);
        $this->assertNotNull($log->sent_at);
        $this->assertStringContainsString($order->number, $log->text);
    }

    public function test_an_offline_line_stays_queued_until_the_retries_run_out(): void
    {
        $this->hub(409, ['error' => ['message' => 'not connected']]);
        $this->order();
        $log = WhatsAppLog::sole();
        try {
            $this->runJob($log);
            $this->fail('expected a retryable error');
        } catch (WhatsAppHubException $e) {
            $this->assertSame('queued', $log->fresh()->status);
            $this->assertStringContainsString('not connected', $log->fresh()->error);
        }

        (new SendOrderWhatsApp($log->order_id, $log->template, '', $log->id))->failed($e);
        $this->assertSame('failed', $log->fresh()->status);
    }

    public function test_a_reminder_that_is_no_longer_needed_is_logged_as_skipped(): void
    {
        $this->hub(202);
        $order = $this->order(['deposit' => 69.12]);
        $log = WhatsAppLog::sole();
        $this->assertTrue($log->send_at->eq(now()->addMinutes(10)));
        app(DepositService::class)->confirmManually($order, 69.12, 'DuitNow QR');

        $this->runJob($log);
        $this->assertSame(['skipped', 'Deposit sudah dibayar'], [$log->fresh()->status, $log->fresh()->error]);
        Http::assertNothingSent();
    }

    public function test_a_job_queued_before_the_log_existed_still_runs(): void
    {
        $this->hub(202);
        $order = $this->order();
        $old = sprintf('O:%d:"%s":3:{s:7:"orderId";i:%d;s:8:"template";s:8:"diterima";s:3:"key";s:0:"";}', strlen(SendOrderWhatsApp::class), SendOrderWhatsApp::class, $order->id);

        unserialize($old)->handle(app(WhatsAppHub::class));
        Http::assertSentCount(1);
    }

    public function test_the_admin_sees_the_log_reads_the_message_and_resends_a_failed_one(): void
    {
        $this->hub(401, ['error' => ['message' => 'Unknown token']]);
        $order = $this->order();
        $log = WhatsAppLog::sole();
        $this->runJob($log);
        $this->assertSame('failed', $log->refresh()->status);

        $this->actingAs($this->user(UserRole::Admin));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        $this->get('/admin/whatsapp-logs')->assertOk()->assertSee($order->number)->assertSee('Gagal')->assertSee('Unknown token');
        $this->get('/admin/orders/'.$order->id)->assertOk()->assertSee('Tempahan / deposit diterima');

        Livewire::test(ListWhatsAppLogs::class)
            ->mountTableAction('message', $log)->assertSee('Salam Pelanggan')
            ->unmountTableAction()
            ->callTableAction('resend', $log);
        $this->assertSame(['queued', null], [$log->fresh()->status, $log->fresh()->error]);
        Queue::assertPushed(SendOrderWhatsApp::class, 2);
    }

    public function test_drivers_cannot_open_the_log(): void
    {
        $this->actingAs($this->user(UserRole::Driver))->get('/admin/whatsapp-logs')->assertForbidden();
    }
}
