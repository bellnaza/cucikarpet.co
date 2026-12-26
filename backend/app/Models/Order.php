<?php

namespace App\Models;

use App\Enums\DepositStatus;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'number', 'customer_id', 'status', 'payment_status', 'payment_method', 'paid_at',
        'pickup_date', 'pickup_slot', 'pickup_seq', 'delivery_date', 'delivery_seq', 'team_id',
        'total_sqft', 'subtotal', 'pickup_fee', 'total', 'notes', 'source', 'referral',
        'tracking_token', 'deposit_amount', 'deposit_status', 'deposit_paid_at',
        'cancelled_at', 'cancel_reason', 'refund_details', 'refunded_at',
    ];

    /** Statuses in which the customer may still cancel online (nothing collected yet). */
    public const CANCELLABLE = [OrderStatus::Deposit, OrderStatus::Baru, OrderStatus::Disahkan, OrderStatus::Pickup];

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->tracking_token ??= Str::random(32);
        });
    }

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'payment_method' => PaymentMethod::class,
            'paid_at' => 'datetime',
            'pickup_date' => 'date',
            'delivery_date' => 'date',
            'total_sqft' => 'decimal:2',
            'subtotal' => 'decimal:2',
            'pickup_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
            'deposit_status' => DepositStatus::class,
            'deposit_paid_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'refunded_at' => 'datetime',
            'refund_details' => 'encrypted',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** The customer whose link brought this order (null for flyers and direct orders). */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'referral', 'referral_code');
    }

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class)->orderBy('position');
    }

    public function photos(): HasMany
    {
        return $this->hasMany(OrderPhoto::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest('id');
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class)->latest('id');
    }

    public function whatsappLogs(): HasMany
    {
        return $this->hasMany(WhatsAppLog::class)->latest('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    /** Orders the team has work to do on (excludes unpaid website holds, done and cancelled). */
    public function scopeActive(Builder $q): Builder
    {
        return $q->whereNotIn('status', [OrderStatus::Deposit->value, OrderStatus::Selesai->value, OrderStatus::Batal->value]);
    }

    /** Real orders: not cancelled, and not a website booking still waiting for its deposit. */
    public function scopeNotCancelled(Builder $q): Builder
    {
        return $q->whereNotIn('status', [OrderStatus::Batal->value, OrderStatus::Deposit->value]);
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    /**
     * A deposit is waiting to be paid online: a website booking holding its slot (status Deposit),
     * or a deposit the admin asked for on an order keyed in from WhatsApp (status unchanged).
     */
    public function awaitsDeposit(): bool
    {
        return $this->deposit_status === DepositStatus::Pending && (float) $this->deposit_amount > 0
            && $this->status !== OrderStatus::Batal;
    }

    /** When an unpaid website booking loses its slot (see DepositService::expireUnpaid). */
    public function holdEndsAt(): Carbon
    {
        return $this->created_at->copy()->addMinutes((int) config('cucikarpet.deposit_hold_minutes'));
    }

    /** A website booking whose deposit is unpaid and whose slot is still held. */
    public function holdIsOpen(): bool
    {
        return $this->status === OrderStatus::Deposit && $this->awaitsDeposit() && now()->lt($this->holdEndsAt());
    }

    /**
     * The admin can mark the deposit paid after checking a DuitNow QR / bank transfer receipt:
     * while it is awaited, or on a website booking cancelled only because the deposit came late.
     */
    public function canConfirmDepositManually(): bool
    {
        return $this->awaitsDeposit() || ($this->status === OrderStatus::Batal && $this->deposit_status === DepositStatus::None
            && (float) $this->deposit_amount > 0 && $this->cancel_reason === 'Deposit tidak dibayar');
    }

    /** Deposit already paid online, counted towards the total. */
    public function depositCredit(): float
    {
        return $this->deposit_status === DepositStatus::Paid ? (float) $this->deposit_amount : 0.0;
    }

    /** What the driver collects at delivery: total minus the online deposit. */
    public function balanceDue(): float
    {
        return $this->isPaid() ? 0.0 : max(0.0, round((float) $this->total - $this->depositCredit(), 2));
    }

    public function trackingUrl(): string
    {
        return route('track.show', $this->tracking_token);
    }

    /** When the pickup slot starts (Asia/Kuala_Lumpur), or null if no date is set. */
    public function pickupStartsAt(): ?Carbon
    {
        if (! $this->pickup_date) {
            return null;
        }
        $time = config('cucikarpet.slot_starts')[$this->pickup_slot] ?? '09:00';

        return Carbon::parse($this->pickup_date->toDateString().' '.$time, config('app.timezone'));
    }

    public function canBeCancelledByCustomer(): bool
    {
        return in_array($this->status, self::CANCELLABLE, true);
    }

    /**
     * What happens to the deposit if the customer cancels at $now:
     *   DepositStatus::RefundDue  → admin transfers it back (ask for bank details)
     *   DepositStatus::Forfeited  → kept
     *   null                      → no deposit to deal with (never paid)
     */
    public function cancellationOutcome(?Carbon $now = null): ?DepositStatus
    {
        $now ??= now();
        $startsAt = $this->pickupStartsAt();

        // Only a paid deposit can be refunded or kept.
        if ($this->deposit_status !== DepositStatus::Paid) {
            return null;
        }

        // No pickup time yet: nothing is planned, so give the money back.
        if (! $startsAt) {
            return DepositStatus::RefundDue;
        }

        // Signed hours until the slot starts (negative once it has passed).
        $hoursLeft = $now->diffInHours($startsAt, false);

        return $hoursLeft >= (int) config('cucikarpet.refund_cutoff_hours')
            ? DepositStatus::RefundDue
            : DepositStatus::Forfeited;
    }
}
