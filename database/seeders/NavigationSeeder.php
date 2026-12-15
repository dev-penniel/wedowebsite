<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('wedo.navigation', []) as $location => $items) {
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

        NavigationItem::query()->whereNotIn('location', array_keys(config('wedo.navigation', [])))->delete();
        NavigationItem::flushCache();
    }
}
