<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    public function __invoke(): Response
    {
        $robots = (string) setting('seo.robots', "User-agent: *\nAllow: /");
        $sitemap = route('sitemap');

        if (str_contains($robots, 'Sitemap:')) {
            $robots = preg_replace('/Sitemap:\s*\S+/i', 'Sitemap: '.$sitemap, $robots);
        } else {
            $robots = rtrim($robots)."\n\nSitemap: ".$sitemap;
        }

        if (! str_contains($robots, 'Disallow: /admin')) {
            $robots = str_replace("Allow: /\n", "Allow: /\nDisallow: /admin\nDisallow: /livewire/\n", $robots);
        }

        return response($robots."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
