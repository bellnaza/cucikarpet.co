<?php

namespace App\Models;

use App\Enums\SocialPostStatus;
use App\Enums\SocialPostType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SocialPost extends Model
{
    protected $fillable = [
        'title', 'type', 'caption', 'media', 'scheduled_at', 'status', 'ig_container_id', 'container_created_at',
        'ig_media_id', 'permalink', 'attempts', 'error', 'published_at', 'created_by',
    ];

    protected $attributes = ['status' => 'draft', 'media' => '[]', 'attempts' => 0];

    protected function casts(): array
    {
        return [
            'type' => SocialPostType::class,
            'status' => SocialPostStatus::class,
            'media' => 'array',
            'scheduled_at' => 'datetime',
            'container_created_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /** Scheduled and its time has come. */
    public function scopeDue(Builder $q): Builder
    {
        return $q->where('status', SocialPostStatus::Scheduled)->where('scheduled_at', '<=', now());
    }
}
