@extends('layouts.site')

@section('content')
    <section class="journal-hero offers-hero">
        <div class="journal-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> {{ setting('offers.eyebrow') }}</div>
            <h1 class="journal-title mt-7">{{ setting('offers.title') }}</h1>
            <p class="journal-subtitle">{{ setting('offers.description') }}</p>

            <div class="journal-toolbar">
                <div class="flex flex-wrap items-center gap-2">
                    <x-button href="{{ route('offers.index') }}" variant="secondary" dark size="xs" class="{{ ! $activeCategory && $search === '' ? 'is-active' : '' }}">All offers</x-button>
                    @foreach ($categories as $category)
                        <x-button href="{{ route('offers.index', ['category' => $category->slug]) }}" variant="secondary" dark size="xs" class="{{ $activeCategory?->is($category) ? 'is-active' : '' }}">
                            {{ $category->name }}
                        </x-button>
                    @endforeach
                </div>

                <form action="{{ route('offers.index') }}" method="get" class="journal-search" role="search">
                    <label class="sr-only" for="offers-search">Search offers</label>
                    <input id="offers-search" type="search" name="q" value="{{ $search }}" placeholder="Search offers" />
                    <x-button type="submit" variant="primary" accent size="sm" class="journal-search__submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></x-button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            @if ($offers->isEmpty())
                <div class="offers-empty" data-reveal>
                    <div class="offers-empty__icon" aria-hidden="true"><i class="fa-solid fa-tags"></i></div>
                    <h2 class="font-display text-2xl font-semibold tracking-tight">No offers running right now.</h2>
                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-muted">
                        We are preparing our next promotions and packages. In the meantime, explore our services or request a free digital audit and we will point you in the right direction.
                    </p>
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        <x-button href="{{ route('services') }}" variant="primary" size="sm">Explore services</x-button>
                        <x-button href="{{ route('home') }}#audit" variant="secondary" size="sm">Request a free audit</x-button>
                    </div>
                </div>
            @else
                <div class="offers-grid">
                    @foreach ($offers as $offer)
                        @include('offers.partials.card', ['offer' => $offer])
                    @endforeach
                </div>

                <div class="wedo-pagination mt-16">
                    {{ $offers->links('pagination.wedo') }}
                </div>
            @endif
        </div>
    </section>
@endsection
