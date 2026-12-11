@extends('layouts.site')

@section('content')
    @php
        $title = (string) setting('hosting.title');
        $highlight = (string) setting('hosting.highlight');
        $highlighted = $highlight !== '' && str_contains($title, $highlight)
            ? str_replace($highlight, '<span>'.$highlight.'</span>', e($title))
            : e($title);
    @endphp

    <main id="main" class="hosting-main">
        <section class="hosting-wrap">
            <div class="hosting-grid">
                <div>
                    <div class="hosting-kicker"><i class="fa-solid fa-circle"></i> {{ setting('hosting.eyebrow') }}</div>
                    <h1 class="hosting-title">{!! $highlighted !!}</h1>
                    <p class="hosting-copy">{{ setting('hosting.copy') }}</p>
                    <div class="hosting-note">
                        <i class="fa-solid fa-hourglass-half"></i>
                        <span>
                            <strong class="text-ink">{{ setting('hosting.note_title') }}</strong><br />
                            {{ setting('hosting.note_copy') }}
                        </span>
                    </div>
                </div>

                <livewire:hosting-form />
            </div>
        </section>
    </main>
@endsection
