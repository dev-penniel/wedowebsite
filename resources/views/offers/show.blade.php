@extends('layouts.site')

@section('content')
    <section class="journal-hero offers-hero offer-detail-hero">
        <div class="journal-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <nav class="offer-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('offers.index') }}">Offers</a>
                @if ($offer->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('offers.index', ['category' => $offer->category->slug]) }}">{{ $offer->category->name }}</a>
                @endif
            </nav>

            <h1 class="journal-title mt-7">{{ $offer->title }}</h1>

            @if ($offer->short_description)
                <p class="journal-subtitle">{{ $offer->short_description }}</p>
            @endif

            <div class="offer-hero-meta">
                @if ($offer->category)
                    <span class="offer-hero-chip"><i class="fa-solid fa-tag" aria-hidden="true"></i> {{ $offer->category->name }}</span>
                @endif
                <span class="offer-hero-chip"><i class="fa-regular fa-calendar" aria-hidden="true"></i> {{ $offer->validityText() }}</span>
                <span class="offer-hero-chip offer-hero-chip--live"><span class="offer-live-dot" aria-hidden="true"></span> Offer active</span>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <x-button href="#offer-enquiry" variant="primary" accent>
                    Enquire about this offer <span class="btn__icon btn__icon--down" aria-hidden="true">&darr;</span>
                </x-button>
                <x-button href="{{ route('offers.index') }}" variant="secondary" dark>All offers</x-button>
            </div>
        </div>
    </section>

    @php($bannerUrl = $offer->bannerImageUrl() ?? $offer->featuredImageUrl())
    @if ($bannerUrl)
        <figure class="offer-banner">
            <img src="{{ $bannerUrl }}" alt="{{ $offer->banner_image_alt ?: $offer->featured_image_alt ?: $offer->title }}" width="1120" height="560" />
        </figure>
    @endif

    <section class="section-pad offers-detail-section">
        <div class="mx-auto max-w-[1280px] px-5 md:px-10 xl:px-16">
            <div class="offer-detail-layout">
                <article class="offer-detail-main">
                    @if ($offer->supportingImageUrl())
                        <figure class="offer-supporting">
                            <img src="{{ $offer->supportingImageUrl() }}" alt="{{ $offer->supporting_image_alt ?: $offer->title }}" loading="lazy" />
                        </figure>
                    @endif

                    <div class="prose-wedo offer-prose">{!! $html !!}</div>

                    @if ($termsHtml !== '')
                        <section class="offer-terms" aria-labelledby="offer-terms-heading">
                            <div class="journal-sidebar-title">The fine print</div>
                            <h2 id="offer-terms-heading" class="mt-3 font-display text-2xl font-semibold tracking-tight">Terms &amp; conditions</h2>
                            <div class="prose-wedo offer-terms__body mt-4">{!! $termsHtml !!}</div>
                        </section>
                    @endif

                    <section id="offer-enquiry" class="offer-enquiry-section">
                        <livewire:offer-enquiry-form :offer="$offer" />
                    </section>
                </article>

                <aside class="offer-detail-aside">
                    <div class="offer-summary-card">
                        <div class="journal-sidebar-title">Offer summary</div>
                        <dl class="offer-summary-list">
                            <div>
                                <dt>Status</dt>
                                <dd><span class="offer-summary-status">Active</span></dd>
                            </div>
                            @if ($offer->category)
                                <div>
                                    <dt>Category</dt>
                                    <dd>{{ $offer->category->name }}</dd>
                                </div>
                            @endif
                            <div>
                                <dt>Starts</dt>
                                <dd>{{ $offer->starts_at?->format('j F Y') ?? 'Available now' }}</dd>
                            </div>
                            <div>
                                <dt>Expires</dt>
                                <dd>{{ $offer->expires_at?->format('j F Y') ?? 'While stocks last' }}</dd>
                            </div>
                        </dl>
                        <x-button href="#offer-enquiry" variant="primary" block class="mt-5">
                            Enquire now <span class="btn__icon" aria-hidden="true">&rarr;</span>
                        </x-button>
                        <p class="mt-3 text-[11px] leading-5 text-muted">Send an enquiry and our team will get back to you with the next steps.</p>
                    </div>

                    <div class="offer-summary-card">
                        <div class="journal-sidebar-title">Need help?</div>
                        <p class="mt-3 text-xs leading-6 text-muted">Not sure if this offer fits your business? Request a free audit and we will point you in the right direction.</p>
                        <x-button href="{{ route('home') }}#audit" variant="secondary" block size="sm" class="mt-4">Request a free audit</x-button>
                    </div>
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-20 border-t border-line pt-14">
                    <div class="flex flex-wrap items-end justify-between gap-5">
                        <div>
                            <div class="eyebrow"><span class="eyebrow-dot"></span> MORE OFFERS</div>
                            <h2 class="section-title mt-4">You might also like</h2>
                        </div>
                        <x-button href="{{ route('offers.index') }}" variant="ghost" underline>
                            All offers <span class="btn__icon" aria-hidden="true">&rarr;</span>
                        </x-button>
                    </div>
                    <div class="offers-grid mt-10">
                        @foreach ($related as $relatedOffer)
                            @include('offers.partials.card', ['offer' => $relatedOffer])
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
