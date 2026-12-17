<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\Media;
use App\Models\Offer;
use App\Models\OfferEnquiry;
use App\Models\Page;
use App\Models\Post;
use App\Support\Analytics\AnalyticsReport;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $statusCounts = Post::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $report = AnalyticsReport::make('7d')->build();

        return view('admin.dashboard', [
            'posts' => [
                'total' => Post::count(),
                'published' => (int) ($statusCounts['published'] ?? 0),
                'draft' => (int) ($statusCounts['draft'] ?? 0),
                'scheduled' => Post::scheduled()->count(),
            ],
            'counts' => [
                'inquiries_new' => Inquiry::new()->count(),
                'inquiries_total' => Inquiry::count(),
                'offers_total' => Offer::count(),
                'offers_live' => Offer::query()->visible()->count(),
                'offer_enquiries_new' => OfferEnquiry::query()->new()->count(),
                'offer_enquiries_total' => OfferEnquiry::count(),
                'pages' => Page::count(),
                'media' => Media::count(),
            ],
            'recentInquiries' => Inquiry::query()->latest()->limit(6)->get(),
            'recentOfferEnquiries' => OfferEnquiry::query()->with('offer')->latest()->limit(5)->get(),
            'recentPosts' => Post::query()->with(['author', 'category'])->latest('updated_at')->limit(5)->get(),
            'report' => $report,
        ]);
    }
}
