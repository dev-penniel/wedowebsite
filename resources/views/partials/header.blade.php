@php
    $navItems = \App\Models\NavigationItem::forLocation('header');
    $currentPath = '/'.ltrim(request()->path(), '/');

    $isActive = function (?string $url) use ($currentPath) {
        if (blank($url)) {
            return false;
        }

        if (str_starts_with($url, '#')) {
            return $url === '#home' && $currentPath === '/';
        }

        $path = '/'.ltrim(parse_url($url, PHP_URL_PATH) ?: '/', '/');

        return $path === $currentPath || ($path !== '/' && str_starts_with($currentPath, rtrim($path, '/')));
    };
@endphp

<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" :class="{ 'is-scrolled': scrolled }">
    <div class="mx-auto flex max-w-[1440px] items-center justify-between px-5 py-4 md:px-10 xl:px-16">
        <a href="{{ route('home') }}" class="brand-lockup" aria-label="{{ setting('site.name') }} home">
            <img src="{{ media_url(setting('site.logo')) }}" alt="{{ setting('site.name') }}" class="brand-logo" width="150" height="34" />
        </a>

        <nav class="hidden items-center gap-7 xl:flex" aria-label="Main navigation">
            @foreach ($navItems as $item)
                <a
                    class="nav-link {{ $isActive($item->url) ? 'is-active' : '' }}"
                    href="{{ str_starts_with($item->url, '#') ? route('home').$item->url : url($item->url) }}"
                    @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif
                    @if ($isActive($item->url)) aria-current="page" @endif
                >{{ $item->label }}</a>
            @endforeach
        </nav>

        <div class="hidden xl:block">
            <a href="{{ route('home') }}#audit" class="button button-dark" data-track="cta_click" data-track-label="header-audit">
                Request Audit <span aria-hidden="true">↗</span>
            </a>
        </div>

        <button
            class="menu-toggle xl:hidden"
            @click="menuOpen = !menuOpen"
            :aria-expanded="menuOpen.toString()"
            aria-controls="mobile-menu"
            aria-label="Toggle navigation"
            type="button"
        >
            <span :class="{ 'rotate-45 translate-y-[6px]': menuOpen }"></span>
            <span :class="{ 'opacity-0': menuOpen }"></span>
            <span :class="{ '-rotate-45 -translate-y-[6px]': menuOpen }"></span>
        </button>
    </div>

    <div
        id="mobile-menu"
        class="mobile-menu xl:hidden"
        x-cloak
        x-show="menuOpen"
        x-transition.opacity.duration.180ms
        @click.outside="menuOpen = false"
    >
        <nav class="mx-auto flex max-w-[1440px] flex-col px-5 pb-6 md:px-10" aria-label="Mobile navigation">
            @foreach ($navItems as $item)
                <a
                    href="{{ str_starts_with($item->url, '#') ? route('home').$item->url : url($item->url) }}"
                    @click="menuOpen = false"
                    @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif
                >{{ $item->label }}</a>
            @endforeach
            <a href="{{ route('home') }}#audit" class="button button-orange mt-5 justify-center" @click="menuOpen = false">
                Request Audit <span aria-hidden="true">↗</span>
            </a>
        </nav>
    </div>
</header>
