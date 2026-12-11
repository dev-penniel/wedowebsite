<?php

namespace Database\Seeders;

use App\Models\NavigationItem;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            'header' => [
                ['Home', '#home'],
                ['Services', '#services'],
                ['Academy', '#academy'],
                ['About', '#about'],
                ['Results', '#results'],
                ['Journal', '/journal'],
                ['Contact', '#contact'],
            ],
            'footer_services' => [
                ['Web Hosting', '/hosting'],
                ['Web Design', '/#audit'],
                ['Paid Media & Marketing', '/#audit'],
                ['Development', '/#audit'],
                ['SEO & GEO Growth', '/#audit'],
                ['E-Commerce', '/#audit'],
            ],
            'footer_academy' => [
                ['WeDo Academy', '/#academy'],
                ['Courses', '/#academy'],
                ['Workshops', '/#academy'],
                ['Corporate Training', '/#academy'],
            ],
            'footer_company' => [
                ['About', '/#about'],
                ['Results', '/#results'],
                ['Journal', '/journal'],
                ['Contact', '/#contact'],
                ['Privacy Policy', '/privacy-policy'],
                ['Terms & Conditions', '/terms-and-conditions'],
            ],
        ];

        foreach ($menus as $location => $items) {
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
    }
}
