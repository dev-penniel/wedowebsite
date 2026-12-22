@extends('layouts.site')

@section('content')
    <section class="journal-hero qa-hero qa-detail-hero">
        <div class="journal-hero-glow" aria-hidden="true"></div>
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <nav class="qa-breadcrumb" aria-label="Breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('qa.index') }}">Q&amp;A</a>
                @if ($question->category && $question->category->is_active)
                    <span aria-hidden="true">/</span>
                    <a href="{{ $question->category->url() }}">{{ $question->category->name }}</a>
                @endif
            </nav>

            <h1 class="journal-title qa-question-title mt-7">{{ $question->question }}</h1>

            <div class="qa-detail-meta">
                @if ($question->category && $question->category->is_active)
                    <a href="{{ $question->category->url() }}" class="qa-hero-chip">
                        <i class="fa-solid fa-folder-open" aria-hidden="true"></i> {{ $question->category->name }}
                    </a>
                @endif
                <span class="qa-hero-chip">
                    <i class="fa-regular fa-clock" aria-hidden="true"></i>
                    Updated {{ $question->updated_at?->format('j M Y') }}
                </span>
            </div>
        </div>
    </section>

    <section class="section-pad qa-section">
        <div class="mx-auto max-w-[1280px] px-5 md:px-10 xl:px-16">
            <div class="qa-detail-layout">
                <article class="qa-detail-main">
                    <div class="qa-answer-card">
                        <div class="qa-answer-kicker">
                            <span class="qa-item__badge" aria-hidden="true">A</span>
                            <span>Answer</span>
                        </div>
                        <div id="answer" class="prose-wedo qa-prose qa-answer">{!! $answerHtml !!}</div>
                    </div>

                    <div class="qa-detail-actions">
                        <x-button href="{{ route('qa.index') }}" variant="ghost" underline>
                            <span class="btn__icon" aria-hidden="true">&larr;</span> All questions
                        </x-button>
                        <x-button href="{{ route('home') }}#audit" variant="primary">
                            Request a free audit <span class="btn__icon" aria-hidden="true">&rarr;</span>
                        </x-button>
                    </div>
                </article>

                <aside class="qa-aside">
                    @if ($related->isNotEmpty())
                        <div class="qa-aside-card">
                            <div class="journal-sidebar-title">Related questions</div>
                            <div class="qa-related-list">
                                @foreach ($related as $item)
                                    <a href="{{ $item->url() }}">{{ $item->question }}</a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="qa-aside-card">
                        <div class="journal-sidebar-title">Browse categories</div>
                        <nav class="qa-aside-list" aria-label="Q&amp;A categories">
                            @foreach ($categories as $category)
                                <a href="{{ $category->url() }}" class="{{ $question->category?->is($category) ? 'is-active' : '' }}">
                                    <span>{{ $category->name }}</span>
                                    <span>{{ $category->questions_count }}</span>
                                </a>
                            @endforeach
                        </nav>
                    </div>

                    <div class="qa-aside-card qa-aside-card--cta">
                        <div class="journal-sidebar-title">Still have a question?</div>
                        <p class="mt-3 text-xs leading-6 text-muted">Request a free digital and website health check and our team will help you find the right next step.</p>
                        <x-button href="{{ route('home') }}#audit" variant="primary" block class="mt-4">
                            Request a free audit <span class="btn__icon" aria-hidden="true">&rarr;</span>
                        </x-button>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
