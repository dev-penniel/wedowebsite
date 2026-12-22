<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Page;
use App\Models\Post;
use App\Models\QaCategory;
use App\Models\Question;
use App\Models\Tag;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('wedo.sitemap', now()->addHour(), function () {
            $urls = [];

            $urls[] = $this->entry(route('home'), now(), '1.0', 'weekly');
            $urls[] = $this->entry(route('services'), now(), '0.9', 'monthly');
            $urls[] = $this->entry(route('hosting'), Page::where('slug', 'hosting')->value('updated_at') ?? now(), '0.6', 'monthly');
            $urls[] = $this->entry(route('blog.index'), Post::visible()->max('updated_at') ?? now(), '0.9', 'daily');
            $urls[] = $this->entry(route('offers.index'), Offer::query()->visible()->max('updated_at') ?? now(), '0.8', 'daily');
            $urls[] = $this->entry(route('qa.index'), Question::query()->visible()->max('updated_at') ?? now(), '0.85', 'weekly');

            Question::query()
                ->visible()
                ->orderByDesc('published_at')
                ->get()
                ->each(function (Question $question) use (&$urls) {
                    $urls[] = $this->entry(
                        $question->url(),
                        $question->updated_at,
                        '0.75',
                        'monthly'
                    );
                });

            QaCategory::query()
                ->active()
                ->orderBy('sort_order')
                ->get()
                ->each(function (QaCategory $category) use (&$urls) {
                    $last = $category->questions()->visible()->max('updated_at') ?? $category->updated_at;
                    $urls[] = $this->entry($category->url(), $last, '0.65', 'weekly');
                });

            Offer::query()
                ->visible()
                ->orderByDesc('published_at')
                ->get()
                ->each(function (Offer $offer) use (&$urls) {
                    $urls[] = $this->entry(
                        $offer->url(),
                        $offer->updated_at,
                        '0.7',
                        'weekly',
                        $offer->bannerImageUrl() ?? $offer->featuredImageUrl(),
                        $offer->title
                    );
                });

            Page::query()
                ->published()
                ->where('show_in_sitemap', true)
                ->where('is_home', false)
                ->orderBy('sort_order')
                ->get()
                ->each(function (Page $page) use (&$urls) {
                    $urls[] = $this->entry(route('page.show', $page->slug), $page->updated_at, '0.7', 'monthly');
                });

            Category::query()->active()->get()->each(function (Category $category) use (&$urls) {
                $last = $category->posts()->visible()->max('updated_at') ?? $category->updated_at;
                $urls[] = $this->entry(route('blog.category', $category->slug), $last, '0.6', 'weekly');
            });

            Tag::query()->get()->each(function (Tag $tag) use (&$urls) {
                $last = $tag->posts()->visible()->max('posts.updated_at') ?? $tag->updated_at;
                $urls[] = $this->entry(route('blog.tag', $tag->slug), $last, '0.4', 'monthly');
            });

            Post::query()
                ->visible()
                ->where('show_in_sitemap', true)
                ->orderByDesc('published_at')
                ->get()
                ->each(function (Post $post) use (&$urls) {
                    $urls[] = $this->entry(
                        $post->url(),
                        $post->updated_at,
                        '0.8',
                        'monthly',
                        $post->featuredImageUrl(),
                        $post->title
                    );
                });

            $body = collect($urls)->implode('');

            return '<?xml version="1.0" encoding="UTF-8"?>'."\n"
                .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'
                .$body
                .'</urlset>';
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    protected function entry(string $url, mixed $lastmod = null, string $priority = '0.5', string $changefreq = 'monthly', ?string $image = null, ?string $imageTitle = null): string
    {
        $lastmod = $lastmod ? \Illuminate\Support\Carbon::parse($lastmod) : now();

        $xml = '<url><loc>'.e($url).'</loc>'
            .'<lastmod>'.$lastmod->toAtomString().'</lastmod>'
            .'<changefreq>'.$changefreq.'</changefreq>'
            .'<priority>'.$priority.'</priority>';

        if ($image) {
            $xml .= '<image:image><image:loc>'.e($image).'</image:loc>'
                .($imageTitle ? '<image:title>'.e($imageTitle).'</image:title>' : '')
                .'</image:image>';
        }

        return $xml.'</url>';
    }
}
