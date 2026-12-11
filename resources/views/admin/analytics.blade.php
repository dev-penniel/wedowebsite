@extends('layouts.admin')

@section('title', 'Analytics')
@section('heading', 'Analytics')
@section('subheading', 'First-party, privacy-conscious audience measurement.')

@section('content')
    @php
        $metrics = $report['metrics'];
        $changes = $report['changes'];
        $durationLabel = function (int $seconds) {
            if ($seconds < 60) {
                return $seconds.'s';
            }
            return floor($seconds / 60).'m '.($seconds % 60).'s';
        };
        $delta = fn ($key) => (float) ($changes[$key] ?? 0);
        $changeClass = fn ($key, $invert = false) => ($delta($key) * ($invert ? -1 : 1)) >= 0 ? 'text-emerald-700' : 'text-red-600';
    @endphp

    <form method="get" action="{{ route('admin.analytics') }}" class="admin-card flex flex-wrap items-end gap-3 p-4">
        <div>
            <label class="a-label" for="range">Date range</label>
            <select id="range" name="range" class="a-input">
                @foreach (['today' => 'Today', '7d' => 'Last 7 days', '30d' => 'Last 30 days', '90d' => 'Last 90 days', '12m' => 'Last 12 months', 'custom' => 'Custom'] as $value => $label)
                    <option value="{{ $value }}" @selected($range === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="a-label" for="granularity">Group by</label>
            <select id="granularity" name="granularity" class="a-input">
                @foreach (['day' => 'Day', 'week' => 'Week', 'month' => 'Month'] as $value => $label)
                    <option value="{{ $value }}" @selected($granularity === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="a-label" for="from">From</label>
            <input id="from" type="date" name="from" value="{{ request('from', $report['from']->format('Y-m-d')) }}" class="a-input" />
        </div>
        <div>
            <label class="a-label" for="to">To</label>
            <input id="to" type="date" name="to" value="{{ request('to', $report['to']->format('Y-m-d')) }}" class="a-input" />
        </div>
        <button type="submit" class="a-btn a-btn-primary"><i class="fa-solid fa-filter"></i> Apply</button>
        <div class="ml-auto text-[11px] text-muted">
            {{ $report['from']->format('j M Y') }} – {{ $report['to']->format('j M Y') }}
        </div>
    </form>

    @if (! $report['has_data'])
        <div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            No analytics data in this period yet. Tracking starts after a visitor accepts analytics cookies.
        </div>
    @endif

    <div class="mt-5 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['visitors', 'Unique visitors', number_format($metrics['visitors'])],
            ['sessions', 'Sessions', number_format($metrics['sessions'])],
            ['page_views', 'Page views', number_format($metrics['page_views'])],
            ['avg_duration', 'Avg. session duration', $durationLabel((int) $metrics['avg_duration'])],
        ] as [$key, $label, $value])
            <div class="admin-card admin-stat">
                <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">{{ $label }}</div>
                <div class="mt-2 font-display text-3xl font-semibold">{{ $value }}</div>
                <div class="mt-2 text-[11px] {{ $changeClass($key) }}">
                    {{ $delta($key) >= 0 ? '↑' : '↓' }} {{ abs($delta($key)) }}% vs previous period
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="admin-card p-4">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Bounce rate</div>
            <div class="mt-1 font-display text-2xl font-semibold">{{ $metrics['bounce_rate'] }}%</div>
            <div class="text-[11px] text-muted">{{ number_format($metrics['engaged_sessions']) }} engaged sessions</div>
        </div>
        <div class="admin-card p-4">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Pages per session</div>
            <div class="mt-1 font-display text-2xl font-semibold">{{ $metrics['pages_per_session'] }}</div>
            <div class="text-[11px] text-muted">Avg. pages viewed</div>
        </div>
        <div class="admin-card p-4">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">New / returning</div>
            <div class="mt-1 font-display text-2xl font-semibold">{{ number_format($metrics['new_visitors']) }} / {{ number_format($metrics['returning_visitors']) }}</div>
            <div class="text-[11px] text-muted">Visitor mix in period</div>
        </div>
        <div class="admin-card p-4">
            <div class="text-[10px] font-bold uppercase tracking-[.14em] text-muted">Form submissions</div>
            <div class="mt-1 font-display text-2xl font-semibold">{{ number_format($metrics['form_submissions']) }}</div>
            <div class="text-[11px] text-muted">Tracked enquiry submits</div>
        </div>
    </div>

    <div class="admin-card mt-5 p-5">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-display text-base font-semibold">Audience trend</h2>
                <p class="text-[11px] text-muted">Visitors, sessions and page views over time.</p>
            </div>
        </div>
        <div class="chart-box mt-4" data-chart="analytics-trend"><canvas></canvas></div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        <div class="admin-card p-5">
            <h2 class="font-display text-base font-semibold">Devices</h2>
            <div class="chart-box chart-box-sm mt-3" data-chart="analytics-devices"><canvas></canvas></div>
            <div class="mt-3 space-y-1 text-[11px] text-muted">
                @foreach ($report['devices'] as $row)
                    <div class="flex justify-between"><span class="capitalize">{{ $row['label'] }}</span><span>{{ $row['percent'] }}%</span></div>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-5">
            <h2 class="font-display text-base font-semibold">Browsers</h2>
            <div class="chart-box chart-box-sm mt-3" data-chart="analytics-browsers"><canvas></canvas></div>
            <div class="mt-3 space-y-1 text-[11px] text-muted">
                @foreach (array_slice($report['browsers'], 0, 5) as $row)
                    <div class="flex justify-between"><span>{{ $row['label'] }}</span><span>{{ $row['count'] }}</span></div>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-5">
            <h2 class="font-display text-base font-semibold">Operating systems</h2>
            <div class="chart-box chart-box-sm mt-3" data-chart="analytics-os"><canvas></canvas></div>
            <div class="mt-3 space-y-1 text-[11px] text-muted">
                @foreach (array_slice($report['operating_systems'], 0, 5) as $row)
                    <div class="flex justify-between"><span>{{ $row['label'] }}</span><span>{{ $row['count'] }}</span></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4">
                <h2 class="font-display text-base font-semibold">Top pages</h2>
                <p class="text-[11px] text-muted">Most viewed pages in this period.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="a-table">
                    <thead><tr><th>Page</th><th>Views</th><th>Visitors</th><th>Avg. time</th></tr></thead>
                    <tbody>
                        @forelse ($report['top_pages'] as $page)
                            <tr>
                                <td>
                                    <div class="font-semibold">{{ \Illuminate\Support\Str::limit($page['title'], 46) }}</div>
                                    <div class="text-[11px] text-muted">{{ $page['path'] }}</div>
                                </td>
                                <td>{{ number_format($page['views']) }}</td>
                                <td>{{ number_format($page['visitors']) }}</td>
                                <td>{{ $durationLabel((int) $page['avg_duration']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-8 text-center text-muted">No page views yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4">
                <h2 class="font-display text-base font-semibold">Traffic sources</h2>
                <p class="text-[11px] text-muted">Source / medium for sessions started.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="a-table">
                    <thead><tr><th>Source</th><th>Medium</th><th>Sessions</th></tr></thead>
                    <tbody>
                        @forelse ($report['sources'] as $source)
                            <tr>
                                <td class="font-semibold">{{ $source['source'] }}</td>
                                <td class="text-muted">{{ $source['medium'] }}</td>
                                <td>{{ number_format($source['count']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="py-8 text-center text-muted">No source data yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4"><h2 class="font-display text-base font-semibold">Landing pages</h2></div>
            <div class="p-5">
                @forelse ($report['landing_pages'] as $row)
                    <div class="flex items-center justify-between border-b border-black/5 py-2 text-xs last:border-0">
                        <span class="truncate pr-3 text-muted">{{ $row['label'] }}</span>
                        <span class="font-semibold">{{ $row['count'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-muted">No sessions yet.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4"><h2 class="font-display text-base font-semibold">Exit pages</h2></div>
            <div class="p-5">
                @forelse ($report['exit_pages'] as $row)
                    <div class="flex items-center justify-between border-b border-black/5 py-2 text-xs last:border-0">
                        <span class="truncate pr-3 text-muted">{{ $row['label'] }}</span>
                        <span class="font-semibold">{{ $row['count'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-muted">No sessions yet.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4"><h2 class="font-display text-base font-semibold">Countries</h2></div>
            <div class="p-5">
                @forelse (array_slice($report['countries'], 0, 8) as $row)
                    <div class="flex items-center justify-between border-b border-black/5 py-2 text-xs last:border-0">
                        <span class="text-muted">{{ $row['label'] }}</span>
                        <span class="font-semibold">{{ $row['count'] }} <span class="font-normal text-muted">({{ $row['percent'] }}%)</span></span>
                    </div>
                @empty
                    <p class="text-xs text-muted">Country data requires a CDN geo header.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-2">
        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4"><h2 class="font-display text-base font-semibold">Referrers</h2></div>
            <div class="p-5">
                @forelse ($report['referrers'] as $row)
                    <div class="flex items-center justify-between border-b border-black/5 py-2 text-xs last:border-0">
                        <span class="truncate pr-3 text-muted">{{ $row['label'] }}</span>
                        <span class="font-semibold">{{ $row['count'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-muted">No external referrers recorded.</p>
                @endforelse
            </div>
        </div>

        <div class="admin-card">
            <div class="border-b border-black/5 px-5 py-4"><h2 class="font-display text-base font-semibold">Events</h2></div>
            <div class="p-5">
                @forelse ($report['events'] as $event)
                    <div class="flex items-center justify-between border-b border-black/5 py-2 text-xs last:border-0">
                        <span class="text-muted">{{ $event['name'] }}</span>
                        <span class="font-semibold">{{ $event['count'] }}</span>
                    </div>
                @empty
                    <p class="text-xs text-muted">No custom events recorded.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="admin-card mt-5">
        <div class="border-b border-black/5 px-5 py-4">
            <h2 class="font-display text-base font-semibold">Recent sessions</h2>
            <p class="text-[11px] text-muted">Latest visitor activity. No personal information is stored.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="a-table">
                <thead><tr><th>Started</th><th>Country</th><th>Device</th><th>Browser</th><th>Landing page</th><th>Pages</th><th>Duration</th><th>Visitor</th></tr></thead>
                <tbody>
                    @forelse ($report['recent_sessions'] as $session)
                        <tr>
                            <td class="whitespace-nowrap text-muted">{{ $session['started_at']?->format('j M, H:i') }}</td>
                            <td>{{ $session['country'] }}</td>
                            <td class="capitalize">{{ $session['device'] }}</td>
                            <td>{{ $session['browser'] }}</td>
                            <td class="max-w-[220px] truncate">{{ $session['landing_page'] }}</td>
                            <td>{{ $session['pages'] }}</td>
                            <td>{{ $durationLabel((int) $session['duration']) }}</td>
                            <td>{{ $session['is_returning'] ? 'Returning' : 'New' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center text-muted">No sessions yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const render = (selector, options) => {
                const el = document.querySelector(selector);
                if (el && window.WedoCharts) window.WedoCharts.render(el, options);
            };

            const palette = ['#fb5c18', '#11110f', '#77766f', '#d8b7a2', '#c6c3b9', '#8a5a3b'];

            render('[data-chart="analytics-trend"]', {
                type: 'line',
                labels: @json($report['series']['labels']),
                datasets: [
                    { label: 'Visitors', data: @json($report['series']['visitors']) },
                    { label: 'Sessions', data: @json($report['series']['sessions']) },
                    { label: 'Page views', data: @json($report['series']['page_views']) },
                ],
            });

            render('[data-chart="analytics-devices"]', {
                type: 'doughnut',
                doughnut: true,
                labels: @json(collect($report['devices'])->pluck('label')),
                datasets: [{
                    data: @json(collect($report['devices'])->pluck('count')),
                    backgroundColor: palette,
                    borderWidth: 0,
                    fill: false,
                }],
            });

            render('[data-chart="analytics-browsers"]', {
                type: 'doughnut',
                doughnut: true,
                labels: @json(collect($report['browsers'])->pluck('label')),
                datasets: [{
                    data: @json(collect($report['browsers'])->pluck('count')),
                    backgroundColor: palette,
                    borderWidth: 0,
                    fill: false,
                }],
            });

            render('[data-chart="analytics-os"]', {
                type: 'doughnut',
                doughnut: true,
                labels: @json(collect($report['operating_systems'])->pluck('label')),
                datasets: [{
                    data: @json(collect($report['operating_systems'])->pluck('count')),
                    backgroundColor: palette,
                    borderWidth: 0,
                    fill: false,
                }],
            });
        });
    </script>
@endpush
