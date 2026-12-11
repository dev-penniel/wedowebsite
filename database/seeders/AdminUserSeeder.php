<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => env('WEDO_ADMIN_EMAIL', 'admin@wedocollective.co.za')],
            [
                'name' => env('WEDO_ADMIN_NAME', 'WeDo Admin'),
                'password' => Hash::make(env('WEDO_ADMIN_PASSWORD', 'password')),
                'role' => 'admin',
                'is_admin' => true,
                'bio' => 'Founder and growth strategist at WeDo Collective. Writing about performance marketing, search visibility and the systems behind measurable growth.',
                'email_verified_at' => now(),
            ]
        );

        if (app()->environment(['local', 'testing'])) {
            User::updateOrCreate(
                ['email' => 'editor@wedocollective.co.za'],
                [
                    'name' => 'Thandi Mokoena',
                    'password' => Hash::make('password'),
                    'role' => 'editor',
                    'is_admin' => false,
                    'bio' => 'Content lead at WeDo Collective covering search, analytics and the craft of building brands that compound.',
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
