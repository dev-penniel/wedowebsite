<?php

use App\Models\NavigationItem;
use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Apply the management-approved homepage, footer and navigation content to
     * sites that already have rows in the settings and navigation tables.
     */
    public function up(): void
    {
        $groups = [];

        foreach (config('wedo.settings', []) as $group => $definition) {
            foreach ($definition['fields'] ?? [] as $field) {
                $groups[$field['key']] = $group;
            }
        }

        $keys = [
            'site.tagline',
            'site.description',
            'site.phone',
            'site.website',
            'site.website_label',
            'seo.default_title',
            'seo.default_description',
            'home.hero_eyebrow',
            'home.hero_title',
            'home.hero_highlight',
            'home.hero_subtitle',
            'home.hero_brand_line',
            'home.hero_intro',
            'home.hero_cta_label',
            'home.hero_cta_url',
            'home.hero_secondary_label',
            'home.hero_secondary_url',
            'home.hero_bar_items',
            'home.about_eyebrow',
            'home.about_title',
            'home.about_body',
            'home.services_eyebrow',
            'home.services_title',
            'home.services_highlight',
            'home.why_eyebrow',
            'home.why_title',
            'home.why_highlight',
            'home.why_lead',
            'home.why_cards',
            'home.audit_eyebrow',
            'home.audit_title',
            'home.audit_highlight',
            'home.audit_copy',
            'home.audit_aside',
            'home.audit_aside_strong',
            'footer.description',
            'footer.cta_eyebrow',
            'footer.cta_heading',
            'footer.cta_label',
            'footer.cta_url',
        ];

        $defaults = config('wedo.defaults', []);

        foreach ($keys as $key) {
            if (array_key_exists($key, $defaults)) {
                Setting::put($key, $defaults[$key], $groups[$key] ?? 'general');
            }
        }

        $navigation = config('wedo.navigation', []);

        NavigationItem::query()->whereNotIn('location', array_keys($navigation))->delete();

        foreach ($navigation as $location => $items) {
            NavigationItem::query()->where('location', $location)->delete();

            foreach ($items as $index => [$label, $url]) {
                NavigationItem::create([
                    'label' => $label,
                    'url' => $url,
                    'location' => $location,
                    'target' => null,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]);
            }
        }

        NavigationItem::flushCache();
        Cache::forget('wedo.settings');
        Cache::forget('wedo.sitemap');
    }

    public function down(): void
    {
        // Approved content is not reverted automatically.
    }
};
