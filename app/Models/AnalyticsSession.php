<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnalyticsSession extends Model
{
    protected $table = 'analytics_sessions';

    protected $fillable = [
        'visitor_id',
        'token',
        'started_at',
        'last_activity_at',
        'ended_at',
        'duration',
        'page_views_count',
        'is_bounce',
        'is_engaged',
        'landing_page',
        'exit_page',
        'referrer',
        'referrer_domain',
        'source',
        'medium',
        'campaign',
        'term',
        'content',
        'device_type',
        'browser',
        'os',
        'country',
        'country_code',
        'consent',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'last_activity_at' => 'datetime',
            'ended_at' => 'datetime',
            'is_bounce' => 'boolean',
            'is_engaged' => 'boolean',
            'consent' => 'boolean',
            'duration' => 'integer',
            'page_views_count' => 'integer',
        ];
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(AnalyticsVisitor::class, 'visitor_id');
    }

    public function pageViews(): HasMany
    {
        return $this->hasMany(AnalyticsPageView::class, 'session_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(AnalyticsEvent::class, 'session_id');
    }

    public function scopeBetween(Builder $query, \DateTimeInterface $from, \DateTimeInterface $to): Builder
    {
        return $query->whereBetween('started_at', [$from, $to]);
    }

    public function durationLabel(): string
    {
        $seconds = (int) $this->duration;

        if ($seconds < 60) {
            return $seconds.'s';
        }

        return floor($seconds / 60).'m '.($seconds % 60).'s';
    }
}
