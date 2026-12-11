<?php

namespace Database\Seeders;

use App\Models\Redirect;
use Illuminate\Database\Seeder;

class RedirectSeeder extends Seeder
{
    public function run(): void
    {
        $redirects = [
            ['from' => '/index.php', 'to' => '/', 'status' => 301],
            ['from' => '/hosting.php', 'to' => '/hosting', 'status' => 301],
            ['from' => '/send-inquiry.php', 'to' => '/#audit', 'status' => 301],
            ['from' => '/hosting-inquiry.php', 'to' => '/hosting', 'status' => 301],
            ['from' => '/popup.php', 'to' => '/', 'status' => 301],
        ];

        foreach ($redirects as $redirect) {
            Redirect::updateOrCreate(
                ['from_path' => $redirect['from']],
                [
                    'to_path' => $redirect['to'],
                    'status_code' => $redirect['status'],
                    'is_active' => true,
                ]
            );
        }
    }
}
