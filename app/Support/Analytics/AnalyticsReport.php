<?php

namespace App\Support\Analytics;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsSession;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class AnalyticsReport
{
    public function __construct(
        protected CarbonInterface $from,
        protected CarbonInterface $to,
        protected string $granularity = 'day',
    ) {}

    public static function make(?string $range = '30d', ?string $granularity = null, ?string $from = null, ?string $to = null): static
    {
        $range = $range ?: '30d';

        [$start, $end] = match ($range) {
            'today' => [now()->startOfDay(), now()->endOfDay()],
            '7d' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            '30d' => [now()->subDays(29)->startOfDay(), now()->endOfDay()],
            '90d' => [now()->subDays(89)->startOfDay(), now()->endOfDay()],
            '12m' => [now()->subMonths(11)->startOfMonth(), now()->endOfDay()],
            'custom' => [
                $from ? Carbon::parse($from)->startOfDay() : now()->subDays(29)->startOfDay(),
                $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay(),
            ],
            default => [now()->subDays(29)->startOfDay(), now()->endOfDay()],
        };

        if ($start->greaterThan($end)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        $granularity ??= match (true) {
            $start->diffInDays($end) > 120 => 'month',
            $start->diffInDays($end) > 60 => 'week',
            default => 'day',
        };

        return new static($start, $end, $granularity);
    }

    public function build(): array
    {
        $sessions = AnalyticsSession::query()
            ->with('visitor')
            ->whereBetween('started_at', [$this->from, $this->to])
            ->get();

        $views = AnalyticsPageView::query()
            ->whereBetween('viewed_at', [$this->from, $this->to])
            ->get(['id', 'session_id', 'visitor_id', 'path', 'title', 'duration', 'viewed_at']);

        $events = AnalyticsEvent::query()
            ->whereBetween('occurred_at', [$this->from, $this->to])
            ->get(['id', 'session_id', 'name', 'path', 'occurred_at']);

        $metrics = $this->metrics($sessions, $views->count(), $events);
        $previous = $this->previousMetrics();

        return [
            'from' => $this->from,
            'to' => $this->to,
            'granularity' => $this->granularity,
            'metrics' => $metrics,
            'previous' => $previous,
            'changes' => $this->changes($metrics, $previous),
            'series' => $this->series($sessions, $views),
            'top_pages' => $this->topPages($views),
            'landing_pages' => $this->groupSessions($sessions, 'landing_page', 8),
            'exit_pages' => $this->groupSessions($sessions, 'exit_page', 8),
            'sources' => $this->sources($sessions),
            'referrers' => $this->referrers($sessions),
            'devices' => $this->distribution($sessions, 'device_type'),
            'browsers' => $this->distribution($sessions, 'browser'),
            'operating_systems' => $this->distribution($sessions, 'os'),
            'countries' => $this->countries($sessions),
            'events' => $events->groupBy('name')->map(fn (Collection $group, string $name) => [
                'name' => $name,
                'count' => $group->count(),
            ])->sortByDesc('count')->values()->take(10)->all(),
            'recent_sessions' => $this->recentSessions(),
            'has_data' => $sessions->isNotEmpty() || $views->isNotEmpty(),
        ];
    }

    protected function metrics(Collection $sessions, int $viewCount, Collection $events): array
    {
        $sessionCount = $sessions->count();
        $visitors = $sessions->pluck('visitor_id')->unique()->count();
        $avgDuration = $sessionCount > 0 ? (int) round($sessions->avg('duration')) : 0;
        $bounces = $sessions->where('is_bounce', true)->count();

        return [
            'visitors' => $visitors,
            'sessions' => $sessionCount,
            'page_views' => $viewCount,
            'avg_duration' => $avgDuration,
            'bounce_rate' => $sessionCount > 0 ? round($bounces / $sessionCount * 100, 1) : 0.0,
            'pages_per_session' => $sessionCount > 0 ? round($viewCount / $sessionCount, 2) : 0.0,
            'new_visitors' => $sessions->where('visitor.is_returning', false)->count(),
            'returning_visitors' => $sessions->where('visitor.is_returning', true)->count(),
            'engaged_sessions' => $sessions->where('is_engaged', true)->count(),
            'form_submissions' => $events->where('name', 'form_submit')->count(),
        ];
    }

    protected function previousMetrics(): array
    {
        $seconds = $this->from->diffInSeconds($this->to);
        $previousTo = $this->from->copy()->subSecond();
        $previousFrom = $previousTo->copy()->subSeconds($seconds);

        $sessions = AnalyticsSession::query()->with('visitor')->whereBetween('started_at', [$previousFrom, $previousTo])->get();
        $views = AnalyticsPageView::query()->whereBetween('viewed_at', [$previousFrom, $previousTo])->count();
        $events = AnalyticsEvent::query()->whereBetween('occurred_at', [$previousFrom, $previousTo])->get(['name']);

        return $this->metrics($sessions, $views, $events);
    }

    protected function changes(array $current, array $previous): array
    {
        $changes = [];

        foreach ($current as $key => $value) {
            $old = (float) ($previous[$key] ?? 0);
            $new = (float) $value;
            $changes[$key] = $old > 0 ? round((($new - $old) / $old) * 100, 1) : ($new > 0 ? 100.0 : 0.0);
        }

        return $changes;
    }

    protected function series(Collection $sessions, Collection $views): array
    {
        $buckets = $this->buckets();

        $empty = array_fill_keys(array_keys($buckets), 0);
        $viewSeries = $empty;
        $sessionSeries = $empty;
        $visitorSets = array_fill_keys(array_keys($buckets), []);

        foreach ($views as $view) {
            $key = $this->bucketKey($view->viewed_at);
            if (array_key_exists($key, $viewSeries)) {
                $viewSeries[$key]++;
            }
        }

        foreach ($sessions as $session) {
            $key = $this->bucketKey($session->started_at);
            if (array_key_exists($key, $sessionSeries)) {
                $sessionSeries[$key]++;
                $visitorSets[$key][$session->visitor_id] = true;
            }
        }

        return [
            'labels' => array_values($buckets),
            'page_views' => array_values($viewSeries),
            'sessions' => array_values($sessionSeries),
            'visitors' => array_map(fn ($set) => count($set), array_values($visitorSets)),
        ];
    }

    protected function buckets(): array
    {
        $buckets = [];
        $cursor = $this->from->copy()->startOfDay();

        while ($cursor->lessThanOrEqualTo($this->to)) {
            $key = $this->bucketKey($cursor);
            $buckets[$key] = match ($this->granularity) {
                'month' => $cursor->format('M Y'),
                'week' => 'Week of '.$cursor->copy()->startOfWeek()->format('d M'),
                default => $cursor->format('d M'),
            };

            $cursor = match ($this->granularity) {
                'month' => $cursor->addMonth()->startOfMonth(),
                'week' => $cursor->addWeek(),
                default => $cursor->addDay(),
            };
        }

        return $buckets;
    }

    protected function bucketKey(CarbonInterface $date): string
    {
        $carbon = Carbon::instance($date);

        return match ($this->granularity) {
            'month' => $carbon->format('Y-m'),
            'week' => $carbon->startOfWeek()->format('Y-m-d'),
            default => $carbon->format('Y-m-d'),
        };
    }

    protected function topPages(Collection $views): array
    {
        return $views->groupBy('path')->map(function (Collection $group, string $path) {
            return [
                'path' => $path,
                'title' => $group->pluck('title')->filter()->first() ?: $path,
                'views' => $group->count(),
                'visitors' => $group->pluck('visitor_id')->unique()->count(),
                'avg_duration' => (int) round($group->avg('duration')),
                'bounce' => false,
            ];
        })->sortByDesc('views')->values()->take(10)->all();
    }

    protected function groupSessions(Collection $sessions, string $column, int $limit): array
    {
        return $sessions->groupBy(fn ($session) => $session->{$column} ?: 'Unknown')
            ->map(fn (Collection $group, string $label) => ['label' => $label, 'count' => $group->count()])
            ->sortByDesc('count')->values()->take($limit)->all();
    }

    protected function sources(Collection $sessions): array
    {
        return $sessions->groupBy(fn ($session) => ($session->source ?: 'direct').' / '.($session->medium ?: '(none)'))
            ->map(fn (Collection $group, string $label) => [
                'label' => $label,
                'source' => $group->first()->source ?: 'direct',
                'medium' => $group->first()->medium ?: '(none)',
                'count' => $group->count(),
            ])
            ->sortByDesc('count')->values()->take(10)->all();
    }

    protected function referrers(Collection $sessions): array
    {
        return $sessions->filter(fn ($session) => filled($session->referrer_domain))
            ->groupBy('referrer_domain')
            ->map(fn (Collection $group, string $domain) => ['label' => $domain, 'count' => $group->count()])
            ->sortByDesc('count')->values()->take(10)->all();
    }

    protected function distribution(Collection $sessions, string $column): array
    {
        $total = max(1, $sessions->count());

        return $sessions->groupBy(fn ($session) => $session->{$column} ?: 'Unknown')
            ->map(fn (Collection $group, string $label) => [
                'label' => $label,
                'count' => $group->count(),
                'percent' => round($group->count() / $total * 100, 1),
            ])
            ->sortByDesc('count')->values()->all();
    }

    protected function countries(Collection $sessions): array
    {
        $total = max(1, $sessions->count());

        return $sessions->groupBy(fn ($session) => $session->country ?: 'Unknown')
            ->map(fn (Collection $group, string $label) => [
                'label' => $label,
                'code' => $group->first()->country_code,
                'count' => $group->count(),
                'percent' => round($group->count() / $total * 100, 1),
            ])
            ->sortByDesc('count')->values()->all();
    }

    protected function recentSessions(): array
    {
        return AnalyticsSession::query()
            ->with('visitor')
            ->latest('started_at')
            ->limit(8)
            ->get()
            ->map(fn (AnalyticsSession $session) => [
                'id' => $session->id,
                'country' => $session->country ?: 'Unknown',
                'device' => $session->device_type ?: 'unknown',
                'browser' => $session->browser ?: 'Unknown',
                'landing_page' => $session->landing_page,
                'pages' => $session->page_views_count,
                'duration' => $session->duration,
                'started_at' => $session->started_at,
                'is_returning' => $session->visitor?->is_returning,
            ])
            ->all();
    }
}
