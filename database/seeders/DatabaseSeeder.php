<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            AdminUserSeeder::class,
            PageSeeder::class,
            BlogSeeder::class,
            QaSeeder::class,
            NavigationSeeder::class,
            RedirectSeeder::class,
        ]);

        if (app()->environment(['local', 'testing'])) {
            $this->call(AnalyticsDemoSeeder::class);
        }
    }
}
