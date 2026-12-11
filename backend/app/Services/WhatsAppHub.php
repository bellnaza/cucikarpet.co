<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

/**
 * Sends WhatsApp from cucikarpet's own number through hub.cucinow.co, which runs the WA-AKG
 * gateway (so this app needs no gateway or server of its own). The hub queues each message,
 * sends at a safe pace, and shows the chat and the customer's reply in its Inbox.
 *
 * Off until CK_WA_HUB_TOKEN is set, like email without a mailer.
 */
class WhatsAppHub
{
    public function enabled(): bool
    {
        return filled(config('cucikarpet.whatsapp_hub.token')) && filled(config('cucikarpet.whatsapp_hub.url'));
    }

    /**
     * @param  string  $ref  idempotency key: the hub sends the same ref only once in 7 days
     *
     * @throws WhatsAppHubException
     */
    public function send(string $phone, string $text, ?string $name = null, ?string $ref = null): void
    {
        $url = rtrim((string) config('cucikarpet.whatsapp_hub.url'), '/').'/api/integrations/whatsapp/send';

        try {
            $res = Http::withToken((string) config('cucikarpet.whatsapp_hub.token'))
                ->acceptJson()
                ->timeout(15)
                ->post($url, array_filter(['phone' => $phone, 'text' => $text, 'name' => $name, 'ref' => $ref]));
        } catch (ConnectionException $e) {
            throw new WhatsAppHubException('Hub unreachable: '.$e->getMessage(), retryable: true);
        }

        if ($res->successful()) {
            return; // 202 queued, or 200 duplicate (already sent)
        }

        $message = $res->json('error.message') ?? $res->body();
        // 409 = the WhatsApp line is offline (rescan its QR), 429 = slow down, 5xx = hub trouble: worth a retry.
        // 400/401 = our input or token is wrong: retrying would not help.
        $retryable = in_array($res->status(), [409, 429], true) || $res->serverError();

        throw new WhatsAppHubException("Hub {$res->status()}: {$message}", $retryable);
    }
}
