<?php

namespace App\Support\Analytics;

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsSession;
use App\Models\AnalyticsVisitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Throwable;

class AnalyticsService
{
    public const VISITOR_COOKIE = 'wedo_vid';

    public const SESSION_COOKIE = 'wedo_sid';

    public const CONSENT_COOKIE = 'wedo_consent';

    public const SESSION_TIMEOUT_MINUTES = 30;

    public function enabled(): bool
    {
        return (bool) config('wedo.analytics.enabled', true);
    }

    public function requiresConsent(): bool
    {
        return (bool) config('wedo.analytics.require_consent', true);
    }

    public function consentGiven(Request $request, array $payload): bool
    {
        return filter_var($payload['consent'] ?? false, FILTER_VALIDATE_BOOLEAN)
            || $request->cookie(self::CONSENT_COOKIE) === 'granted';
    }

    /**
     * Record a page view and return the cookies that should be attached.
     */
    public function pageView(Request $request, array $payload): array
    {
        $path = $this->path($payload['path'] ?? $request->path());
        $referrer = $this->referrer($payload['referrer'] ?? $request->headers->get('referer'));
        [$visitor, $visitorIsNew] = $this->visitor($request, $payload);
        $session = $this->session($request, $visitor, $payload, $path, $referrer);

        $recent = AnalyticsPageView::query()
            ->where('session_id', $session->id)
            ->where('path', $path)
            ->where('viewed_at', '>=', now()->subSeconds(3))
            ->exists();

        if (! $recent) {
            AnalyticsPageView::create([
                'session_id' => $session->id,
                'visitor_id' => $visitor->id,
                'path' => $path,
                'url' => $this->url($path),
                'title' => Str::limit((string) ($payload['title'] ?? ''), 250, ''),
                'referrer' => $referrer,
                'duration' => 0,
                'viewed_at' => now(),
            ]);

            $session->forceFill([
                'page_views_count' => AnalyticsPageView::where('session_id', $session->id)->count(),
                'exit_page' => $path,
                'is_bounce' => AnalyticsPageView::where('session_id', $session->id)->count() <= 1,
            ])->save();
        }

        return $this->cookies($visitor, $session, $visitorIsNew);
    }

    /**
     * Increment dwell time for the current page/session.
     */
    public function heartbeat(Request $request, array $payload): array
    {
        $session = $this->currentSession($request);

        if (! $session) {
            return $this->pageView($request, $payload);
        }

        $seconds = min(120, max(1, (int) ($payload['seconds'] ?? 15)));
        $path = $this->path($payload['path'] ?? $request->path());

        $view = AnalyticsPageView::query()
            ->where('session_id', $session->id)
            ->where('path', $path)
            ->latest('viewed_at')
            ->first();

        if ($view) {
            $view->increment('duration', $seconds);
        }

        $duration = (int) $session->duration + $seconds;

        $session->forceFill([
            'duration' => $duration,
            'last_activity_at' => now(),
            'is_engaged' => $duration >= 30 || $session->page_views_count > 2,
        ])->save();

        return $this->cookies($session->visitor, $session);
    }

    public function event(Request $request, array $payload): void
    {
        $session = $this->currentSession($request);

        AnalyticsEvent::create([
            'session_id' => $session?->id,
            'visitor_id' => $session?->visitor_id,
            'name' => Str::limit((string) ($payload['name'] ?? 'event'), 80, ''),
            'path' => $this->path($payload['path'] ?? $request->path()),
            'metadata' => is_array($payload['metadata'] ?? null)
                ? collect($payload['metadata'])->take(20)->all()
                : null,
            'occurred_at' => now(),
        ]);

        if ($session) {
            $session->forceFill([
                'is_engaged' => true,
                'last_activity_at' => now(),
            ])->save();
        }
    }

    protected function visitor(Request $request, array $payload): array
    {
        $uuid = $request->cookie(self::VISITOR_COOKIE);
        $visitor = $uuid ? AnalyticsVisitor::where('uuid', $uuid)->first() : null;
        $isNew = false;
        $ua = UserAgentParser::parse($request->userAgent());

        if (! $visitor) {
            $isNew = true;
            $visitor = AnalyticsVisitor::create([
                'uuid' => (string) Str::uuid(),
                'is_returning' => false,
                'country' => $this->country($request),
                'country_code' => $this->countryCode($request),
                'timezone' => Str::limit((string) ($payload['timezone'] ?? ''), 60, ''),
                'device_type' => $ua['device_type'],
                'browser' => $ua['browser'],
                'os' => $ua['os'],
                'language' => Str::limit((string) ($payload['language'] ?? ''), 10, ''),
                'first_seen_at' => now(),
                'last_seen_at' => now(),
            ]);
        } else {
            $visitor->forceFill([
                'is_returning' => true,
                'country' => $visitor->country ?: $this->country($request),
                'country_code' => $visitor->country_code ?: $this->countryCode($request),
                'device_type' => $ua['device_type'],
                'browser' => $ua['browser'],
                'os' => $ua['os'],
                'last_seen_at' => now(),
            ])->save();
        }

        return [$visitor, $isNew];
    }

    protected function session(Request $request, AnalyticsVisitor $visitor, array $payload, string $path, ?string $referrer): AnalyticsSession
    {
        $token = $request->cookie(self::SESSION_COOKIE);

        if ($token) {
            $session = AnalyticsSession::query()
                ->where('token', $token)
                ->where('visitor_id', $visitor->id)
                ->where('last_activity_at', '>=', now()->subMinutes(self::SESSION_TIMEOUT_MINUTES))
                ->first();

            if ($session) {
                $session->forceFill([
                    'last_activity_at' => now(),
                    'exit_page' => $path,
                ])->save();

                return $session;
            }
        }

        $source = $this->source($referrer, $payload);
        $ua = UserAgentParser::parse($request->userAgent());

        return AnalyticsSession::create([
            'visitor_id' => $visitor->id,
            'token' => Str::random(40),
            'started_at' => now(),
            'last_activity_at' => now(),
            'landing_page' => $path,
            'exit_page' => $path,
            'referrer' => $referrer,
            'referrer_domain' => $referrer ? parse_url($referrer, PHP_URL_HOST) : null,
            'source' => $source['source'],
            'medium' => $source['medium'],
            'campaign' => $source['campaign'],
            'term' => $source['term'],
            'content' => $source['content'],
            'device_type' => $ua['device_type'],
            'browser' => $ua['browser'],
            'os' => $ua['os'],
            'country' => $visitor->country,
            'country_code' => $visitor->country_code,
            'consent' => true,
        ]);
    }

    protected function currentSession(Request $request): ?AnalyticsSession
    {
        $token = $request->cookie(self::SESSION_COOKIE);

        if (! $token) {
            return null;
        }

        return AnalyticsSession::query()
            ->where('token', $token)
            ->where('last_activity_at', '>=', now()->subMinutes(self::SESSION_TIMEOUT_MINUTES))
            ->first();
    }

    protected function cookies(AnalyticsVisitor $visitor, AnalyticsSession $session, ?bool $visitorIsNew = null): array
    {
        $cookies = [];

        if ($visitorIsNew !== false) {
            $cookies[] = cookie(self::VISITOR_COOKIE, $visitor->uuid, 60 * 24 * 365, '/', null, request()->isSecure(), true, false, 'lax');
        }

        $cookies[] = cookie(self::SESSION_COOKIE, $session->token, self::SESSION_TIMEOUT_MINUTES, '/', null, request()->isSecure(), true, false, 'lax');

        return $cookies;
    }

    protected function source(?string $referrer, array $payload): array
    {
        $utm = fn (string $key) => Str::limit((string) ($payload[$key] ?? ''), 150, '');

        $source = $utm('utm_source');
        $medium = $utm('utm_medium');

        if ($source === '' && $referrer) {
            $host = parse_url($referrer, PHP_URL_HOST) ?: '';
            $host = preg_replace('/^www\./', '', $host);
            $source = $host ?: 'direct';

            $medium = match (true) {
                (bool) preg_match('/google|bing|yahoo|duckduckgo/i', $host) => 'organic',
                (bool) preg_match('/facebook|instagram|linkedin|tiktok|x\.com|twitter/i', $host) => 'social',
                default => 'referral',
            };

            if (str_contains($host, parse_url((string) config('app.url'), PHP_URL_HOST) ?: '--')) {
                $source = 'direct';
                $medium = '(none)';
            }
        }

        if ($source === '') {
            $source = 'direct';
            $medium = '(none)';
        }

        return [
            'source' => $source,
            'medium' => $medium !== '' ? $medium : 'referral',
            'campaign' => $utm('utm_campaign'),
            'term' => $utm('utm_term'),
            'content' => $utm('utm_content'),
        ];
    }

    protected function path(?string $value): string
    {
        $value = (string) $value;
        $path = parse_url($value, PHP_URL_PATH) ?: '/';
        $path = '/'.ltrim($path, '/');

        return Str::limit($path, 250, '');
    }

    protected function url(string $path): string
    {
        try {
            return url($path);
        } catch (Throwable) {
            return $path;
        }
    }

    protected function referrer(?string $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Str::limit($value, 1500, '');
    }

    protected function country(Request $request): ?string
    {
        $code = $this->countryCode($request);

        if (! $code) {
            return null;
        }

        try {
            $name = \Locale::getDisplayRegion('-'.$code, 'en');
        } catch (\Throwable) {
            $name = null;
        }

        return $name && $name !== $code ? $name : $code;
    }

    protected function countryCode(Request $request): ?string
    {
        $code = strtoupper((string) ($request->headers->get('CF-IPCountry') ?: $request->headers->get('X-Vercel-IP-Country') ?: ''));

        return preg_match('/^[A-Z]{2}$/', $code) && $code !== 'XX' ? $code : null;
    }
}
