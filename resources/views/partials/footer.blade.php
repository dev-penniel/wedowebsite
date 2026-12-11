@php
    $footerColumns = [
        'Services' => \App\Models\NavigationItem::forLocation('footer_services'),
        'Academy' => \App\Models\NavigationItem::forLocation('footer_academy'),
        'Company' => \App\Models\NavigationItem::forLocation('footer_company'),
    ];
    $socials = [
        'Facebook' => setting('site.social_facebook'),
        'Instagram' => setting('site.social_instagram'),
        'TikTok' => setting('site.social_tiktok'),
        'LinkedIn' => setting('site.social_linkedin'),
    ];
    $socialIcons = [
        'Facebook' => 'fab fa-facebook-f',
        'Instagram' => 'fab fa-instagram',
        'TikTok' => 'fab fa-tiktok',
        'LinkedIn' => 'fab fa-linkedin-in',
    ];
@endphp

<footer id="contact" class="footer-section bg-ink text-white">
    <div class="mx-auto max-w-[1440px] px-5 pb-8 pt-20 md:px-10 md:pt-24 xl:px-16">
        <div class="footer-top grid gap-12 lg:grid-cols-[1.2fr_.8fr]">
            <div>
                <img src="{{ media_url(setting('site.footer_logo')) }}" alt="{{ setting('site.name') }}" class="footer-brand" width="170" height="40" loading="lazy" />
                <p class="max-w-[460px] text-sm leading-7 text-white/55">
                    {{ setting('footer.description') }}
                </p>
            </div>
            <div class="footer-cta">
                <span class="eyebrow eyebrow-light">{{ setting('footer.cta_eyebrow') }}</span>
                <h2 class="mt-5 font-display text-3xl font-semibold tracking-tight md:text-4xl">
                    {{ setting('footer.cta_heading') }}
                </h2>
                <a href="{{ setting('footer.cta_url') }}" class="button button-orange mt-7" data-track="cta_click" data-track-label="footer-strategy-call">
                    {{ setting('footer.cta_label') }} <span>↗</span>
                </a>
            </div>
        </div>

        <div class="footer-links mt-20 grid gap-10 border-t border-white/15 pt-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($footerColumns as $heading => $links)
                <div class="footer-column">
                    <h3>{{ $heading }}</h3>
                    @foreach ($links as $link)
                        <a href="{{ str_starts_with($link->url, '#') ? route('home').$link->url : url($link->url) }}" @if ($link->target === '_blank') target="_blank" rel="noopener noreferrer" @endif>{{ $link->label }}</a>
                    @endforeach
                </div>
            @endforeach

            <div class="footer-column">
                <h3>Contact</h3>
                <a href="mailto:{{ setting('site.email') }}">{{ setting('site.email') }}</a>
                <a href="tel:{{ setting('site.phone_link') }}">{{ setting('site.phone') }}</a>
                <span class="footer-location">{{ setting('site.location') }}</span>

                <div class="footer-socials">
                    @foreach ($socials as $network => $url)
                        @if ($url)
                            <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $network }}">
                                <i class="{{ $socialIcons[$network] }}" aria-hidden="true"></i>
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
                <button type="button" class="footer-cookie-btn" @click="$dispatch('open-cookie-banner')">Cookie Settings</button>
            </div>
            <a href="{{ route('home') }}#home" class="back-top">BACK TO TOP ↑</a>
        </div>
    </div>
</footer>
