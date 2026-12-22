@if ($offers->isNotEmpty())
    <div class="promo-banner-block">
        <div
            class="promo-banner {{ $offers->count() === 1 ? 'is-static' : '' }}"
            data-promo-banner
            data-interval="6000"
            role="region"
            aria-label="Promotional offers"
        >
            @foreach ($offers as $offer)
                @php
                    $desktopUrl = $offer->promoBannerDesktopUrl();
                    $mobileUrl = $offer->promoBannerMobileUrl();
                    $desktopAlt = $offer->promoBannerDesktopAlt();
                    $mobileAlt = $offer->promoBannerMobileAlt();
                    $isFirst = $loop->first;
                @endphp
                <a
                    href="{{ $offer->url() }}"
                    class="promo-banner__slide {{ $isFirst ? 'is-active' : '' }}"
                    data-promo-slide
                    title="{{ $offer->title }}"
                    aria-label="View offer: {{ $offer->title }}"
                    @if (! $isFirst) aria-hidden="true" tabindex="-1" @endif
                >
                    @if ($desktopUrl && $mobileUrl)
                        <picture data-promo-picture data-desktop-alt="{{ $desktopAlt }}" data-mobile-alt="{{ $mobileAlt }}">
                            <source media="(min-width: 768px)" srcset="{{ $desktopUrl }}" />
                            <img
                                src="{{ $mobileUrl }}"
                                alt="{{ $desktopAlt }}"
                                width="300"
                                height="250"
                                loading="{{ $isFirst ? 'eager' : 'lazy' }}"
                                decoding="async"
                            />
                        </picture>
                    @elseif ($desktopUrl)
                        <img
                            src="{{ $desktopUrl }}"
                            alt="{{ $desktopAlt }}"
                            width="728"
                            height="90"
                            loading="{{ $isFirst ? 'eager' : 'lazy' }}"
                            decoding="async"
                        />
                    @else
                        <img
                            src="{{ $mobileUrl }}"
                            alt="{{ $mobileAlt }}"
                            width="300"
                            height="250"
                            loading="{{ $isFirst ? 'eager' : 'lazy' }}"
                            decoding="async"
                        />
                    @endif
                </a>
            @endforeach
        </div>
    </div>
@endif
