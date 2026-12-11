<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Support\Seo\SeoData;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $insights = Post::query()
            ->visible()
            ->with(['author', 'category'])
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('home', [
            'seo' => SeoData::forHome(),
            'insights' => $insights,
        ]);
    }
}
