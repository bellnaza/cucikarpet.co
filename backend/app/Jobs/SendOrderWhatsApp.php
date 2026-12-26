<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\WhatsAppLog;
use App\Services\WhatsAppHub;
use App\Services\WhatsAppHubException;
use App\Support\OrderWhatsApp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/** Sends one order update to the customer's WhatsApp through hub.cucinow.co (see WhatsAppHub). */
class SendOrderWhatsApp implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** A line that is offline waits for someone to rescan its QR, so later retries wait longer. */
    public array $backoff = [60, 300, 900, 3600];

    /**
     * The row in Admin › WhatsApp pelanggan. Declared with a default, not in the constructor, so a job
     * queued before this property existed still runs after a deploy.
     */
    public ?int $logId = null;

    /** $key makes a repeat of the same template a new message (e.g. a deposit link sent again with a new amount). */
    public function __construct(public int $orderId, public string $template, public string $key = '', ?int $logId = null)
    {
        $this->logId = $logId;
    }

    public function handle(WhatsAppHub $hub): void
    {
        if (! $hub->enabled()) {
            $this->log(['status' => 'skipped', 'error' => 'Sambungan hub dimatikan']);

            return;
        }
        $order = Order::with('customer')->find($this->orderId);
        // A reminder is checked again when it is due (and on every retry): paid, cancelled, expired or too late at night = not sent.
        if ($this->template === 'peringatan' && (! $order?->holdIsOpen() || OrderWhatsApp::sendAt(now()))) {
            $this->log(['status' => 'skipped', 'error' => $order?->depositCredit() > 0 ? 'Deposit sudah dibayar' : 'Tempahan sudah batal atau tamat masa']);

            return;
        }
        $phone = $order?->customer?->whatsappNumber();
        $text = $order ? OrderWhatsApp::text($order, $this->template) : null;
        if (! $phone || ! $text) {
            $this->log(['status' => 'skipped', 'error' => 'Tiada nombor telefon atau mesej']);

            return;
        }

        try {
            // Same ref on every retry, so a retry after a lost response never sends twice.
            $hub->send($phone, $text, $order->customer->name, "order:{$order->number}:{$this->template}".($this->key !== '' ? ":{$this->key}" : ''));
            $this->log(['status' => 'sent', 'to' => $phone, 'text' => $text, 'error' => null, 'sent_at' => now()]);
        } catch (WhatsAppHubException $e) {
            Log::warning("WhatsApp {$this->template} for {$order->number} not sent: {$e->getMessage()}");
            // Still "queued" while there are retries left; failed() marks the last one.
            $this->log(['status' => $e->retryable ? 'queued' : 'failed', 'to' => $phone, 'text' => $text, 'error' => Str::limit($e->getMessage(), 500)]);
            if (! $e->retryable) {
                $this->fail($e);

                return;
            }
            throw $e;
        }
    }

    /** Out of retries, or stopped by an error that retrying can't fix. */
    public function failed(?Throwable $e): void
    {
        $this->log(['status' => 'failed', 'error' => Str::limit((string) $e?->getMessage(), 500)]);
    }

    private function log(array $changes): void
    {
        if ($this->logId) {
            WhatsAppLog::find($this->logId)?->update($changes);
        }
    }
}
