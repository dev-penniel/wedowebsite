@extends('layouts.site')

@section('content')
    <section class="page-hero">
        <div class="relative mx-auto max-w-[1440px] px-5 md:px-10 xl:px-16">
            <nav class="flex flex-wrap items-center gap-2 text-[11px] text-white/45" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                <span aria-hidden="true">/</span>
                <span class="text-white/70">{{ $page->title }}</span>
            </nav>
            <h1 class="page-title mt-6">{{ $page->title }}</h1>
            @if ($page->subtitle)
                <p class="page-subtitle">{{ $page->subtitle }}</p>
            @endif
        </div>
    </section>

    <section class="section-pad">
        <div class="mx-auto max-w-[900px] px-5 md:px-10">
            <div class="prose-wedo">
                {!! $html !!}
            </div>

            <div class="mt-16 border-t border-line pt-8 text-xs text-muted">
                Last updated {{ $page->updated_at?->format('j F Y') }}.
            </div>
        </div>
    </section>
@endsection
