<details class="qa-item" id="{{ $question->slug }}">
    <summary class="qa-item__summary">
        <span class="qa-item__badge" aria-hidden="true">Q</span>
        <span class="qa-item__question">{{ $question->question }}</span>
        <span class="qa-item__toggle" aria-hidden="true"><i class="fa-solid fa-chevron-down"></i></span>
    </summary>
    <div class="qa-item__answer">
        <div class="qa-item__answer-label">Answer</div>
        <div class="prose-wedo qa-prose">{!! $question->answerHtml() !!}</div>
        <div class="qa-item__footer">
            @if ($question->category && $question->category->is_active)
                <a href="{{ $question->category->url() }}" class="qa-item__category">
                    <i class="fa-solid fa-folder-open" aria-hidden="true"></i> {{ $question->category->name }}
                </a>
            @else
                <span class="qa-item__category"><i class="fa-solid fa-folder-open" aria-hidden="true"></i> General</span>
            @endif
            <a href="{{ $question->url() }}" class="qa-item__permalink">
                Read full answer <span aria-hidden="true">&rarr;</span>
            </a>
        </div>
    </div>
</details>
