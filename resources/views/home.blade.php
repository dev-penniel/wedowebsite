@extends('layouts.site')

@section('content')
    @php
        $serviceList = config('wedo.services', []);
        $whyCards = setting_array('home.why_cards');
        $aboutParagraphs = paragraphs(setting('home.about_body'));
        $team = config('wedo.team', []);
    @endphp

    <section id="home" class="hero-section relative overflow-hidden bg-paper text-ink">
        <div class="hero-grid"></div>
        <div class="hero-glow"></div>

        <div class="relative mx-auto grid max-w-[1440px] items-center gap-14 px-5 pb-20 pt-32 md:px-10 md:pb-24 md:pt-36 xl:grid-cols-[1.15fr_.85fr] xl:px-16 xl:pt-40">
            <div class="hero-copy" data-reveal>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.hero_eyebrow') }}
                </div>

                <h1 class="hero-title mt-7 font-display">
                    {!! highlight_word(setting('home.hero_title'), setting('home.hero_highlight')) !!}
                </h1>

                <p class="hero-subtitle mt-7 max-w-[680px]">
                    {{ setting('home.hero_subtitle') }}
                </p>

                <p class="hero-brand-line mt-8">
                    {{ setting('home.hero_brand_line') }}
                </p>

                <p class="mt-5 max-w-[620px] text-base leading-8 text-muted">
                    {{ setting('home.hero_intro') }}
                </p>

                <div class="mt-10 flex flex-wrap items-center gap-5">
                    <a href="{{ url(setting('home.hero_cta_url')) }}" class="button button-orange" data-track="cta_click" data-track-label="hero-services">
                        {{ setting('home.hero_cta_label') }} <span aria-hidden="true">↗</span>
                    </a>
                    <a href="{{ setting('home.hero_secondary_url') }}" class="text-link">
                        {{ setting('home.hero_secondary_label') }} <span aria-hidden="true">↓</span>
                    </a>
                </div>
            </div>

            <aside class="hero-method" data-reveal data-delay="120" aria-label="The Uncomplicate-it approach">
                <div class="hero-method-top">
                    <span>UNCOMPLICATE-IT.</span>
                    <span>WEDO / 01—03</span>
                </div>
                <div class="method-step method-step-navy">
                    <span class="method-number">01</span>
                    <span class="method-label">WeDo this</span>
                    <span class="method-mark">✳</span>
                </div>
                <div class="method-step method-step-cream">
                    <span class="method-number">02</span>
                    <span class="method-label">Let US Explain..</span>
                    <span class="method-mark">✳</span>
                </div>
                <div class="method-step method-step-orange">
                    <span class="method-number">03</span>
                    <span class="method-label">Why YOU need this...</span>
                    <span class="method-mark">↗</span>
                </div>
                <div class="hero-method-bottom">
                    <span>UNCOMPLICATE-IT.</span>
                    <span>WEDO COLLECTIVE</span>
                </div>
            </aside>
        </div>

        <div class="hero-bottom-bar">
            @foreach (setting_array('home.hero_bar_items') as $item)
                <span>{{ $item }}</span>
            @endforeach
        </div>
    </section>

    <section id="about" class="about-section section-pad">
        <div class="mx-auto grid max-w-[1440px] gap-12 px-5 md:px-10 lg:grid-cols-[.9fr_1.1fr] lg:gap-20 xl:px-16" data-reveal>
            <div>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.about_eyebrow') }}
                </div>
                <h2 class="section-title mt-6 max-w-[760px]">
                    {{ setting('home.about_title') }}
                </h2>
                <div class="mt-9 flex items-center gap-3 text-xs font-bold uppercase tracking-[.2em] text-muted">
                    <span class="text-orange">✦</span> Uncomplicate-it.
                </div>
            </div>

            <div class="about-copy">
                @foreach ($aboutParagraphs as $paragraph)
                    <p class="{{ $loop->first ? 'about-lead' : 'mt-7 text-base leading-8 text-muted md:text-lg md:leading-9' }}">
                        {{ $paragraph }}
                    </p>
                @endforeach

                <a href="{{ route('services') }}" class="text-link mt-9 inline-flex">
                    Explore Our Services <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    <section id="services" class="services-section section-pad bg-ink text-white">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="section-heading-row" data-reveal>
                <div>
                    <div class="eyebrow eyebrow-light">
                        <span class="eyebrow-dot"></span> {{ setting('home.services_eyebrow') }}
                    </div>
                    <h2 class="section-title mt-6">
                        {!! highlight_word(setting('home.services_title'), setting('home.services_highlight')) !!}
                    </h2>
                </div>
                <div class="hidden md:block">
                    <a href="{{ route('services') }}" class="text-link text-white">
                        Explore Our Services <span aria-hidden="true">↗</span>
                    </a>
                </div>
            </div>

            <div class="home-services-grid mt-16">
                @foreach ($serviceList as $service)
                    <a href="{{ route('services') }}#service-{{ $service['slug'] }}" class="home-service-card" data-reveal data-delay="{{ ($loop->index % 3) * 70 }}">
                        <div class="home-service-meta">
                            <span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span class="home-service-arrow" aria-hidden="true">↗</span>
                        </div>
                        <h3>{{ $service['name'] }}</h3>
                        <p>{{ $service['we_do'] }}</p>
                        <span class="home-service-label">WeDo this</span>
                    </a>
                @endforeach
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-6" data-reveal>
                <a href="{{ route('services') }}" class="button button-orange">
                    Explore Our Services <span aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    <section id="why-us" class="why-section section-pad bg-paper">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="section-heading-row" data-reveal>
                <div>
                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span> {{ setting('home.why_eyebrow') }}
                    </div>
                    <h2 class="section-title mt-6">
                        {!! highlight_word(setting('home.why_title'), setting('home.why_highlight')) !!}
                    </h2>
                </div>
                @if (setting('home.why_lead'))
                    <p class="max-w-[380px] text-sm leading-7 text-muted">{{ setting('home.why_lead') }}</p>
                @endif
            </div>

            <div class="why-grid mt-16">
                @foreach ($whyCards as $card)
                    <article class="why-item" data-reveal data-delay="{{ ($loop->index % 2) * 80 }}">
                        <span class="why-number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h3>{{ $card['title'] }}</h3>
                            <p>{{ $card['description'] }}</p>
                        </div>
                        <span class="why-symbol" aria-hidden="true">↗</span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="team" class="team-section section-pad">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="section-heading-row" data-reveal>
                <div>
                    <div class="eyebrow">
                        <span class="eyebrow-dot"></span> Team
                    </div>
                    <h2 class="section-title mt-6">Our Team</h2>
                </div>
            </div>

            <div class="team-grid mt-16">
                @foreach ($team as $member)
                    @php
                        $initials = collect(preg_split('/\s*&\s*|\s+/', $member['name']))
                            ->filter()
                            ->map(fn ($part) => mb_substr($part, 0, 1))
                            ->implode('');
                    @endphp
                    <article class="team-member" data-reveal data-delay="{{ ($loop->index % 5) * 55 }}">
                        <span class="team-avatar" aria-hidden="true">{{ $initials }}</span>
                        <div>
                            <h3>{{ $member['name'] }}</h3>
                            <p>{{ $member['role'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($insights->isNotEmpty())
        <section class="journal-strip-wrap section-pad">
            <div class="journal-strip mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div>
                        <div class="eyebrow"><span class="eyebrow-dot"></span> FROM THE JOURNAL</div>
                        <h2 class="section-title mt-4">Latest insights</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="text-link">Read the journal <span aria-hidden="true">↗</span></a>
                </div>
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($insights as $post)
                        <a href="{{ $post->url() }}" class="journal-strip-card" data-reveal data-delay="{{ $loop->index * 60 }}">
                            <span class="post-tag">{{ $post->category?->name ?? 'Insights' }}</span>
                            <h3>{{ $post->title }}</h3>
                            <p class="mt-3 text-xs leading-6 text-muted">{{ \Illuminate\Support\Str::limit($post->excerptText(), 110) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section id="audit" class="audit-section section-pad">
        <div class="mx-auto grid max-w-[1280px] gap-14 px-5 md:px-10 lg:grid-cols-[.85fr_1.15fr] xl:px-0">
            <div data-reveal>
                <div class="eyebrow">
                    <span class="eyebrow-dot"></span> {{ setting('home.audit_eyebrow') }}
                </div>
                <h2 class="section-title mt-6">
                    {!! highlight_word(setting('home.audit_title'), setting('home.audit_highlight')) !!}
                </h2>
                <p class="mt-7 max-w-[460px] text-base leading-8 text-muted">{{ setting('home.audit_copy') }}</p>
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
