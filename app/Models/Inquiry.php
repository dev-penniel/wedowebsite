<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    public const STATUS_NEW = 'new';

    public const STATUS_READ = 'read';

    public const STATUS_REPLIED = 'replied';

    public const STATUS_ARCHIVED = 'archived';

    public const TYPE_AUDIT = 'audit';

    public const TYPE_HOSTING = 'hosting';

    public const TYPE_AI = 'ai_verification';

    public const TYPE_CONTACT = 'contact';

    protected $fillable = [
        'type',
        'status',
        'first_name',
        'last_name',
        'email',
        'phone',
        'company',
        'website',
        'message',
        'data',
        'source',
        'page_url',
        'ip_hash',
        'user_agent',
        'admin_notes',
        'read_at',
        'replied_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
            'replied_at' => 'datetime',
        ];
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

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_HOSTING => 'Hosting interest',
            self::TYPE_AI => 'AI verification',
            self::TYPE_CONTACT => 'Contact',
            default => 'Growth audit',
        };
    }

    public function typeClasses(): string
    {
        return match ($this->type) {
            self::TYPE_HOSTING => 'bg-sky-100 text-sky-800',
            self::TYPE_AI => 'bg-violet-100 text-violet-800',
            default => 'bg-orange-100 text-orange-800',
        };
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            self::STATUS_NEW => 'bg-orange-100 text-orange-800',
            self::STATUS_READ => 'bg-sky-100 text-sky-800',
            self::STATUS_REPLIED => 'bg-emerald-100 text-emerald-800',
            default => 'bg-stone-200 text-stone-700',
        };
    }

    public function markAsRead(): void
    {
        if ($this->read_at === null) {
            $this->forceFill([
                'read_at' => now(),
                'status' => $this->status === self::STATUS_NEW ? self::STATUS_READ : $this->status,
            ])->save();
        }
    }

    public function detailValue(string $key): ?string
    {
        return $this->data[$key] ?? null;
    }
}
