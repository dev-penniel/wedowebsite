@extends('layouts.site')

@section('content')
    @php
        $heading = $archiveHeading ?? setting('blog.title');
        $description = $archiveDescription ?? setting('blog.description');
        $activeCategory = $activeCategory ?? null;
        $activeTag = $activeTag ?? null;
        $activeAuthor = $activeAuthor ?? null;
    @endphp

    <section class="journal-hero">
        <div class="journal-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <div class="eyebrow eyebrow-light"><span class="eyebrow-dot"></span> {{ setting('blog.eyebrow') }}</div>
            <h1 class="journal-title mt-7">{{ $heading }}</h1>
            <p class="journal-subtitle">{{ $description }}</p>

            <div class="journal-toolbar">
                <div class="flex flex-wrap items-center gap-2">
                    <x-button href="{{ route('blog.index') }}" variant="secondary" dark size="xs" class="{{ ! $activeCategory && ! $activeTag && ! $activeAuthor && ! $search ? 'is-active' : '' }}">All</x-button>
                    @foreach ($categories as $category)
                        <x-button href="{{ route('blog.category', $category->slug) }}" variant="secondary" dark size="xs" class="{{ $activeCategory?->is($category) ? 'is-active' : '' }}">
                            {{ $category->name }}
                        </x-button>
                    @endforeach
                </div>

                <form action="{{ route('blog.index') }}" method="get" class="journal-search" role="search">
                    <label class="sr-only" for="journal-search">Search the journal</label>
                    <input id="journal-search" type="search" name="q" value="{{ $search }}" placeholder="Search the journal" />
                    <x-button type="submit" variant="primary" accent size="sm" class="journal-search__submit" aria-label="Search"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i></x-button>
                </form>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            @if ($featured && ! $search && ! $activeCategory && ! $activeTag && ! $activeAuthor)
                <article class="featured-post" data-reveal>
                    <a href="{{ $featured->url() }}" class="featured-post-media" aria-hidden="true" tabindex="-1">
                        @if ($featured->featuredImageUrl())
                            <img src="{{ $featured->featuredImageUrl() }}" alt="{{ $featured->image_alt ?: $featured->title }}" loading="lazy" />
                        @else
                            <div class="journal-card-placeholder">✳</div>
                        @endif
                    </a>
                    <div class="featured-post-body">
                        <span class="post-tag">{{ $featured->category?->name ?? 'Featured' }} · Featured</span>
                        <h2 class="post-title-card">
                            <a href="{{ $featured->url() }}">{{ $featured->title }}</a>
                        </h2>
                        <p class="post-excerpt">{{ $featured->excerptText() }}</p>
                        <div class="post-meta mt-6">
                            <span>{{ $featured->author?->name }}</span>
                            <span class="post-meta-dot"></span>
                            <time datetime="{{ $featured->published_at?->toIso8601String() }}">{{ $featured->published_at?->format('j F Y') }}</time>
                            <span class="post-meta-dot"></span>
                            <span>{{ $featured->readingMinutes() }} min read</span>
                        </div>
                    </div>
                </article>
            @endif

            @if ($posts->isEmpty())
                <div class="journal-empty">
                    <p class="font-display text-2xl">Nothing here yet.</p>
                    <p class="mt-2 text-sm">Try another category or search term — or check back soon.</p>
                </div>
            @else
                <div class="journal-grid {{ $featured && ! $search && ! $activeCategory && ! $activeTag && ! $activeAuthor ? 'mt-16' : '' }}">
                    @foreach ($posts as $post)
                        <article class="journal-card" data-reveal>
                            <a href="{{ $post->url() }}" class="journal-card-media" aria-hidden="true" tabindex="-1">
                                @if ($post->featuredImageUrl())
                                    <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->image_alt ?: $post->title }}" loading="lazy" />
                                @else
                                    <div class="journal-card-placeholder">✳</div>
                                @endif
                            </a>
                            <div class="journal-card-body">
                                <span class="post-tag">{{ $post->category?->name ?? 'Insights' }}</span>
                                <h2 class="journal-card-title"><a href="{{ $post->url() }}">{{ $post->title }}</a></h2>
                                <p class="journal-card-excerpt">{{ \Illuminate\Support\Str::limit($post->excerptText(), 140) }}</p>
                                <div class="journal-card-foot">
                                    <div class="post-meta">
                                        <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->format('j M Y') }}</time>
                                        <span class="post-meta-dot"></span>
                                        <span>{{ $post->readingMinutes() }} min</span>
                                    </div>
                                    <span class="text-lg" aria-hidden="true">↗</span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="wedo-pagination mt-16">
                {{ $posts->links('pagination.wedo') }}
            </div>

            @if ($tags->isNotEmpty())
                <div class="mt-16 border-t border-line pt-10">
                    <div class="journal-sidebar-title">Browse by topic</div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        @foreach ($tags as $tag)
                            <a href="{{ route('blog.tag', $tag->slug) }}" class="tag-pill {{ $activeTag?->is($tag) ? 'border-orange text-orange' : '' }}">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
