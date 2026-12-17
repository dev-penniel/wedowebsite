<?php

use App\Models\NavigationItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Add the Promotions & Offers link to existing header navigation menus.
     */
    public function up(): void
    {
        $items = NavigationItem::query()
            ->where('location', 'header')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($items->contains(fn (NavigationItem $item) => $item->url === '/offers')) {
            return;
        }

        $journal = $items->firstWhere('url', '/journal');
        $insertAt = $journal?->sort_order ?? (($items->max('sort_order') ?? 0) + 1);

        NavigationItem::query()
            ->where('location', 'header')
            ->where('sort_order', '>=', $insertAt)
            ->increment('sort_order');

        NavigationItem::create([
            'label' => 'Offers',
            'url' => '/offers',
            'location' => 'header',
            'target' => null,
            'sort_order' => $insertAt,
            'is_active' => true,
        ]);

        NavigationItem::flushCache();
        Cache::forget('wedo.settings');
        Cache::forget('wedo.sitemap');
    }

    public function down(): void
    {
        NavigationItem::query()
            ->where('location', 'header')
            ->where('url', '/offers')
            ->delete();

        NavigationItem::flushCache();
        Cache::forget('wedo.settings');
        Cache::forget('wedo.sitemap');
    }
};
