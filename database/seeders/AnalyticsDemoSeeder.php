<?php

namespace Database\Seeders;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsSession;
use App\Models\AnalyticsVisitor;
use App\Models\Post;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AnalyticsDemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        AnalyticsEvent::query()->delete();
        AnalyticsPageView::query()->delete();
        AnalyticsSession::query()->delete();
        AnalyticsVisitor::query()->delete();

        $postPaths = Post::query()
            ->visible()
            ->pluck('slug')
            ->map(fn (string $slug) => '/journal/'.$slug)
            ->all();

        $landingPages = array_values(array_filter(array_merge(
            ['/', '/', '/', '/journal', '/journal', '/hosting', '/privacy-policy'],
            $postPaths
        )));

        $contentPages = array_values(array_filter(array_merge(
            ['/', '/journal', '/hosting', '/privacy-policy', '/terms-and-conditions'],
            $postPaths
        )));

        $sources = [
            ['source' => 'google', 'medium' => 'organic', 'referrer' => 'https://www.google.com/'],
            ['source' => 'google', 'medium' => 'organic', 'referrer' => 'https://www.google.co.za/'],
            ['source' => 'direct', 'medium' => '(none)', 'referrer' => null],
            ['source' => 'direct', 'medium' => '(none)', 'referrer' => null],
            ['source' => 'direct', 'medium' => '(none)', 'referrer' => null],
            ['source' => 'instagram', 'medium' => 'social', 'referrer' => 'https://www.instagram.com/'],
            ['source' => 'facebook', 'medium' => 'social', 'referrer' => 'https://www.facebook.com/'],
            ['source' => 'linkedin', 'medium' => 'social', 'referrer' => 'https://www.linkedin.com/'],
            ['source' => 'newsletter', 'medium' => 'email', 'referrer' => null],
            ['source' => 'bing', 'medium' => 'organic', 'referrer' => 'https://www.bing.com/'],
        ];

        $devices = [
            ['mobile', 'Chrome', 'Android'],
            ['mobile', 'Chrome', 'Android'],
            ['mobile', 'Safari', 'iOS'],
            ['mobile', 'Samsung Internet', 'Android'],
            ['desktop', 'Chrome', 'Windows'],
            ['desktop', 'Safari', 'macOS'],
            ['desktop', 'Edge', 'Windows'],
            ['tablet', 'Safari', 'iPadOS'],
        ];

        $countries = [
            ['South Africa', 'ZA', 'en-ZA'],
            ['South Africa', 'ZA', 'en-ZA'],
            ['South Africa', 'ZA', 'en-ZA'],
            ['United States', 'US', 'en-US'],
            ['United Kingdom', 'GB', 'en-GB'],
            ['Australia', 'AU', 'en-AU'],
            ['Germany', 'DE', 'de-DE'],
            ['United Arab Emirates', 'AE', 'en-AE'],
            ['Kenya', 'KE', 'en-KE'],
            ['Netherlands', 'NL', 'nl-NL'],
        ];

        $visitors = [];

        for ($day = 89; $day >= 0; $day--) {
            $date = CarbonImmutable::now()->subDays($day);

            // Add a small number of new visitors most days so the audience grows.
            for ($i = 0, $new = random_int(1, 4); $i < $new; $i++) {
                $visitors[] = $this->visitor($date, $devices, $countries);
            }

            $weekend = $date->isWeekend();
            $growth = (int) round(4 + ((89 - $day) / 89) * 8);
            $sessions = $weekend ? random_int(5, 11) : random_int($growth, $growth + 8);

            for ($s = 0; $s < $sessions; $s++) {
                $visitor = $visitors[array_rand($visitors)];

                if (! $visitor->is_returning) {
                    $visitor->forceFill(['is_returning' => true, 'last_seen_at' => $date])->save();
                }

                $start = $this->startTime($date, $day);

                $this->session($visitor, $start, $landingPages, $contentPages, $sources, $devices);
            }
        }
    }

    /**
     * @param  array<int, array{0:string,1:string,2:string}>  $devices
     * @param  array<int, array{0:string,1:string,2:string}>  $countries
     */
    protected function visitor(CarbonImmutable $date, array $devices, array $countries): AnalyticsVisitor
    {
        [$device, $browser, $os] = $devices[array_rand($devices)];
        [$country, $code, $language] = $countries[array_rand($countries)];

        return AnalyticsVisitor::create([
            'uuid' => (string) Str::uuid(),
            'is_returning' => false,
            'country' => $country,
            'country_code' => $code,
            'timezone' => 'Africa/Johannesburg',
            'device_type' => $device,
            'browser' => $browser,
            'os' => $os,
            'language' => $language,
            'first_seen_at' => $date->setTime(random_int(6, 21), random_int(0, 59)),
            'last_seen_at' => $date->setTime(random_int(6, 21), random_int(0, 59)),
        ]);
    }

    protected function startTime(CarbonImmutable $date, int $daysAgo): CarbonImmutable
    {
        $start = $date->setTime(random_int(6, 21), random_int(0, 59), random_int(0, 59));

        if ($daysAgo === 0 && $start->isFuture()) {
            $start = CarbonImmutable::now()->subMinutes(random_int(10, 300));
        }

        return $start;
    }

    /**
     * @param  array<int, string>  $landingPages
     * @param  array<int, string>  $contentPages
     * @param  array<int, array{source:string,medium:string,referrer:?string}>  $sources
     * @param  array<int, array{0:string,1:string,2:string}>  $devices
     */
    protected function session(
        AnalyticsVisitor $visitor,
        CarbonImmutable $start,
        array $landingPages,
        array $contentPages,
        array $sources,
        array $devices
    ): void {
        $source = $sources[array_rand($sources)];
        [$device, $browser, $os] = $devices[array_rand($devices)];
        $landing = $landingPages[array_rand($landingPages)];

        $views = match (random_int(1, 10)) {
            1, 2, 3, 4 => 1,
            5, 6 => 2,
            7, 8 => 3,
            9 => 4,
            default => random_int(5, 7),
        };

        $paths = [$landing];

        for ($i = 1; $i < $views; $i++) {
            $paths[] = $contentPages[array_rand($contentPages)];
        }

        $duration = 0;
        $viewedAt = $start;
        $viewsToCreate = [];

        foreach ($paths as $index => $path) {
            $seconds = random_int(12, 150);
            $duration += $seconds;

            $viewsToCreate[] = [
                'path' => $path,
                'duration' => $seconds,
                'viewed_at' => $index === 0 ? $start : $viewedAt->addSeconds($seconds + random_int(2, 20)),
            ];

            $viewedAt = $viewsToCreate[$index]['viewed_at'];
        }

        $session = AnalyticsSession::create([
            'visitor_id' => $visitor->id,
            'token' => Str::random(40),
            'started_at' => $start,
            'last_activity_at' => $viewedAt,
            'ended_at' => $viewedAt,
            'duration' => $duration,
            'page_views_count' => count($paths),
            'is_bounce' => count($paths) === 1,
            'is_engaged' => $duration >= 30 || count($paths) > 2,
            'landing_page' => $landing,
            'exit_page' => end($paths) ?: $landing,
            'referrer' => $source['referrer'],
            'referrer_domain' => $source['referrer'] ? parse_url($source['referrer'], PHP_URL_HOST) : null,
            'source' => $source['source'],
            'medium' => $source['medium'],
            'campaign' => null,
            'term' => null,
            'content' => null,
            'device_type' => $device,
            'browser' => $browser,
            'os' => $os,
            'country' => $visitor->country,
            'country_code' => $visitor->country_code,
            'consent' => true,
        ]);

        foreach ($viewsToCreate as $view) {
            AnalyticsPageView::create([
                'session_id' => $session->id,
                'visitor_id' => $visitor->id,
                'path' => $view['path'],
                'url' => url($view['path']),
                'title' => $this->title($view['path']),
                'referrer' => $source['referrer'],
                'duration' => $view['duration'],
                'viewed_at' => $view['viewed_at'],
            ]);
        }

        if (random_int(1, 100) <= 22) {
            $name = random_int(1, 100) <= 70 ? 'cta_click' : (random_int(1, 100) <= 55 ? 'form_submit' : 'journal_read');

            AnalyticsEvent::create([
                'session_id' => $session->id,
                'visitor_id' => $visitor->id,
                'name' => $name,
                'path' => end($paths) ?: $landing,
                'metadata' => $name === 'cta_click' ? ['label' => 'hero-audit'] : null,
                'occurred_at' => $viewedAt,
            ]);
        }
    }

    protected function title(string $path): string
    {
        if ($path === '/') {
            return 'WeDo Collective — Performance Marketing Engineered for Growth';
        }

        if ($path === '/journal') {
            return 'Insights & Growth Notes — WeDo Collective';
        }

        if ($path === '/hosting') {
            return 'Web Hosting — WeDo Collective';
        }

        $slug = basename($path);

        return Str::headline(str_replace('-', ' ', $slug)).' — WeDo Collective';
    }
}
