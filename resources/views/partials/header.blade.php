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

    $phone = setting('site.phone');
    $phoneLink = setting('site.phone_link');
    $email = setting('site.email');
    $whatsappLink = $phoneLink ? 'https://wa.me/'.preg_replace('/\D+/', '', (string) $phoneLink) : null;

    $socials = array_filter([
        ['name' => 'Facebook', 'icon' => 'fa-brands fa-facebook-f', 'url' => setting('site.social_facebook')],
        ['name' => 'Instagram', 'icon' => 'fa-brands fa-instagram', 'url' => setting('site.social_instagram')],
        ['name' => 'TikTok', 'icon' => 'fa-brands fa-tiktok', 'url' => setting('site.social_tiktok')],
    ], fn (array $social) => filled($social['url']));
@endphp

<a class="skip-link" href="#main">Skip to content</a>

<header class="site-header" :class="{ 'is-scrolled': scrolled }">
    <div class="header-topbar">
        <div class="header-shell header-topbar__inner">
            <div class="header-contact">
                @if ($phone)
                    <a class="header-contact__link" href="tel:{{ $phoneLink ?: preg_replace('/\s+/', '', (string) $phone) }}">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>{{ $phone }}</span>
                    </a>
                @endif

                @if ($email)
                    <span class="header-contact__sep" aria-hidden="true"></span>
                    <a class="header-contact__link header-contact__email" href="mailto:{{ $email }}">
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <span>{{ $email }}</span>
                    </a>
                @endif

                @if ($whatsappLink)
                    <x-button href="{{ $whatsappLink }}" variant="secondary" dark size="xs" class="header-whatsapp" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>WhatsApp</span>
                    </x-button>
                @endif
            </div>

            @if ($socials)
                <div class="header-socials">
                    @foreach ($socials as $social)
                        <a class="header-social" href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ setting('site.name') }} on {{ $social['name'] }}">
                            <i class="{{ $social['icon'] }}" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="header-main">
        <div class="header-shell header-main__inner">
            <a href="{{ route('home') }}" class="brand-lockup" aria-label="{{ setting('site.name') }} home">
                <img src="{{ media_url(setting('site.logo')) }}" alt="{{ setting('site.name') }}"  width="140" class="p-4" height="auto" />
            </a>

            <nav class="header-nav" aria-label="Main navigation">
                @foreach ($navItems as $item)
                    <a
                        class="nav-link {{ $isActive($item->url) ? 'is-active' : '' }}"
                        href="{{ str_starts_with($item->url, '#') ? route('home').$item->url : url($item->url) }}"
                        @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif
                        @if ($isActive($item->url)) aria-current="page" @endif
                    >{{ $item->label }}</a>
                @endforeach
            </nav>

            <div class="header-actions">
                <x-button href="{{ route('home') }}#audit" variant="secondary" dark size="sm" class="header-cta" data-track="cta_click" data-track-label="header-audit">
                    Request Audit <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>

                <x-button
                    class="menu-toggle"
                    variant="secondary"
                    dark
                    size="icon"
                    x-on:click="menuOpen = !menuOpen"
                    x-bind:aria-expanded="menuOpen.toString()"
                    aria-controls="mobile-menu"
                    aria-label="Toggle navigation"
                >
                    <span :class="{ 'rotate-45 translate-y-[6px]': menuOpen }"></span>
                    <span :class="{ 'opacity-0': menuOpen }"></span>
                    <span :class="{ '-rotate-45 -translate-y-[6px]': menuOpen }"></span>
                </x-button>
            </div>
        </div>
    </div>

    <div
        id="mobile-menu"
        class="mobile-menu"
        x-cloak
        x-show="menuOpen"
        x-transition.opacity.duration.180ms
        @click.outside="menuOpen = false"
    >
        <nav class="header-shell mobile-nav" aria-label="Mobile navigation">
            <div class="mobile-nav__links">
                @foreach ($navItems as $item)
                    <a
                        class="mobile-nav__link {{ $isActive($item->url) ? 'is-active' : '' }}"
                        href="{{ str_starts_with($item->url, '#') ? route('home').$item->url : url($item->url) }}"
                        @click="menuOpen = false"
                        @if ($item->target === '_blank') target="_blank" rel="noopener noreferrer" @endif
                        @if ($isActive($item->url)) aria-current="page" @endif
                    >
                        <span>{{ $item->label }}</span>
                        <span class="mobile-nav__index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </a>
                @endforeach
            </div>

            <x-button href="{{ route('home') }}#audit" variant="primary" class="header-mobile-cta" x-on:click="menuOpen = false">
                Request a Free Audit <span class="btn__icon btn__icon--down" aria-hidden="true">↓</span>
            </x-button>

            <div class="mobile-nav__contact">
                @if ($phone)
                    <a href="tel:{{ $phoneLink ?: preg_replace('/\s+/', '', (string) $phone) }}">
                        <i class="fa-solid fa-phone" aria-hidden="true"></i>
                        <span>{{ $phone }}</span>
                    </a>
                @endif
                @if ($email)
                    <a href="mailto:{{ $email }}">
                        <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                        <span>{{ $email }}</span>
                    </a>
                @endif
                @if ($whatsappLink)
                    <a href="{{ $whatsappLink }}" target="_blank" rel="noopener noreferrer">
                        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>

            @if ($socials)
                <div class="mobile-nav__socials">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="{{ setting('site.name') }} on {{ $social['name'] }}">
                            <i class="{{ $social['icon'] }}" aria-hidden="true"></i>
                        </a>
                    @endforeach
                </div>
            @endif
        </nav>
    </div>
</header>
