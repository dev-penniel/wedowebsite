<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [];

        foreach (config('wedo.settings', []) as $group => $definition) {
            foreach ($definition['fields'] ?? [] as $field) {
                $groups[$field['key']] = $group;
            }
        }

        foreach (config('wedo.defaults', []) as $key => $value) {
            Setting::put($key, $value, $groups[$key] ?? 'general');
        }

        Cache::forget('wedo.settings');
    }
}
