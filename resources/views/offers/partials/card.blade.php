<article class="offer-card" data-reveal>
    <a href="{{ $offer->url() }}" class="offer-card__media" aria-hidden="true" tabindex="-1">
        @if ($offer->cardImageUrl())
            <img src="{{ $offer->cardImageUrl() }}" alt="{{ $offer->featured_image_alt ?: $offer->title }}" loading="lazy" />
        @else
            <div class="offer-card__placeholder"><i class="fa-solid fa-tags"></i></div>
        @endif
        @if ($offer->expires_at)
            <span class="offer-card__expiry">Ends {{ $offer->expires_at->format('j M Y') }}</span>
        @endif
    </a>
    <div class="offer-card__body">
        <span class="post-tag">{{ $offer->category?->name ?? 'Offer' }}</span>
        <h2 class="offer-card__title"><a href="{{ $offer->url() }}">{{ $offer->title }}</a></h2>
        <p class="offer-card__excerpt">{{ \Illuminate\Support\Str::limit($offer->excerptText(), 150) }}</p>
        <div class="offer-card__foot">
            <div class="offer-card__validity">
                @if ($offer->expires_at)
                    <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Valid until {{ $offer->expires_at->format('j M Y') }}</span>
                @elseif ($offer->starts_at)
                    <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> From {{ $offer->starts_at->format('j M Y') }}</span>
                @else
                    <span><i class="fa-solid fa-bolt" aria-hidden="true"></i> Limited-time offer</span>
                @endif
            </div>
            <x-button href="{{ $offer->url() }}" variant="primary" size="xs">
                Learn More <span class="btn__icon" aria-hidden="true">&rarr;</span>
            </x-button>
        </div>
    </div>
</article>
