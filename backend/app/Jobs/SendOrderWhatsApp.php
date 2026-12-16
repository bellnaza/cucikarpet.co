<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\WhatsAppHub;
use App\Services\WhatsAppHubException;
use App\Support\OrderWhatsApp;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

/** Sends one order update to the customer's WhatsApp through hub.cucinow.co (see WhatsAppHub). */
class SendOrderWhatsApp implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** A line that is offline waits for someone to rescan its QR, so later retries wait longer. */
    public array $backoff = [60, 300, 900, 3600];

    /** $key makes a repeat of the same template a new message (e.g. a deposit link sent again with a new amount). */
    public function __construct(public int $orderId, public string $template, public string $key = '') {}

    public function handle(WhatsAppHub $hub): void
    {
        if (! $hub->enabled()) {
            return;
        }
        $order = Order::with('customer')->find($this->orderId);
        $phone = $order?->customer?->whatsappNumber();
        $text = $order ? OrderWhatsApp::text($order, $this->template) : null;
        if (! $phone || ! $text) {
            return;
        }

        try {
            // Same ref on every retry, so a retry after a lost response never sends twice.
            $hub->send($phone, $text, $order->customer->name, "order:{$order->number}:{$this->template}".($this->key !== '' ? ":{$this->key}" : ''));
        } catch (WhatsAppHubException $e) {
            Log::warning("WhatsApp {$this->template} for {$order->number} not sent: {$e->getMessage()}");
            if (! $e->retryable) {
                $this->fail($e);

                return;
            }
            throw $e;
        }
    }
}
