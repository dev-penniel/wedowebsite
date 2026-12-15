@extends('layouts.site')

@section('content')
    @php
        $serviceGlyph = function (string $glyph) {
            return match ($glyph) {
                'search' => '<div class="service-glyph glyph-search"><i></i><i></i><span>AI</span></div>',
                'pulse' => '<div class="service-glyph glyph-pulse"><span></span><i></i><i></i><i></i></div>',
                'server' => '<div class="service-glyph glyph-server"><i></i><i></i><i></i></div>',
                'browser' => '<div class="service-glyph glyph-browser"><div class="glyph-dots"><i></i><i></i><i></i></div><div class="glyph-window-lines"><i></i><i></i></div></div>',
                'content' => '<div class="service-glyph glyph-content"><span>SEO</span><i></i><i></i><i></i></div>',
                'code' => '<div class="service-glyph glyph-code"><div class="glyph-dots"><i></i><i></i><i></i></div><span>CRM</span><div class="glyph-code-lines"><i></i><i></i><i></i></div></div>',
                'dashboard' => '<div class="service-glyph glyph-dashboard"><div class="glyph-bars"><i></i><i></i><i></i><i></i></div><span>BI</span></div>',
                default => '',
            };
        };
    @endphp

    <section class="services-hero relative overflow-hidden bg-ink text-white">
        <div class="services-hero-grid"></div>
        <div class="relative mx-auto grid max-w-[1440px] gap-12 px-5 pb-20 pt-32 md:px-10 md:pb-24 md:pt-36 lg:grid-cols-[1.15fr_.85fr] lg:items-end xl:px-16 xl:pt-40">
            <div data-reveal>
                <div class="eyebrow eyebrow-light">
                    <span class="eyebrow-dot"></span> Uncomplicate-it.
                </div>
                <h1 class="services-hero-title mt-7 font-display">
                    Our Services
                </h1>
                <p class="mt-7 max-w-[720px] text-lg leading-9 text-white/70 md:text-xl">
                    {{ setting('home.hero_intro') }}
                </p>
                <p class="mt-8 text-sm font-semibold uppercase tracking-[.16em] text-orange">
                    {{ setting('home.hero_brand_line') }}
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-5">
                    <a href="{{ route('home') }}#audit" class="button button-orange">
                        Request a free AUDIT <span aria-hidden="true">↗</span>
                    </a>
                    <a href="#service-index" class="text-link text-white">
                        Browse services <span aria-hidden="true">↓</span>
                    </a>
                </div>
            </div>

            <nav id="service-index" class="service-index" aria-label="Services on this page" data-reveal data-delay="100">
                <span class="service-index-title">WeDo this / 07 services</span>
                @foreach ($services as $service)
                    <a href="#service-{{ $service['slug'] }}">
                        <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        {{ $service['name'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="services-list section-pad">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            @foreach ($services as $service)
                <article
                    id="service-{{ $service['slug'] }}"
                    class="service-detail service-detail--{{ ($loop->index % 3) + 1 }} {{ $loop->index % 2 === 1 ? 'is-reversed' : '' }}"
                    data-reveal
                >
                    <header class="service-detail-head">
                        <div class="service-detail-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="service-detail-title-wrap">
                            <span class="service-detail-eyebrow">Service {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h2>{{ $service['name'] }}</h2>
                        </div>
                        <div class="service-glyph-wrap" aria-hidden="true">
                            {!! $serviceGlyph($service['glyph']) !!}
                        </div>
                    </header>

                    <div class="uncomplicate-bands">
                        <div class="uncomplicate-band band-navy">
                            <div class="band-heading">
                                <span class="band-label">WeDo this</span>
                                <span class="band-step">01 / Technical</span>
                            </div>
                            <p>{{ $service['we_do'] }}</p>
                        </div>

                        <div class="uncomplicate-band band-cream">
                            <div class="band-heading">
                                <span class="band-label">Let US Explain..</span>
                                <span class="band-step">02 / Plain English</span>
                            </div>
                            <p>{{ $service['explain'] }}</p>
                        </div>

                        <div class="uncomplicate-band band-orange">
                            <div class="band-heading">
                                <span class="band-label">Why YOU need this...</span>
                                <span class="band-step">03 / Business benefit</span>
                            </div>
                            <p>{{ $service['why'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="services-cta section-pad bg-paper">
        <div class="mx-auto flex max-w-[1280px] flex-col items-start justify-between gap-9 px-5 md:px-10 lg:flex-row lg:items-end xl:px-0" data-reveal>
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> Uncomplicate-it.
                </div>
                <h2 class="section-title mt-6">Step Up in the Digital Space</h2>
            </div>
            <div class="flex flex-wrap gap-5">
                <a href="{{ route('home') }}#audit" class="button button-orange">
                    Request a free AUDIT <span aria-hidden="true">↗</span>
                </a>
                <a href="mailto:{{ setting('site.email') }}" class="button button-dark">
                    Contact Us <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>
@endsection
