<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One automatic WhatsApp to a customer, from queued to accepted by the hub (or not). */
class WhatsAppLog extends Model
{
    protected $table = 'whatsapp_logs';

    protected $fillable = ['order_id', 'to', 'template', 'key', 'text', 'status', 'error', 'send_at', 'sent_at'];

    public const STATUSES = [
        'queued' => 'Dalam baris gilir',
        'sent' => 'Dihantar',
        'failed' => 'Gagal',
        'skipped' => 'Tidak perlu dihantar',
    ];

    public const COLORS = ['queued' => 'warning', 'sent' => 'success', 'failed' => 'danger', 'skipped' => 'gray'];

    protected function casts(): array
    {
        return ['send_at' => 'datetime', 'sent_at' => 'datetime'];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
