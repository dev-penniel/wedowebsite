@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('subheading', 'A live view of content, leads and audience performance.')

@section('content')
    @php
        $metrics = $report['metrics'];
        $changes = $report['changes'];
        $duration = function (int $seconds) {
            return $seconds >= 60 ? floor($seconds / 60).'m '.($seconds % 60).'s' : $seconds.'s';
        };
        $delta = fn ($key) => (float) ($changes[$key] ?? 0);
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-xs text-muted">Last 7 days · {{ $report['from']->format('j M') }} – {{ $report['to']->format('j M Y') }}</div>
        <div class="flex gap-2">
            <a href="{{ route('admin.posts.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New article</a>
            <a href="{{ route('admin.analytics') }}" class="a-btn a-btn-ghost"><i class="fa-solid fa-chart-line"></i> Full analytics</a>
        </div>
    </div>

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="admin-card admin-stat">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Visitors</div>
            <div class="mt-2 font-display text-3xl font-semibold">{{ number_format($metrics['visitors']) }}</div>
            <div class="mt-2 text-[11px] {{ $delta('visitors') >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                {{ $delta('visitors') >= 0 ? '↑' : '↓' }} {{ abs($delta('visitors')) }}% vs previous
            </div>
        </div>
        <div class="admin-card admin-stat">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Page views</div>
            <div class="mt-2 font-display text-3xl font-semibold">{{ number_format($metrics['page_views']) }}</div>
            <div class="mt-2 text-[11px] {{ $delta('page_views') >= 0 ? 'text-emerald-700' : 'text-red-600' }}">
                {{ $delta('page_views') >= 0 ? '↑' : '↓' }} {{ abs($delta('page_views')) }}% vs previous
            </div>
        </div>
        <div class="admin-card admin-stat">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Avg. session</div>
            <div class="mt-2 font-display text-3xl font-semibold">{{ $duration((int) $metrics['avg_duration']) }}</div>
            <div class="mt-2 text-[11px] text-muted">{{ $metrics['pages_per_session'] }} pages / session</div>
        </div>
        <div class="admin-card admin-stat">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Bounce rate</div>
            <div class="mt-2 font-display text-3xl font-semibold">{{ $metrics['bounce_rate'] }}%</div>
            <div class="mt-2 text-[11px] text-muted">{{ number_format($metrics['sessions']) }} sessions</div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.7fr_1fr]">
        <div class="admin-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-display text-base font-semibold">Audience trend</h2>
                    <p class="text-[11px] text-muted">Page views and sessions, last 7 days.</p>
                </div>
            </div>
            <div class="chart-box mt-4" data-chart="dashboard-trend">
                <canvas></canvas>
            </div>
        </div>

        <div class="admin-card p-5">
            <h2 class="font-display text-base font-semibold">Content health</h2>
            <p class="text-[11px] text-muted">Journal articles by state.</p>
            <div class="mt-5 space-y-3">
                @foreach (['Published' => $posts['published'], 'Scheduled' => $posts['scheduled'], 'Drafts' => $posts['draft']] as $label => $count)
                    <div class="flex items-center justify-between border-b border-black/5 pb-2 text-sm">
                        <span>{{ $label }}</span>
                        <span class="font-semibold">{{ number_format($count) }}</span>
                    </div>
                @endforeach
                <div class="flex items-center justify-between pt-1 text-sm">
                    <span class="text-muted">Total articles</span>
                    <span class="font-semibold">{{ number_format($posts['total']) }}</span>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-3 gap-2 border-t border-black/5 pt-5 text-center">
                <a href="{{ route('admin.inquiries.index') }}" class="block">
                    <div class="font-display text-2xl font-semibold">{{ $counts['inquiries_new'] }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-muted">New leads</div>
                </a>
                <a href="{{ route('admin.pages.index') }}" class="block">
                    <div class="font-display text-2xl font-semibold">{{ $counts['pages'] }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-muted">Pages</div>
                </a>
                <a href="{{ route('admin.media.index') }}" class="block">
                    <div class="font-display text-2xl font-semibold">{{ $counts['media'] }}</div>
                    <div class="text-[10px] uppercase tracking-wider text-muted">Media</div>
                </a>
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        <div class="admin-card">
            <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
                <h2 class="font-display text-base font-semibold">Recent enquiries</h2>
                <a href="{{ route('admin.inquiries.index') }}" class="text-[11px] font-semibold text-orange">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="a-table">
                    <thead>
                        <tr><th>Name</th><th>Type</th><th>Received</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInquiries as $inquiry)
                            <tr>
                                <td>
                                    <div class="font-semibold">{{ $inquiry->name() }}</div>
                                    <div class="text-[11px] text-muted">{{ $inquiry->email }}</div>
                                </td>
                                <td><span class="a-badge {{ $inquiry->typeClasses() }}">{{ $inquiry->typeLabel() }}</span></td>
                                <td class="text-muted">{{ $inquiry->created_at?->diffForHumans() }}</td>
                                <td class="text-right"><a href="{{ route('admin.inquiries.show', $inquiry) }}" class="a-btn a-btn-ghost a-btn-sm">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-muted">No enquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
                <h2 class="font-display text-base font-semibold">Recently edited</h2>
                <a href="{{ route('admin.posts.index') }}" class="text-[11px] font-semibold text-orange">All articles</a>
            </div>
            <div class="overflow-x-auto">
                <table class="a-table">
                    <thead>
                        <tr><th>Title</th><th>Status</th><th>Updated</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($recentPosts as $post)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold hover:text-orange">{{ \Illuminate\Support\Str::limit($post->title, 52) }}</a>
                                    <div class="text-[11px] text-muted">{{ $post->author?->name }}</div>
                                </td>
                                <td><span class="a-badge {{ $post->statusClasses() }}">{{ $post->statusLabel() }}</span></td>
                                <td class="text-muted">{{ $post->updated_at?->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-muted">No articles yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if (auth()->user()->isAdministrator())
        <div class="mt-5 grid gap-5 xl:grid-cols-[1fr_1fr]">
            <div class="admin-card p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-display text-base font-semibold">Promotions &amp; Offers</h2>
                        <p class="text-[11px] text-muted">Public offers and their automatic status.</p>
                    </div>
                    <a href="{{ route('admin.offers.create') }}" class="a-btn a-btn-primary a-btn-sm"><i class="fa-solid fa-plus"></i> New offer</a>
                </div>
                <div class="mt-5 grid grid-cols-2 gap-3 border-t border-black/5 pt-5 text-center">
                    <a href="{{ route('admin.offers.index', ['status' => 'active']) }}" class="block border border-black/10 p-4">
                        <div class="font-display text-2xl font-semibold">{{ $counts['offers_live'] }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-muted">Live offers</div>
                    </a>
                    <a href="{{ route('admin.offers.index') }}" class="block border border-black/10 p-4">
                        <div class="font-display text-2xl font-semibold">{{ $counts['offers_total'] }}</div>
                        <div class="text-[10px] uppercase tracking-wider text-muted">Total offers</div>
                    </a>
                </div>
                <p class="mt-4 text-[11px] text-muted">Offers automatically move between Scheduled, Active and Expired from their start and expiry dates.</p>
            </div>

            <div class="admin-card">
                <div class="flex items-center justify-between border-b border-black/5 px-5 py-4">
                    <h2 class="font-display text-base font-semibold">Recent offer enquiries</h2>
                    <a href="{{ route('admin.offer-enquiries.index') }}" class="text-[11px] font-semibold text-orange">View all ({{ $counts['offer_enquiries_new'] }} new)</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="a-table">
                        <thead>
                            <tr><th>Contact</th><th>Offer</th><th>Status</th><th>Received</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recentOfferEnquiries as $enquiry)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.offer-enquiries.show', $enquiry) }}" class="font-semibold hover:text-orange">{{ $enquiry->name() }}</a>
                                        <div class="text-[11px] text-muted">{{ $enquiry->email }}</div>
                                    </td>
                                    <td class="text-muted">{{ \Illuminate\Support\Str::limit($enquiry->offer?->title ?? 'Unavailable', 34) }}</td>
                                    <td><span class="a-badge {{ $enquiry->statusClasses() }}">{{ $enquiry->statusLabel() }}</span></td>
                                    <td class="whitespace-nowrap text-muted">{{ $enquiry->created_at?->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-muted">No offer enquiries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.querySelector('[data-chart="dashboard-trend"]');
            if (el && window.WedoCharts) {
                window.WedoCharts.render(el, {
                    type: 'line',
                    labels: @json($report['series']['labels']),
                    datasets: [
                        { label: 'Page views', data: @json($report['series']['page_views']) },
                        { label: 'Sessions', data: @json($report['series']['sessions']) },
                    ],
                });
            }
        });
    </script>
@endpush
