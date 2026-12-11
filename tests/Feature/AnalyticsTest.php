<?php

use App\Models\AnalyticsEvent;
use App\Models\AnalyticsPageView;
use App\Models\AnalyticsSession;
use App\Models\AnalyticsVisitor;
use App\Models\Redirect;
use App\Support\Analytics\AnalyticsReport;
use App\Support\Analytics\AnalyticsService;
use Illuminate\Support\Str;

test('analytics is not recorded without consent', function () {
    $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 Safari/537.36')
        ->postJson('/analytics/collect', [
            'type' => 'pageview',
            'path' => '/journal',
        ])
        ->assertNoContent();

    expect(AnalyticsVisitor::count())->toBe(0)
        ->and(AnalyticsSession::count())->toBe(0);
});

test('a consented pageview records a visitor, session and pageview', function () {
    $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 Safari/537.36')
        ->postJson('/analytics/collect', [
            'type' => 'pageview',
            'path' => '/journal/why-ai-search-is-rewriting-organic-growth',
            'title' => 'Why AI search is rewriting organic growth',
            'referrer' => 'https://www.google.com/',
            'consent' => true,
        ])
        ->assertNoContent();

    $visitor = AnalyticsVisitor::sole();
    $session = AnalyticsSession::sole();

    expect($visitor->uuid)->not->toBeEmpty()
        ->and($visitor->browser)->toBe('Chrome')
        ->and($session->landing_page)->toBe('/journal/why-ai-search-is-rewriting-organic-growth')
        ->and($session->source)->toBe('google.com')
        ->and($session->medium)->toBe('organic')
        ->and($session->is_bounce)->toBeTrue()
        ->and(AnalyticsPageView::count())->toBe(1);
});

test('bots are ignored', function () {
    $this->withHeader('User-Agent', 'Googlebot/2.1 (+http://www.google.com/bot.html)')
        ->postJson('/analytics/collect', [
            'type' => 'pageview',
            'path' => '/',
            'consent' => true,
        ])
        ->assertNoContent();

    expect(AnalyticsVisitor::count())->toBe(0);
});

test('heartbeats add dwell time to the current session', function () {
    $this->withHeader('User-Agent', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/605.1.15')
        ->postJson('/analytics/collect', [
            'type' => 'pageview',
            'path' => '/hosting',
            'consent' => true,
        ])->assertNoContent();

    $session = AnalyticsSession::sole();

    $this->withCredentials()
        ->withCookie(AnalyticsService::SESSION_COOKIE, $session->token)
        ->withHeader('User-Agent', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) Safari/605.1.15')
        ->postJson('/analytics/collect', [
            'type' => 'heartbeat',
            'path' => '/hosting',
            'seconds' => 45,
            'consent' => true,
        ])->assertNoContent();

    expect($session->fresh()->duration)->toBe(45)
        ->and(AnalyticsPageView::sole()->duration)->toBe(45);
});

test('custom events are stored against the session', function () {
    $this->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 Safari/537.36')
        ->postJson('/analytics/collect', [
            'type' => 'pageview',
            'path' => '/',
            'consent' => true,
        ]);

    $session = AnalyticsSession::sole();

    $this->withCredentials()
        ->withCookie(AnalyticsService::SESSION_COOKIE, $session->token)
        ->withHeader('User-Agent', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/120 Safari/537.36')
        ->postJson('/analytics/collect', [
            'type' => 'event',
            'name' => 'cta_click',
            'path' => '/',
            'metadata' => ['label' => 'hero-audit'],
            'consent' => true,
        ])->assertNoContent();

    $event = AnalyticsEvent::sole();

    expect($event->name)->toBe('cta_click')
        ->and($event->session_id)->toBe($session->id)
        ->and($event->metadata['label'])->toBe('hero-audit');
});

test('the analytics report summarises sessions, traffic and pages', function () {
    $visitor = AnalyticsVisitor::create([
        'uuid' => (string) Str::uuid(),
        'is_returning' => false,
        'country' => 'South Africa',
        'country_code' => 'ZA',
        'device_type' => 'mobile',
        'browser' => 'Chrome',
        'os' => 'Android',
        'first_seen_at' => now()->subHour(),
        'last_seen_at' => now(),
    ]);

    $session = AnalyticsSession::create([
        'visitor_id' => $visitor->id,
        'token' => Str::random(40),
        'started_at' => now()->subMinutes(20),
        'last_activity_at' => now(),
        'duration' => 90,
        'page_views_count' => 2,
        'is_bounce' => false,
        'is_engaged' => true,
        'landing_page' => '/',
        'exit_page' => '/journal',
        'referrer' => 'https://www.google.com/',
        'referrer_domain' => 'www.google.com',
        'source' => 'google',
        'medium' => 'organic',
        'device_type' => 'mobile',
        'browser' => 'Chrome',
        'os' => 'Android',
        'country' => 'South Africa',
        'country_code' => 'ZA',
        'consent' => true,
    ]);

    foreach (['/' => 40, '/journal' => 50] as $path => $duration) {
        AnalyticsPageView::create([
            'session_id' => $session->id,
            'visitor_id' => $visitor->id,
            'path' => $path,
            'url' => url($path),
            'title' => $path,
            'duration' => $duration,
            'viewed_at' => now()->subMinutes(10),
        ]);
    }

    AnalyticsEvent::create([
        'session_id' => $session->id,
        'visitor_id' => $visitor->id,
        'name' => 'form_submit',
        'path' => '/',
        'occurred_at' => now(),
    ]);

    $report = AnalyticsReport::make('30d')->build();

    expect($report['has_data'])->toBeTrue()
        ->and($report['metrics']['visitors'])->toBe(1)
        ->and($report['metrics']['sessions'])->toBe(1)
        ->and($report['metrics']['page_views'])->toBe(2)
        ->and($report['metrics']['form_submissions'])->toBe(1)
        ->and($report['top_pages'][0]['path'])->toBe('/')
        ->and($report['sources'][0]['source'])->toBe('google')
        ->and($report['countries'][0]['label'])->toBe('South Africa');
});

test('an administrator can view the analytics dashboard', function () {
    $this->actingAs(adminUser())->get('/admin/analytics')->assertOk()->assertSee('Analytics');
});

test('database redirects are applied and counted', function () {
    $redirect = Redirect::create([
        'from_path' => '/old-offer',
        'to_path' => '/hosting',
        'status_code' => 301,
        'is_active' => true,
    ]);

    $this->get('/old-offer')
        ->assertStatus(301)
        ->assertRedirect('/hosting');

    expect($redirect->fresh()->hits)->toBe(1);
});

test('inactive redirects are ignored', function () {
    Redirect::create([
        'from_path' => '/old-offer',
        'to_path' => '/hosting',
        'status_code' => 301,
        'is_active' => false,
    ]);

    $this->get('/old-offer')->assertNotFound();
});
