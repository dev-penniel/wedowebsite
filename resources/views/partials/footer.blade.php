@php
    $footerColumns = [
        'Services' => \App\Models\NavigationItem::forLocation('footer_services'),
        'Company' => \App\Models\NavigationItem::forLocation('footer_company'),
    ];
    $socials = [
        'Facebook' => [
            'url' => setting('site.social_facebook'),
            'label' => 'WeDo Creative (@wedo.cr8)',
            'icon' => 'fab fa-facebook-f',
        ],
        'Instagram' => [
            'url' => setting('site.social_instagram'),
            'label' => '@wedo.cr8',
            'icon' => 'fab fa-instagram',
        ],
        'TikTok' => [
            'url' => setting('site.social_tiktok'),
            'label' => '@wedo.cr8',
            'icon' => 'fab fa-tiktok',
        ],
    ];
@endphp

<footer id="contact" class="footer-section bg-ink text-white">
    <div class="mx-auto max-w-[1440px] px-5 pb-8 pt-20 md:px-10 md:pt-24 xl:px-16">
        <div class="footer-top grid gap-12 lg:grid-cols-[1.2fr_.8fr]">
            <div>
                <img src="{{ media_url(setting('site.footer_logo')) }}" alt="{{ setting('site.name') }}" class="footer-brand" width="170" height="40" loading="lazy" />
                <p class="mt-7 max-w-[500px] text-sm leading-7 text-white/60">
                    {{ setting('footer.description') }}
                </p>
                <p class="footer-brand-line mt-6">{{ setting('home.hero_brand_line') }}</p>
            </div>
            <div class="footer-cta">
                <span class="eyebrow eyebrow-light">{{ setting('footer.cta_eyebrow') }}</span>
                <h2 class="mt-5 font-display text-3xl font-semibold tracking-tight md:text-4xl">
                    {{ setting('footer.cta_heading') }}
                </h2>
                <x-button href="{{ setting('footer.cta_url') }}" variant="primary" accent class="mt-7" data-track="cta_click" data-track-label="footer-contact">
                    {{ setting('footer.cta_label') }} <span class="btn__icon" aria-hidden="true">↗</span>
                </x-button>
            </div>
        </div>

        <div class="footer-links mt-20 grid gap-10 border-t border-white/15 pt-10 md:grid-cols-2 xl:grid-cols-[1.2fr_.8fr_1fr]">
            @foreach ($footerColumns as $heading => $links)
                <div class="footer-column">
                    <h3>{{ $heading }}</h3>
                    @foreach ($links as $link)
                        <a href="{{ str_starts_with($link->url, '#') ? route('home').$link->url : url($link->url) }}" @if ($link->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>{{ $link->label }}</a>
                    @endforeach
                </div>
            @endforeach

            <div class="footer-column footer-contact">
                <h3>Contact</h3>
                <a href="{{ setting('site.website') }}">{{ setting('site.website_label') }}</a>
                <a href="mailto:{{ setting('site.email') }}">{{ setting('site.email') }}</a>
                <a href="tel:{{ setting('site.phone_link') }}">{{ setting('site.phone') }}</a>
                <span class="footer-location">{{ setting('site.location') }}</span>

                <div class="footer-social-list">
                    @foreach ($socials as $network => $social)
                        @if ($social['url'])
                            <a href="{{ $social['url'] }}" target="_blank" rel="noopener noreferrer">
                                <span class="footer-social-icon"><i class="{{ $social['icon'] }}" aria-hidden="true"></i></span>
                                <span><small>{{ $network }}</small>{{ $social['label'] }}</span>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div class="footer-bottom mt-16 flex flex-col gap-5 border-t border-white/15 pt-7 text-xs text-white/45 md:flex-row md:items-center md:justify-between">
            <span>{{ setting('site.copyright') }}</span>
            <div class="flex flex-wrap gap-x-7 gap-y-3">
                <a href="{{ route('page.show', 'privacy-policy') }}">Privacy Policy</a>
                <a href="{{ route('page.show', 'terms-and-conditions') }}">Terms &amp; Conditions</a>
                <x-button type="button" variant="ghost" class="footer-cookie-btn" x-on:click="$dispatch('open-cookie-banner')">Cookie Settings</x-button>
            </div>
            <x-button href="{{ route('home') }}#home" variant="ghost" dark class="back-top">BACK TO TOP ↑</x-button>
        </div>
    </div>
</footer>
