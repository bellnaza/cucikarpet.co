<?php

namespace App\Services;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

/** The online booking deposit: pay, confirm, expire, cancel, refund. */
class DepositService
{
    public function __construct(private SecurePay $gateway, private OrderService $orders) {}

    /** A new payment attempt for the order's deposit; returns the SecurePay URL. */
    public function startPayment(Order $order): string
    {
        $attempt = $order->payments()->count() + 1;
        $payment = $order->payments()->create([
            'reference' => $order->number.'-'.$attempt,
            'amount' => $order->deposit_amount,
            'kind' => 'deposit',
        ]);

        return $this->gateway->createPaymentUrl($payment);
    }

    /**
     * Check one attempt with SecurePay and, if paid, mark the deposit paid.
     * Safe to call many times (callback, browser return, expiry job): only the first one acts.
     */
    public function confirm(Payment $payment): bool
    {
        if ($payment->status === 'paid') {
            return true;
        }

        try {
            $status = $this->gateway->status($payment->reference);
        } catch (Throwable $e) {
            Log::warning('SecurePay status check failed', ['reference' => $payment->reference, 'error' => $e->getMessage()]);

            return false;
        }
        if (! $status) {
            return false;
        }
        if (! $status['paid']) {
            $payment->update(['status' => 'failed', 'payload' => $status['raw']]);

            return false;
        }
        if ((float) $payment->amount > $status['amount'] + 0.001) {
            Log::error('SecurePay paid amount is less than the deposit', ['reference' => $payment->reference, 'amount' => $status['amount']]);
            $payment->update(['status' => 'mismatch', 'payload' => $status['raw']]);

            return false;
        }

        $became = DB::transaction(function () use ($payment, $status) {
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->first();
            if ($payment->status === 'paid') {
                return false;
            }
            $payment->update([
                'status' => 'paid', 'paid_at' => now(), 'payload' => $status['raw'],
                'gateway_payment_id' => $status['payment_id'], 'receipt_url' => $status['receipt_url'],
            ]);

            $order = Order::whereKey($payment->order_id)->lockForUpdate()->first();
            $this->markDepositPaid($order, 'Deposit '.OrderPricing::rm($payment->amount).' dibayar · SecurePay '.$payment->reference);

            return true;
        });

        return $became || $payment->fresh()->status === 'paid';
    }

    /**
     * The admin has checked a DuitNow QR / bank transfer receipt: record it as a paid deposit,
     * with the same effect on the order as a SecurePay payment. $amount is what actually arrived.
     */
    public function confirmManually(Order $order, float $amount, string $method, ?string $reference = null, ?User $by = null): Order
    {
        if (! $order->canConfirmDepositManually()) {
            throw new \DomainException('Tiada deposit menunggu untuk order ini.');
        }
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new \DomainException('Jumlah deposit mesti lebih daripada RM0.');
        }

        DB::transaction(function () use ($order, $amount, $method, $reference, $by) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            $payment = $order->payments()->create([
                'gateway' => 'manual', 'kind' => 'deposit', 'status' => 'paid', 'paid_at' => now(),
                'reference' => $order->number.'-M'.($order->payments()->count() + 1),
                'amount' => $amount, 'gateway_payment_id' => $reference ? mb_substr($reference, 0, 64) : null,
                'payload' => ['method' => $method, 'confirmed_by' => $by?->id],
            ]);
            $order->update(['deposit_amount' => $amount]);
            $this->markDepositPaid($order, 'Deposit '.OrderPricing::rm($amount).' disahkan manual · '.$method
                .($reference ? ' · ruj. '.$reference : '').' · '.$payment->reference, $by);
        });

        return $order->refresh();
    }

    /** Inside a transaction, with the order locked: the deposit is in. */
    private function markDepositPaid(Order $order, string $note, ?User $by = null): void
    {
        $order->update(['deposit_status' => DepositStatus::Paid, 'deposit_paid_at' => now()]);

        if (in_array($order->status, [OrderStatus::Deposit, OrderStatus::Batal], true)) {
            // Paid after the hold expired? Bring it back; admin still has to approve it.
            $order->update(['status' => OrderStatus::Baru, 'cancelled_at' => null, 'cancel_reason' => null]);
            $order->histories()->create(['status' => OrderStatus::Baru, 'note' => $note, 'user_id' => $by?->id]);
            $this->orders->notifyCustomer($order, 'diterima');
            if (! $by) {
                $this->notifyAdmin($order, 'admin_baru');
            }
        } else {
            $order->histories()->create(['status' => $order->status, 'note' => $note, 'user_id' => $by?->id]);
            $this->orders->queueWhatsApp($order, 'deposit_berjaya');
        }
    }

    /** Order statuses where the admin can ask for a deposit (keyed-in orders, before the rugs are collected). */
    public const REQUESTABLE = [OrderStatus::Baru, OrderStatus::Disahkan, OrderStatus::Pickup];

    public function canRequest(Order $order): bool
    {
        return in_array($order->status, self::REQUESTABLE, true) && ! $order->isPaid()
            && in_array($order->deposit_status, [DepositStatus::None, DepositStatus::Pending], true);
    }

    /**
     * Ask for a deposit on an order keyed in by the admin (e.g. a WhatsApp lead): the customer pays it
     * from the tracking page, through the same SecurePay flow as website bookings. The order keeps its
     * status, so expireUnpaid() never cancels it. An amount of 0 withdraws the request.
     */
    public function request(Order $order, float $amount, ?User $by = null): Order
    {
        if (! $this->canRequest($order)) {
            throw new \DomainException('Deposit tidak boleh diminta untuk order ini.');
        }
        $amount = round(max(0, $amount), 2);

        DB::transaction(function () use ($order, $amount, $by) {
            $order->update([
                'deposit_amount' => $amount,
                'deposit_status' => $amount > 0 ? DepositStatus::Pending : DepositStatus::None,
            ]);
            $order->histories()->create([
                'status' => $order->status, 'user_id' => $by?->id,
                'note' => $amount > 0 ? 'Deposit '.OrderPricing::rm($amount).' diminta' : 'Permintaan deposit dibatalkan',
            ]);
        });

        return $order->refresh();
    }

    /** Cancel website bookings whose deposit was never paid, freeing their slot. */
    public function expireUnpaid(): int
    {
        $cutoff = now()->subMinutes((int) config('cucikarpet.deposit_hold_minutes'));
        $count = 0;

        Order::where('status', OrderStatus::Deposit->value)->where('created_at', '<', $cutoff)->with('payments')
            ->each(function (Order $order) use (&$count) {
                foreach ($order->payments->where('status', 'pending') as $payment) {
                    if ($this->confirm($payment)) {
                        return; // paid after all (callback missed)
                    }
                }
                $order->update(['deposit_status' => DepositStatus::None, 'cancelled_at' => now(), 'cancel_reason' => 'Deposit tidak dibayar']);
                $this->orders->changeStatus($order, OrderStatus::Batal, null, 'Deposit tidak dibayar dalam masa', notify: false);
                $count++;
            });

        return $count;
    }

    /** Customer cancels from the tracking page. */
    public function cancelByCustomer(Order $order, ?string $refundDetails = null): Order
    {
        return DB::transaction(function () use ($order, $refundDetails) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if (! $order->canBeCancelledByCustomer()) {
                throw new \DomainException('This order can no longer be cancelled online.');
            }

            $outcome = $order->deposit_status === DepositStatus::Paid ? $order->cancellationOutcome() : null;
            $order->update([
                'deposit_status' => $outcome ?? DepositStatus::None,
                'cancelled_at' => now(),
                'cancel_reason' => 'Dibatalkan oleh pelanggan',
                'refund_details' => $outcome === DepositStatus::RefundDue ? $refundDetails : null,
            ]);
            $wasHold = $order->status === OrderStatus::Deposit; // never confirmed: no emails needed
            $note = match ($outcome) {
                DepositStatus::RefundDue => 'Dibatalkan pelanggan · deposit perlu dipulangkan',
                DepositStatus::Forfeited => 'Dibatalkan pelanggan · lewat, deposit tidak dipulangkan',
                default => 'Dibatalkan pelanggan',
            };
            $this->orders->changeStatus($order, OrderStatus::Batal, null, $note, notify: ! $wasHold);
            if (! $wasHold) {
                $this->notifyAdmin($order, 'admin_batal');
            }

            return $order;
        });
    }

    /** Admin has transferred the deposit back. */
    public function markRefunded(Order $order, ?User $by = null): Order
    {
        $order->update(['deposit_status' => DepositStatus::Refunded, 'refunded_at' => now()]);
        $order->histories()->create([
            'status' => $order->status,
            'note' => 'Deposit '.OrderPricing::rm($order->deposit_amount).' dipulangkan',
            'user_id' => $by?->id,
        ]);
        $this->orders->notifyCustomer($order, 'dipulangkan');

        return $order;
    }

    private function notifyAdmin(Order $order, string $template): void
    {
        if ($to = config('cucikarpet.admin_notify_email')) {
            $this->orders->queueEmail($order, $template, $to);
        }
    }
}
