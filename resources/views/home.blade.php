@extends('layouts.site')

@section('content')
    @php
        $serviceArt = function (string $art) {
            return match ($art) {
                'hosting' => '<div class="server-stack"><i></i><i></i><i></i></div>',
                'design' => '<div class="design-window"><div class="window-dots"><i></i><i></i><i></i></div><div class="design-layout"><i></i><i></i><i></i></div></div>',
                'paid' => '<div class="art-bars"><i></i><i></i><i></i><i></i><i></i><i></i></div>',
                'development' => '<div class="code-window"><div class="window-dots"><i></i><i></i><i></i></div><div class="code-lines"><i></i><i></i><i></i><i></i></div></div>',
                'search' => '<div class="search-ring"><span>GEO</span></div>',
                'commerce' => '<div class="commerce-window"><div class="window-dots"><i></i><i></i><i></i></div><div class="window-product"></div><div class="window-lines"><i></i><i></i><i></i></div></div>',
                default => '',
            };
        };

        $services = setting_array('home.service_cards');
        $whyCards = setting_array('home.why_cards');
        $academyStrip = setting_array('home.academy_strip');
        $resultParagraphs = paragraphs(setting('home.results_lead'));
    @endphp

    <section id="home" class="hero-section relative overflow-hidden bg-ink text-white">
        <div class="hero-grid"></div>
        <div class="hero-glow"></div>
        <div class="relative mx-auto grid max-w-[1440px] items-center gap-14 px-5 pb-24 pt-32 md:px-10 md:pb-32 md:pt-36 xl:grid-cols-[1.08fr_.92fr] xl:px-16 xl:pt-40">
            <div class="hero-copy" data-reveal>
                <div class="eyebrow eyebrow-light">
                    <span class="eyebrow-dot"></span> {{ setting('home.hero_eyebrow') }}
                </div>
                <h1 class="hero-title mt-7 font-display">
                    {!! highlight_word(setting('home.hero_title'), setting('home.hero_highlight')) !!}
                </h1>
                <p class="mt-7 max-w-[610px] text-base leading-8 text-white/65 md:text-lg">
                    {{ setting('home.hero_subtitle') }}
                </p>
                <div class="mt-10 flex flex-wrap items-center gap-5">
                    <a href="{{ setting('home.hero_cta_url') }}" class="button button-orange" data-track="cta_click" data-track-label="hero-courses">
                        {{ setting('home.hero_cta_label') }} <span>↗</span>
                    </a>
                    <a href="{{ setting('home.hero_secondary_url') }}" class="text-link text-white">
                        {{ setting('home.hero_secondary_label') }} <span>↓</span>
                    </a>
                </div>
                <div class="hero-footnote mt-16">
                    <span class="tiny-line"></span>
                    <span>{{ setting('home.hero_footnote') }}</span>
                </div>
            </div>

            <livewire:audit-form />
        </div>

        <div class="hero-bottom-bar">
            @foreach (setting_array('home.hero_bar_items') as $item)
                <span>{{ $item }}</span>
            @endforeach
        </div>
    </section>

    <section id="services" class="services-section section-pad bg-white">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="section-heading-row" data-reveal>
                <div>
                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span> {{ setting('home.services_eyebrow') }}
                    </div>
                    <h2 class="section-title mt-6">
                        {!! highlight_word(setting('home.services_title'), setting('home.services_highlight')) !!}
                    </h2>
                </div>
                <a href="#audit" class="text-link hidden md:inline-flex">Explore All <span>↗</span></a>
            </div>

            <div class="services-grid mt-16">
                @foreach ($services as $index => $service)
                    <article class="service-card" data-reveal data-delay="{{ $index * 80 }}">
                        <div class="service-art art-{{ $service['art'] ?? 'design' }}">
                            {!! $serviceArt($service['art'] ?? 'design') !!}
                            <span class="art-label">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }} / {{ strtoupper($service['kicker'] ?? '') }}</span>
                            <span class="art-arrow">↗</span>
                        </div>
                        <div class="service-meta">
                            <span>{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ strtoupper($service['kicker'] ?? '') }}</span>
                        </div>
                        <h3>{{ $service['title'] }}</h3>
                        <p>{{ $service['description'] }}</p>
                        @if (! empty($service['link']))
                            <a href="{{ $service['link'] }}" class="text-link mt-5 inline-flex text-[11px]" aria-label="Learn more about {{ $service['title'] }}">
                                Learn more <span>↗</span>
                            </a>
                        @endif
                    </article>
                @endforeach
            </div>

            <a href="#audit" class="text-link mt-10 inline-flex md:hidden">Explore All <span>↗</span></a>
        </div>
    </section>

    <section class="statement-section bg-orange text-ink">
        <div class="mx-auto grid max-w-[1440px] gap-10 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-[.3fr_1.7fr] xl:px-16" data-reveal>
            <div class="eyebrow eyebrow-dark">
                <span class="eyebrow-dot"></span> {{ setting('home.statement_eyebrow') }}
            </div>
            <p class="statement-copy font-display">
                {{ setting('home.statement_copy') }}
                <span>{{ setting('home.statement_highlight') }}</span>
            </p>
            <div class="statement-mark">✳</div>
        </div>
    </section>

    <section id="academy" class="academy-section section-pad">
        <div class="mx-auto grid max-w-[1280px] gap-12 px-5 md:px-10 lg:grid-cols-[.8fr_1.2fr] xl:px-0">
            <div data-reveal>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.academy_eyebrow') }}
                </div>
                <h2 class="section-title mt-6">
                    {!! highlight_word(setting('home.academy_title'), setting('home.academy_highlight')) !!}
                </h2>
                <div class="mt-9 flex items-center gap-3 text-xs font-bold uppercase tracking-[.2em] text-muted">
                    <span class="text-orange">✦</span> Knowledge that compounds
                </div>
            </div>
            <div class="academy-content" data-reveal data-delay="100">
                <p class="lead-copy">{{ setting('home.academy_lead') }}</p>
                <p class="mt-6 max-w-[680px] text-base leading-8 text-muted">{{ setting('home.academy_body') }}</p>
                <div class="mt-9">
                    <a href="{{ setting('home.academy_cta_url') }}" class="text-link">
                        {{ setting('home.academy_cta_label') }} <span>↗</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="academy-strip mx-auto mt-20 max-w-[1440px] px-5 md:px-10 xl:px-16" data-reveal>
            @foreach ($academyStrip as $item)
                @if (! $loop->first)
                    <span class="strip-star">✳</span>
                @endif
                <span>{{ $item }}</span>
            @endforeach
        </div>
    </section>

    <section id="about" class="why-section section-pad bg-ink text-white">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="section-heading-row" data-reveal>
                <div>
                    <div class="eyebrow eyebrow-light">
                        <span class="eyebrow-dot"></span> {{ setting('home.why_eyebrow') }}
                    </div>
                    <h2 class="section-title mt-6">
                        {!! highlight_word(setting('home.why_title'), setting('home.why_highlight')) !!}
                    </h2>
                </div>
                <p class="max-w-[360px] text-sm leading-7 text-white/55">{{ setting('home.why_lead') }}</p>
            </div>
            <div class="why-grid mt-16">
                @foreach ($whyCards as $index => $card)
                    <article class="why-item" data-reveal data-delay="{{ $index * 70 }}">
                        <span class="why-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['description'] }}</p>
                        </div>
                        <span class="why-symbol">↗</span>
                    </article>
                @endforeach
            </div>
            <div class="mt-14" data-reveal>
                <a href="#audit" class="button button-orange">Start scaling <span>↗</span></a>
            </div>
        </div>
    </section>

    <section id="results" class="results-section section-pad">
        <div class="mx-auto grid max-w-[1440px] gap-14 px-5 md:px-10 lg:grid-cols-[1fr_.9fr] lg:items-center xl:px-16">
            <div data-reveal>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.results_eyebrow') }}
                </div>
                <h2 class="section-title mt-4">
                    {!! highlight_word(setting('home.results_title'), setting('home.results_highlight')) !!}
                </h2>
                <div class="mt-5 max-w-[620px] space-y-3">
                    @foreach ($resultParagraphs as $paragraph)
                        <p class="text-sm leading-7 text-muted">{{ $paragraph }}</p>
                    @endforeach
                </div>
                <a href="{{ setting('home.results_cta_url') }}" class="text-link mt-6 inline-flex">
                    {{ setting('home.results_cta_label') }} <span>↗</span>
                </a>
            </div>

            <div class="results-visual" data-reveal data-delay="120">
                <div class="results-visual-top">
                    <span>WEDO / PERFORMANCE INDEX</span><span>GLOBAL</span>
                </div>
                <div class="revenue-number">
                    <span></span>{{ setting('home.results_stat') }}<span class="million">Years</span>
                </div>
                <div class="revenue-caption">{{ setting('home.results_stat_label') }}</div>
                <div class="chart-visual" aria-hidden="true">
                    <div class="chart-gridlines"><i></i><i></i><i></i><i></i></div>
                    <svg viewBox="0 0 600 180" preserveAspectRatio="none">
                        <path class="chart-fill" d="M0 155 C50 150 55 120 105 128 S170 116 205 105 S270 125 315 85 S385 100 420 55 S480 65 520 28 S570 40 600 8 L600 180 L0 180Z" />
                        <path class="chart-line" d="M0 155 C50 150 55 120 105 128 S170 116 205 105 S270 125 315 85 S385 100 420 55 S480 65 520 28 S570 40 600 8" />
                    </svg>
                </div>
                <div class="results-visual-bottom">
                    <span>STRATEGY</span>
                    <span>OPTIMIZATION</span>
                    <span>ACCELERATION</span>
                </div>
            </div>
        </div>

        @if ($insights->isNotEmpty())
            <div class="journal-strip mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <div class="eyebrow"><span class="eyebrow-dot"></span> FROM THE JOURNAL</div>
                        <h2 class="section-title mt-4">Latest insights</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-link">Read the journal <span>↗</span></a>
                </div>
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($insights as $post)
                        <a href="{{ $post->url() }}" class="journal-strip-card">
                            <span class="post-tag">{{ $post->category?->name ?? 'Insights' }}</span>
                            <h3>{{ $post->title }}</h3>
                            <p class="mt-3 text-xs leading-6 text-muted">{{ \Illuminate\Support\Str::limit($post->excerptText(), 110) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </section>

    <section id="audit" class="audit-section section-pad bg-[#e9e6df]">
        <div class="mx-auto grid max-w-[1280px] gap-14 px-5 md:px-10 lg:grid-cols-[.85fr_1.15fr] xl:px-0">
            <div data-reveal>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.audit_eyebrow') }}
                </div>
                <h2 class="section-title mt-6">
                    {!! highlight_word(setting('home.audit_title'), setting('home.audit_highlight')) !!}
                </h2>
                <p class="mt-7 max-w-[420px] text-base leading-8 text-muted">{{ setting('home.audit_copy') }}</p>
                <div class="audit-aside mt-12">
                    <span class="audit-aside-icon">✳</span>
                    <p>
                        {{ setting('home.audit_aside') }}<br />
                        <strong>{{ setting('home.audit_aside_strong') }}</strong>
                    </p>
                </div>
            </div>

            <livewire:audit-form />
        </div>
    </section>
@endsection
