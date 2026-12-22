@extends('layouts.admin')

@section('title', $question->exists ? 'Edit question' : 'New question')
@section('heading', $question->exists ? 'Edit question' : 'New question')
@section('subheading', $question->exists ? 'Last updated '.$question->updated_at?->diffForHumans() : 'Add a business question and a clear, citable answer.')

@section('content')
    <form method="post" action="{{ $question->exists ? route('admin.questions.update', $question) : route('admin.questions.store') }}" class="grid gap-5 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($question->exists)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div class="admin-card p-5">
                <div>
                    <label class="a-label" for="question">Question</label>
                    <input id="question" type="text" name="question" value="{{ old('question', $question->question) }}" required class="a-input text-lg" maxlength="255" placeholder="What should a business owner know about...?" />
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="slug">Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $question->slug) }}" class="a-input" maxlength="190" placeholder="auto-generated-from-question" />
                        <p class="mt-1 text-[10px] text-muted">Used for the question&rsquo;s own SEO-friendly URL.</p>
                    </div>
                    <div>
                        <label class="a-label" for="qa_category_id">Category</label>
                        <select id="qa_category_id" name="qa_category_id" class="a-input">
                            <option value="">Uncategorised</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('qa_category_id', $question->qa_category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[10px] text-muted"><a href="{{ route('admin.qa-categories.index') }}" class="text-orange">Manage categories</a></p>
                    </div>
                </div>

                <x-admin.rich-text-editor
                    name="answer"
                    label="Answer"
                    :value="old('answer', $question->answer)"
                    placeholder="Write a clear, helpful answer..."
                    help="Visual editor — clear, structured answers work best"
                    editor-label="Answer"
                    :rows="20"
                    class="mt-4"
                />
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">SEO &amp; sharing</h2>
                <p class="mt-1 text-[11px] text-muted">Optional &mdash; sensible defaults are generated from the question and answer.</p>

                <div class="mt-4">
                    <label class="a-label" for="meta_title">Meta title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $question->meta_title) }}" class="a-input" maxlength="190" />
                </div>

                <div class="mt-4">
                    <label class="a-label" for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="3" class="a-input" maxlength="300">{{ old('meta_description', $question->meta_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Publishing</h2>

                @if ($question->exists)
                    <div class="mt-4 flex items-center justify-between gap-2 border-b border-black/5 pb-4">
                        <span class="text-[11px] text-muted">Current status</span>
                        <span class="a-badge {{ $question->statusClasses() }}">{{ $question->statusLabel() }}</span>
                    </div>
                @endif

                <input type="hidden" name="is_published" value="0" />
                <label class="mt-4 flex items-start gap-2 text-xs">
                    <input type="checkbox" name="is_published" value="1" class="mt-0.5 h-4 w-4 accent-orange" @checked(old('is_published', $question->is_published)) />
                    <span>
                        <strong class="block font-semibold">Published</strong>
                        <span class="text-[10px] text-muted">Uncheck to keep the question hidden as a draft.</span>
                    </span>
                </label>

                <div class="mt-4">
                    <label class="a-label" for="sort_order">Display order</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $question->sort_order ?? 0) }}" class="a-input" />
                    <p class="mt-1 text-[10px] text-muted">Lower numbers appear first within a category.</p>
                </div>

                <div class="mt-5 flex gap-2">
                    <button type="submit" class="a-btn a-btn-orange flex-1"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    @if ($question->exists && $question->isLive())
                        <a href="{{ $question->url() }}" target="_blank" rel="noopener" class="a-btn a-btn-ghost" title="View public page"><i class="fa-solid fa-eye"></i></a>
                    @endif
                </div>

                <a href="{{ route('admin.questions.index') }}" class="mt-3 inline-block text-[11px] font-semibold text-muted hover:text-orange">Back to all questions</a>
            </div>
        </div>
    </form>
@endsection
