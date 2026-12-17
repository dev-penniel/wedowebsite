<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OfferEnquiry extends Model
{
    use HasFactory;

    public const STATUS_NEW = 'new';

    public const STATUS_CONTACTED = 'contacted';

    public const STATUS_CONVERTED = 'converted';

    public const STATUS_CLOSED = 'closed';

    public const STATUSES = [
        self::STATUS_NEW => 'New',
        self::STATUS_CONTACTED => 'Contacted',
        self::STATUS_CONVERTED => 'Converted',
        self::STATUS_CLOSED => 'Closed',
    ];

    protected $fillable = [
        'offer_id',
        'status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'message',
        'admin_notes',
        'source',
        'page_url',
        'ip_hash',
        'user_agent',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(Offer::class);
    }

    public function scopeNew(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_NEW);
    }

    public function scopeUnread(Builder $query): Builder
    {
        return $query->whereNull('read_at');
    }

    public function name(): string
    {
        return trim(($this->first_name ?? '').' '.($this->last_name ?? '')) ?: 'Website visitor';
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst((string) $this->status);
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            self::STATUS_NEW => 'bg-orange-100 text-orange-800',
            self::STATUS_CONTACTED => 'bg-sky-100 text-sky-800',
            self::STATUS_CONVERTED => 'bg-emerald-100 text-emerald-800',
            default => 'bg-stone-200 text-stone-700',
        };
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill(['read_at' => now()])->save();
        }
    }
}
