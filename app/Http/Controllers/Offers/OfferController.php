<?php

namespace App\Http\Controllers\Offers;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\OfferCategory;
use App\Services\PostContent;
use App\Support\Seo\SeoData;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q'));

        $query = Offer::query()->visible()->with('category');
        $query->search($search);

        $activeCategory = null;
        $categorySlug = trim((string) $request->query('category'));

        if ($categorySlug !== '') {
            $activeCategory = OfferCategory::query()
                ->active()
                ->where('slug', $categorySlug)
                ->first();

            if ($activeCategory) {
                $query->where('offer_category_id', $activeCategory->id);
            }
        }

        $offers = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(max(1, (int) setting('offers.per_page', 9)))
            ->withQueryString();

        $seo = SeoData::forOffersIndex($search);

        if ($search !== '') {
            $seo->robots = 'noindex,follow';
        }

        $categories = OfferCategory::query()
            ->active()
            ->whereHas('offers', fn ($query) => $query->visible())
            ->orderBy('name')
            ->get();

        return view('offers.index', [
            'seo' => $seo,
            'offers' => $offers,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'search' => $search,
        ]);
    }

    public function show(Offer $offer): View
    {
        abort_unless($offer->isLive(), 404);

        $offer->load('category');

        $related = Offer::query()
            ->visible()
            ->with('category')
            ->whereKeyNot($offer->getKey())
            ->when(
                $offer->offer_category_id,
                fn ($query) => $query->where('offer_category_id', $offer->offer_category_id)
            )
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $extra = Offer::query()
                ->visible()
                ->with('category')
                ->whereKeyNot($offer->getKey())
                ->whereNotIn('id', $related->pluck('id'))
                ->orderByDesc('published_at')
                ->limit(3 - $related->count())
                ->get();

            $related = $related->concat($extra)->values();
        }

        return view('offers.show', [
            'seo' => SeoData::forOffer($offer),
            'offer' => $offer,
            'html' => PostContent::toHtml($offer->body),
            'termsHtml' => PostContent::toHtml($offer->terms_conditions ?? ''),
            'related' => $related,
        ]);
    }
}
