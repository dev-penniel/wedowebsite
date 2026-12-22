@extends('layouts.site')

@section('content')
    <section class="journal-hero qa-hero">
        <div class="journal-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> {{ setting('qa.eyebrow') }}</div>
            <h1 class="journal-title mt-7">{{ $activeCategory?->name ?? setting('qa.title') }}</h1>
            <p class="journal-subtitle">{{ $activeCategory?->description ?: setting('qa.description') }}</p>

            <div class="journal-toolbar">
                <div class="qa-category-chips">
                    <x-button href="{{ route('qa.index') }}" variant="secondary" dark size="xs" class="{{ ! $activeCategory ? 'is-active' : '' }}">
                        All questions
                    </x-button>
                    @foreach ($categories as $category)
                        <x-button href="{{ route('qa.category', $category->slug) }}" variant="secondary" dark size="xs" class="{{ $activeCategory?->is($category) ? 'is-active' : '' }}">
                            {{ $category->name }} <span class="qa-chip-count">{{ $category->questions_count }}</span>
                        </x-button>
                    @endforeach
                </div>

                <form action="{{ $activeCategory ? route('qa.category', $activeCategory->slug) : route('qa.index') }}" method="get" class="journal-search" role="search">
                    <label class="sr-only" for="qa-search">Search questions and answers</label>
                    <input id="qa-search" type="search" name="q" value="{{ $search }}" placeholder="Search questions &amp; answers" />
                    <x-button type="submit" variant="primary" accent size="sm" class="journal-search__submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></x-button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-pad qa-section">
        <div class="mx-auto max-w-[1280px] px-5 md:px-10 xl:px-16">
            @if ($search !== '')
                <div class="qa-search-summary" role="status">
                    <p>
                        Showing <strong>{{ $questions->total() }}</strong> {{ \Illuminate\Support\Str::plural('question', $questions->total()) }} matching <strong>&ldquo;{{ $search }}&rdquo;</strong>@if ($activeCategory) in {{ $activeCategory->name }}@endif.
                    </p>
                    <a href="{{ $activeCategory ? route('qa.category', $activeCategory->slug) : route('qa.index') }}" class="qa-clear-search">Clear search</a>
                </div>
            @endif

            @if ($questions->isEmpty())
                <div class="qa-empty" data-reveal>
                    <div class="qa-empty__icon" aria-hidden="true"><i class="fa-regular fa-circle-question"></i></div>
                    <h2 class="font-display text-2xl font-semibold tracking-tight">
                        {{ $search !== '' ? 'No answers matched your search.' : 'No questions published yet.' }}
                    </h2>
                    <p class="mx-auto mt-3 max-w-xl text-sm leading-7 text-muted">
                        @if ($search !== '')
                            Try a different keyword, browse another category, or get in touch with our team and we will point you in the right direction.
                        @else
                            We are preparing clear answers to the questions businesses ask most. In the meantime, explore our services or request a free digital audit.
                        @endif
                    </p>
                    <div class="mt-7 flex flex-wrap justify-center gap-3">
                        @if ($search !== '' || $activeCategory)
                            <x-button href="{{ route('qa.index') }}" variant="primary" size="sm">View all questions</x-button>
                        @endif
                        <x-button href="{{ route('home') }}#audit" variant="secondary" size="sm">Request a free audit</x-button>
                    </div>
                </div>
            @else
                <div class="qa-layout">
                    <div class="qa-main">
                        @foreach ($grouped as $groupName => $items)
                            <section class="qa-group" aria-labelledby="qa-group-{{ $loop->index }}">
                                <div class="qa-group__head">
                                    <div>
                                        <div class="eyebrow"><span class="eyebrow-dot"></span> {{ $items->first()->category?->name ?? 'GENERAL' }}</div>
                                        <h2 id="qa-group-{{ $loop->index }}" class="qa-group__title">{{ $groupName }}</h2>
                                    </div>
                                    <span class="qa-group__count">{{ $items->count() }} {{ \Illuminate\Support\Str::plural('question', $items->count()) }}</span>
                                </div>

                                <div class="qa-list">
                                    @foreach ($items as $question)
                                        @include('qa.partials.item', ['question' => $question])
                                    @endforeach
                                </div>
                            </section>
                        @endforeach

                        <div class="wedo-pagination mt-12">
                            {{ $questions->links('pagination.wedo') }}
                        </div>
                    </div>

                    <aside class="qa-aside">
                        <div class="qa-aside-card">
                            <div class="journal-sidebar-title">Browse categories</div>
                            <nav class="qa-aside-list" aria-label="Q&amp;A categories">
                                <a href="{{ route('qa.index') }}" class="{{ ! $activeCategory ? 'is-active' : '' }}">
                                    <span>All questions</span>
                                    <span>{{ $categories->sum('questions_count') }}</span>
                                </a>
                                @foreach ($categories as $category)
                                    <a href="{{ route('qa.category', $category->slug) }}" class="{{ $activeCategory?->is($category) ? 'is-active' : '' }}">
                                        <span>{{ $category->name }}</span>
                                        <span>{{ $category->questions_count }}</span>
                                    </a>
                                @endforeach
                            </nav>
                        </div>

                        <div class="qa-aside-card qa-aside-card--cta">
                            <div class="journal-sidebar-title">Still have a question?</div>
                            <p class="mt-3 text-xs leading-6 text-muted">Can&rsquo;t find the answer you need? Request a free digital and website health check and our team will get back to you.</p>
                            <x-button href="{{ route('home') }}#audit" variant="primary" block class="mt-4">
                                Request a free audit <span class="btn__icon" aria-hidden="true">&rarr;</span>
                            </x-button>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </section>
@endsection
