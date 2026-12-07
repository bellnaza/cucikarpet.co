<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['order_id', 'gateway', 'kind', 'reference', 'amount', 'status', 'gateway_payment_id', 'receipt_url', 'payload', 'paid_at'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'payload' => 'array', 'paid_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
