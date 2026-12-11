<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class NavigationItem extends Model
{
    protected $fillable = [
        'label',
        'url',
        'location',
        'target',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public static function forLocation(string $location): \Illuminate\Support\Collection
    {
        $items = Cache::rememberForever('nav.'.$location, function () use ($location) {
            return static::query()
                ->where('location', $location)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get(['label', 'url', 'target'])
                ->map(fn (self $item) => [
                    'label' => $item->label,
                    'url' => $item->url,
                    'target' => $item->target,
                ])
                ->all();
        });

        if (! is_array($items)) {
            Cache::forget('nav.'.$location);

            return collect();
        }

        return collect($items)->map(fn (array $item) => (object) $item);
    }

    public static function flushCache(): void
    {
        foreach (['header', 'footer_services', 'footer_academy', 'footer_company'] as $location) {
            Cache::forget('nav.'.$location);
        }
    }

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }
}
