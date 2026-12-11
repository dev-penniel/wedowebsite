<?php

namespace App\Http\Controllers;

use App\Support\Analytics\AnalyticsService;
use App\Support\Analytics\UserAgentParser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class AnalyticsController extends Controller
{
    public function collect(Request $request, AnalyticsService $analytics): Response
    {
        if (! $analytics->enabled()) {
            return response()->noContent();
        }

        $parser = UserAgentParser::parse($request->userAgent());

        if ($parser['is_bot']) {
            return response()->noContent();
        }

        $payload = $request->validate([
            'type' => ['nullable', 'string', 'in:pageview,heartbeat,event'],
            'path' => ['nullable', 'string', 'max:2048'],
            'title' => ['nullable', 'string', 'max:255'],
            'referrer' => ['nullable', 'string', 'max:2048'],
            'seconds' => ['nullable', 'integer', 'min:1', 'max:120'],
            'name' => ['nullable', 'string', 'max:80'],
            'metadata' => ['nullable', 'array'],
            'consent' => ['nullable', 'boolean'],
            'language' => ['nullable', 'string', 'max:12'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'utm_source' => ['nullable', 'string', 'max:150'],
            'utm_medium' => ['nullable', 'string', 'max:150'],
            'utm_campaign' => ['nullable', 'string', 'max:150'],
            'utm_term' => ['nullable', 'string', 'max:150'],
            'utm_content' => ['nullable', 'string', 'max:150'],
        ]);

        if ($analytics->requiresConsent() && ! $analytics->consentGiven($request, $payload)) {
            return response()->noContent();
        }

        $cookies = match ($payload['type'] ?? 'pageview') {
            'heartbeat' => $analytics->heartbeat($request, $payload),
            'event' => tap([], fn () => $analytics->event($request, $payload)),
            default => $analytics->pageView($request, $payload),
        };

        $response = response()->noContent();

        foreach ($cookies as $cookie) {
            $response->withCookie($cookie);
        }

        return $response;
    }
}
