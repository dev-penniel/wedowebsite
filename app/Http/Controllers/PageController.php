<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Support\Seo\SeoData;
use Illuminate\View\View;

class PageController extends Controller
{
    public function show(Page $page): View
    {
        abort_unless($page->is_published, 404);

        if ($page->is_home) {
            return app(HomeController::class)();
        }

        return view('pages.show', [
            'page' => $page,
            'seo' => SeoData::forPage($page),
            'html' => \Illuminate\Support\Str::markdown($page->body ?? '', [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
        ]);
    }
}
