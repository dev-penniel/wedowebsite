<?php

namespace App\Http\Controllers;

use App\Support\Seo\SeoData;
use Illuminate\View\View;

class HostingController extends Controller
{
    public function __invoke(): View
    {
        $seo = new SeoData(
            'Web Hosting '.setting('seo.title_suffix'),
            'Web hosting from WeDo Collective is coming soon. Register your interest and be among the first to host with us.',
            route('hosting')
        );

        return view('hosting', ['seo' => $seo]);
    }
}
