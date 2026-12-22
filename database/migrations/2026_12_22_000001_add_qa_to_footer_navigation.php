<?php

use App\Models\NavigationItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Add the Q&A link to the existing footer company navigation.
     */
    public function up(): void
    {
        $items = NavigationItem::query()
            ->where('location', 'footer_company')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if (! $items->contains(fn (NavigationItem $item) => $item->url === '/questions')) {
            $articles = $items->first(fn (NavigationItem $item) => in_array($item->url, ['/articles', '/journal'], true));
            $insertAt = $articles ? $articles->sort_order + 1 : (($items->max('sort_order') ?? 0) + 1);

            NavigationItem::query()
                ->where('location', 'footer_company')
                ->where('sort_order', '>=', $insertAt)
                ->increment('sort_order');

            NavigationItem::create([
                'label' => 'Q&A',
                'url' => '/questions',
                'location' => 'footer_company',
                'target' => null,
                'sort_order' => $insertAt,
                'is_active' => true,
            ]);

            NavigationItem::flushCache();
        }

        Cache::forget('wedo.settings');
        Cache::forget('wedo.sitemap');
    }

    public function down(): void
    {
        NavigationItem::query()
            ->where('location', 'footer_company')
            ->where('url', '/questions')
            ->delete();

        NavigationItem::flushCache();
        Cache::forget('wedo.settings');
        Cache::forget('wedo.sitemap');
    }
};
