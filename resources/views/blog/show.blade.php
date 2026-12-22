@extends('layouts.site')

@section('content')
    <div id="reading-progress" class="reading-progress" aria-hidden="true"></div>

    <section class="article-hero">
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-white/45" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-white">Journal</a>
                @if ($post->category)
                    <span aria-hidden="true">/</span>
                    <a href="{{ route('blog.category', $post->category->slug) }}" class="hover:text-white">{{ $post->category->name }}</a>
                @endif
            </nav>

            <h1 class="article-title">{{ $post->title }}</h1>

            <div class="article-hero-meta">
                <span class="article-author">
                    <span class="article-author-avatar">{{ $post->author?->initials() ?? 'WD' }}</span>
                    <span>
                        <a href="{{ $post->author ? route('blog.author', $post->author->slug) : '#' }}" class="text-white/80 hover:text-white">{{ $post->author?->name ?? setting('site.name') }}</a>
                    </span>
                </span>
                <span class="post-meta-dot"></span>
                <time datetime="{{ $post->published_at?->toIso8601String() }}">{{ $post->published_at?->format('j F Y') }}</time>
                <span class="post-meta-dot"></span>
                <span>{{ $post->readingMinutes() }} min read</span>
            </div>
        </div>
    </section>

    @if ($post->featuredImageUrl())
        <figure class="article-featured">
            <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->image_alt ?: $post->title }}" width="1120" height="560" />
        </figure>
    @endif

    <section class="section-pad">
        <div class="mx-auto max-w-[1280px] px-5 md:px-10 xl:px-16">
            <div class="article-layout">
                <article id="article-body" class="prose-wedo">
                    {!! $bodyHtml !!}

                    @include('blog.partials.promo-banner', ['offers' => $promoBanners ?? collect()])

                    @if ($post->tags->isNotEmpty())
                        <div class="article-footer">
                            <div class="journal-sidebar-title">Tagged</div>
                            <div class="mt-4 flex flex-wrap gap-2">
                                @foreach ($post->tags as $tag)
                                    <a href="{{ route('blog.tag', $tag->slug) }}" class="tag-pill">{{ $tag->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($post->author)
                        <div class="author-box mt-12">
                            <div class="author-box-avatar">{{ $post->author->initials() }}</div>
                            <div>
                                <div class="journal-sidebar-title">Written by</div>
                                <h2 class="mt-2 font-display text-xl font-semibold tracking-tight">{{ $post->author->name }}</h2>
                                <p class="mt-2 text-sm leading-7 text-muted">{{ $post->author->bio ?: 'Part of the '.setting('site.name').' growth team.' }}</p>
                            </div>
                        </div>
                    @endif
                </article>

                <aside class="article-toc">
                    @if ($toc)
                        <div class="journal-sidebar-title">On this page</div>
                        <ol>
                            @foreach ($toc as $item)
                                <li class="{{ $item['level'] === 3 ? 'toc-3' : '' }}">
                                    <a href="#{{ $item['id'] }}">{{ $item['title'] }}</a>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    <div class="journal-sidebar-block">
                        <div class="journal-sidebar-title">Ready to grow?</div>
                        <p class="mt-3 text-xs leading-6 text-muted">Get a free growth audit from the team behind the journal.</p>
                        <x-button href="{{ route('home') }}#audit" variant="primary" block class="mt-4">
                            Request audit <span class="btn__icon" aria-hidden="true">↗</span>
                        </x-button>
                    </div>

                    @if ($categories->isNotEmpty())
                        <div class="journal-sidebar-block">
                            <div class="journal-sidebar-title">Categories</div>
                            <div class="mt-2">
                                @foreach ($categories as $category)
                                    <a href="{{ route('blog.category', $category->slug) }}" class="journal-sidebar-link">
                                        {{ $category->name }}
                                        <span>{{ $category->posts_count ?? '' }}</span>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </aside>
            </div>

            @if ($related->isNotEmpty())
                <div class="mt-20 border-t border-line pt-14">
                    <div class="flex flex-wrap items-end justify-between gap-5">
                        <div>
                            <div class="eyebrow"><span class="eyebrow-dot"></span> KEEP READING</div>
                            <h2 class="section-title mt-4">Related insights</h2>
                        </div>
                        <x-button href="{{ route('blog.index') }}" variant="ghost" underline>
                            All articles <span class="btn__icon" aria-hidden="true">↗</span>
                        </x-button>
                    </div>
                    <div class="journal-grid mt-10">
                        @foreach ($related as $item)
                            <article class="journal-card">
                                <a href="{{ $item->url() }}" class="journal-card-media" aria-hidden="true" tabindex="-1">
                                    @if ($item->featuredImageUrl())
                                        <img src="{{ $item->featuredImageUrl() }}" alt="{{ $item->image_alt ?: $item->title }}" loading="lazy" />
                                    @else
                                        <div class="journal-card-placeholder">✳</div>
                                    @endif
                                </a>
                                <div class="journal-card-body">
                                    <span class="post-tag">{{ $item->category?->name ?? 'Insights' }}</span>
                                    <h3 class="journal-card-title"><a href="{{ $item->url() }}">{{ $item->title }}</a></h3>
                                    <p class="journal-card-excerpt">{{ \Illuminate\Support\Str::limit($item->excerptText(), 120) }}</p>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
