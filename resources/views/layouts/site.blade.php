<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @include('partials.seo', ['seo' => $seo ?? null])

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&family=Cormorant+Garamond:wght@500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <script id="wedo-config" type="application/json">{!! json_encode([
        'analyticsEnabled' => (bool) config('wedo.analytics.enabled'),
        'consentRequired' => (bool) config('wedo.analytics.require_consent'),
        'analyticsUrl' => route('analytics.collect'),
    ], JSON_UNESCAPED_SLASHES) !!}</script>

    @include('partials.tracking')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body
    class="bg-paper text-ink antialiased"
    x-data="{ menuOpen: false, scrolled: false }"
    @scroll.window="scrolled = window.scrollY > 24"
>
    @include('partials.header')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.footer')

    @if (setting_bool('popup.enabled', true))
        <livewire:ai-popup />
    @endif

    @include('partials.cookie-banner')

    @livewireScripts
</body>
</html>
