<?php

namespace App\Services;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Jobs\SendOrderEmail;
use App\Jobs\SendOrderWhatsApp;
use App\Mail\OrderMail;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPhoto;
use App\Models\User;
use App\Models\WhatsAppLog;
use App\Support\OrderWhatsApp;
use App\Support\Referral;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private OrderNumberGenerator $numbers) {}

    /**
     * @param  Customer|array  $customer  an existing customer, or fields for a new one
     * @param  array  $items  [['carpet_type_id'=>, 'width_ft'=>, 'length_ft'=>], ...]
     * @param  array  $attributes  pickup_date, pickup_slot, team_id, notes, source, referral,
     *                             deposit (RM to pay online first: the order waits in status Deposit)
     */
    public function create(Customer|array $customer, array $items, array $attributes = [], bool $notify = true, ?User $by = null): Order
    {
        $lines = OrderPricing::lines($items);

        return DB::transaction(function () use ($customer, $lines, $attributes, $notify, $by) {
            $customer = $customer instanceof Customer ? $customer : Customer::create($customer);

            $deposit = (float) ($attributes['deposit'] ?? 0);
            $scheduled = ! $deposit && ! empty($attributes['pickup_date']) && ! empty($attributes['team_id']);
            $status = $deposit > 0 ? OrderStatus::Deposit : ($scheduled ? OrderStatus::Pickup : OrderStatus::Baru);

            $order = Order::create([
                'number' => $this->numbers->next(),
                'customer_id' => $customer->id,
                'status' => $status,
                'deposit_amount' => $deposit,
                'deposit_status' => $deposit > 0 ? DepositStatus::Pending : DepositStatus::None,
                'payment_status' => PaymentStatus::Unpaid,
                'pickup_date' => $attributes['pickup_date'] ?? null,
                'pickup_slot' => $attributes['pickup_slot'] ?? null,
                'team_id' => $attributes['team_id'] ?? null,
                'notes' => $attributes['notes'] ?? null,
                'source' => $attributes['source'] ?? 'admin',
                'referral' => Referral::forCustomer($attributes['referral'] ?? null, $customer),
            ]);

            $this->writeItems($order, $lines);

            $order->histories()->create([
                'status' => $status === OrderStatus::Deposit ? OrderStatus::Deposit : OrderStatus::Baru,
                'note' => $deposit > 0 ? 'Menunggu deposit '.OrderPricing::rm($deposit) : null,
                'user_id' => $by?->id,
            ]);
            if ($scheduled) {
                $order->histories()->create(['status' => OrderStatus::Pickup, 'user_id' => $by?->id]);
            }

            // Website bookings are announced once the deposit is paid (DepositService).
            if ($notify && $status !== OrderStatus::Deposit) {
                $this->notifyCustomer($order, 'diterima');
            }
            if ($notify && $status === OrderStatus::Deposit && ($at = OrderWhatsApp::reminderAt(now()))) {
                $this->queueWhatsApp($order, 'peringatan', at: $at);
            }

            return $order->fresh(['customer', 'items']);
        });
    }

    /** Replace all carpets (e.g. after measuring at pickup). Tags are renumbered -01, -02, ... */
    public function replaceItems(Order $order, array $items, ?User $by = null): Order
    {
        $lines = OrderPricing::lines($items);

        return DB::transaction(function () use ($order, $lines, $by) {
            $this->writeItems($order, $lines);
            $order->histories()->create([
                'status' => $order->status,
                'note' => count($lines).' karpet · ukuran dikemas kini · '.OrderPricing::rm($order->total),
                'user_id' => $by?->id,
            ]);

            return $order->fresh(['items']);
        });
    }

    public function changeStatus(Order $order, OrderStatus $to, ?User $by = null, ?string $note = null, bool $notify = true): Order
    {
        if ($order->status === $to) {
            return $order;
        }

        return DB::transaction(function () use ($order, $to, $by, $note, $notify) {
            $changes = ['status' => $to];
            if ($to === OrderStatus::Hantar && ! $order->delivery_date) {
                $changes['delivery_date'] = today();
            }
            $order->update($changes);
            $order->histories()->create(['status' => $to, 'note' => $note, 'user_id' => $by?->id]);

            if ($notify && ($template = $to->emailTemplate())) {
                $this->notifyCustomer($order, $template);
            }

            return $order;
        });
    }

    public function markPaid(Order $order, PaymentMethod $method, ?User $by = null): Order
    {
        return DB::transaction(function () use ($order, $method, $by) {
            $collected = $order->balanceDue();
            $order->update([
                'payment_status' => PaymentStatus::Paid,
                'payment_method' => $method,
                'paid_at' => $order->paid_at ?? now(),
            ]);
            $order->histories()->create([
                'status' => $order->status,
                'note' => 'Dibayar '.OrderPricing::rm($collected).' · '.$method->getLabel()
                    .($order->depositCredit() > 0 ? ' (+ deposit '.OrderPricing::rm($order->depositCredit()).')' : ''),
                'user_id' => $by?->id,
            ]);

            return $order;
        });
    }

    public function markUnpaid(Order $order, ?User $by = null): Order
    {
        $order->update(['payment_status' => PaymentStatus::Unpaid, 'paid_at' => null]);
        $order->histories()->create(['status' => $order->status, 'note' => 'Ditanda belum bayar', 'user_id' => $by?->id]);

        return $order;
    }

    /** Driver confirms a pickup: final measurements, optional photos, status → Diambil. */
    public function confirmPickup(Order $order, array $items, array $photoPaths = [], ?User $by = null): Order
    {
        return DB::transaction(function () use ($order, $items, $photoPaths, $by) {
            $this->replaceItems($order, $items, $by);
            foreach ($photoPaths as $path) {
                OrderPhoto::create(['order_id' => $order->id, 'path' => $path, 'kind' => 'sebelum', 'user_id' => $by?->id]);
            }

            return $this->changeStatus($order->fresh(), OrderStatus::Diambil, $by, count($photoPaths) ? count($photoPaths).' foto' : null);
        });
    }

    /** Driver completes a delivery: payment collected in full, status → Selesai, receipt email. */
    public function completeDelivery(Order $order, ?PaymentMethod $method, ?User $by = null): Order
    {
        return DB::transaction(function () use ($order, $method, $by) {
            if (! $order->isPaid()) {
                if (! $method) {
                    throw new \InvalidArgumentException('Choose how the customer paid.');
                }
                $this->markPaid($order, $method, $by);
            }

            return $this->changeStatus($order->fresh(), OrderStatus::Selesai, $by);
        });
    }

    /** Tell the customer about an order event: by email (if they gave one) and by WhatsApp (if the hub is set up). */
    public function notifyCustomer(Order $order, string $template): void
    {
        $this->queueEmail($order, $template);
        $this->queueWhatsApp($order, $template);
    }

    public function queueWhatsApp(Order $order, string $template, string $key = '', ?Carbon $at = null): void
    {
        if (! app(WhatsAppHub::class)->enabled()) {
            return;
        }

        $at ??= OrderWhatsApp::sendAt(now());
        $log = WhatsAppLog::create([
            'order_id' => $order->id,
            'to' => $order->customer?->whatsappNumber(),
            'template' => $template,
            'key' => $key,
            'status' => 'queued',
            'send_at' => $at,
        ]);

        SendOrderWhatsApp::dispatch($order->id, $template, $key, $log->id)->delay($at)->afterCommit();
    }

    /** Try a failed WhatsApp again. It keeps its ref, so the hub drops it if the first one did get through. */
    public function resendWhatsApp(WhatsAppLog $log): void
    {
        $at = OrderWhatsApp::sendAt(now());
        $log->update(['status' => 'queued', 'error' => null, 'send_at' => $at]);

        SendOrderWhatsApp::dispatch($log->order_id, $log->template, $log->key, $log->id)->delay($at)->afterCommit();
    }

    /** Queue an order email (to the customer unless $to is given). Returns null when there is no address. */
    public function queueEmail(Order $order, string $template, ?string $to = null): ?EmailLog
    {
        $order->loadMissing('customer');
        $to ??= $order->customer?->email;
        if (! $to) {
            return null;
        }

        $log = EmailLog::create([
            'order_id' => $order->id,
            'to' => $to,
            'template' => $template,
            'subject' => OrderMail::subjectFor($template, $order->number),
            'status' => 'queued',
        ]);

        SendOrderEmail::dispatch($log->id)->afterCommit();

        return $log;
    }

    private function writeItems(Order $order, array $lines): void
    {
        $order->items()->delete();

        foreach ($lines as $i => $line) {
            OrderItem::create($line + [
                'order_id' => $order->id,
                'position' => $i + 1,
                'tag' => OrderNumberGenerator::tag($order->number, $i + 1),
            ]);
        }

        $order->update(OrderPricing::totals($lines));
    }
}
