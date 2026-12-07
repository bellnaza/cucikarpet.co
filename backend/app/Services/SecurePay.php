<?php

namespace App\Services;

use App\Models\Payment;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * SecurePay v1 (https://docs.securepay.my): Payment Session to start a payment,
 * status query to confirm one. Credentials are in config/services.php.
 */
class SecurePay
{
    public function baseUrl(): string
    {
        return config('services.securepay.sandbox') ? 'https://sandbox.securepay.my/api' : 'https://securepay.my/api';
    }

    public function configured(): bool
    {
        return filled(config('services.securepay.uid')) && filled(config('services.securepay.auth_token'));
    }

    private function client(): PendingRequest
    {
        return Http::withBasicAuth((string) config('services.securepay.uid'), (string) config('services.securepay.auth_token'))
            ->acceptJson()->timeout(15)->connectTimeout(5);
    }

    /** Start a payment; returns the SecurePay page to send the customer to. */
    public function createPaymentUrl(Payment $payment): string
    {
        $order = $payment->order->loadMissing('customer');
        $c = $order->customer;

        $response = $this->client()->asForm()->post($this->baseUrl().'/apis/payments', [
            'transaction_amount' => number_format((float) $payment->amount, 2, '.', ''),
            'order_number' => $payment->reference,
            'buyer_name' => $c->name,
            'buyer_email' => (string) $c->email,
            'buyer_phone' => preg_replace('/\D+/', '', (string) $c->phone),
            'product_description' => 'Deposit cuci karpet '.$order->number,
            'callback_url' => route('payment.callback'),
            'redirect_url' => route('payment.return'),
            'cancel_url' => route('payment.back', $order->tracking_token),
            'timeout_url' => route('payment.back', $order->tracking_token),
        ]);

        $url = $response->json('payment_url');
        if (! $response->successful() || ! is_string($url) || ! str_starts_with($url, 'https://')) {
            // Include SecurePay's own reply (e.g. "Unauthorized. Invalid or expired token.") so the
            // log says why. Trimmed and on one line; it never contains our credentials.
            $reply = Str::limit(trim(preg_replace('/\s+/', ' ', $response->body())), 300);
            throw new RuntimeException(sprintf(
                'SecurePay create payment failed (%s): HTTP %d %s',
                config('services.securepay.sandbox') ? 'sandbox' : 'live',
                $response->status(),
                $reply !== '' ? $reply : '(empty reply)',
            ));
        }

        return $url;
    }

    /**
     * Ask SecurePay how a payment went. This, not the POST the browser brings back,
     * is what marks a deposit paid: a browser POST can be forged.
     *
     * @return array{paid: bool, amount: float, payment_id: ?string, receipt_url: ?string, raw: array}|null  null = unknown yet
     */
    public function status(string $reference): ?array
    {
        $response = $this->client()->get($this->baseUrl().'/v1/payments/status/'.rawurlencode($reference));
        if (! $response->successful() || ! is_array($response->json())) {
            return null;
        }
        $d = $response->json();
        if (($d['order_number'] ?? null) !== $reference) {
            return null;
        }

        return [
            'paid' => filter_var($d['payment_status'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'amount' => (float) ($d['transaction_amount_received'] ?? $d['transaction_amount'] ?? 0),
            'payment_id' => isset($d['payment_id']) ? (string) $d['payment_id'] : null,
            'receipt_url' => $d['receipt_url'] ?? null,
            'raw' => $d,
        ];
    }

    /**
     * Checksum on callback/redirect data: sort by key, join values with "|",
     * HMAC-SHA256 with the checksum token. Used as a first filter only.
     */
    public function validChecksum(array $data): bool
    {
        $token = (string) config('services.securepay.checksum_token');
        $given = strtolower((string) ($data['checksum'] ?? ''));
        if ($token === '' || $given === '') {
            return false;
        }
        unset($data['checksum']);
        ksort($data);
        $string = implode('|', array_map(fn ($v) => is_array($v) ? json_encode($v) : (string) $v, $data));

        return hash_equals(hash_hmac('sha256', $string, $token), $given);
    }
}
