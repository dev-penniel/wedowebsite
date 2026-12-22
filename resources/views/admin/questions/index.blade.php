@extends('layouts.admin')

@section('title', 'Questions & Answers')
@section('heading', 'Questions & Answers')
@section('subheading', 'Manage the business questions and answers shown on the public Q&A page.')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="get" action="{{ route('admin.questions.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search questions..." class="a-input w-52" />
            <select name="status" class="a-input w-40">
                <option value="">All statuses</option>
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="category" class="a-input w-44">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <button class="a-btn a-btn-ghost" type="submit" title="Filter"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.qa-categories.index') }}" class="a-btn a-btn-ghost"><i class="fa-solid fa-layer-group"></i> Categories</a>
            <a href="{{ route('admin.questions.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New question</a>
        </div>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead>
                <tr>
                    <th>Question</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Order</th>
                    <th>Updated</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($questions as $question)
                    <tr>
                        <td>
                            <a href="{{ route('admin.questions.edit', $question) }}" class="font-semibold hover:text-orange">{{ \Illuminate\Support\Str::limit($question->question, 90) }}</a>
                            <div class="text-[11px] text-muted">/questions/{{ $question->slug }}</div>
                        </td>
                        <td class="text-muted">{{ $question->category?->name ?? 'Uncategorised' }}</td>
                        <td><span class="a-badge {{ $question->statusClasses() }}">{{ $question->statusLabel() }}</span></td>
                        <td class="text-muted">{{ $question->sort_order }}</td>
                        <td class="whitespace-nowrap text-muted">{{ $question->updated_at?->format('j M Y H:i') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                @if ($question->isLive())
                                    <a href="{{ $question->url() }}" target="_blank" rel="noopener" class="a-btn a-btn-ghost a-btn-sm" title="View public page"><i class="fa-solid fa-eye"></i></a>
                                @endif
                                <form method="post" action="{{ route('admin.questions.toggle', $question) }}">
                                    @csrf
                                    <button class="a-btn a-btn-ghost a-btn-sm" title="{{ $question->is_published ? 'Move to draft' : 'Publish' }}">
                                        <i class="fa-solid {{ $question->is_published ? 'fa-pause' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.questions.edit', $question) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                <form method="post" action="{{ route('admin.questions.destroy', $question) }}" onsubmit="return confirm('Delete this question permanently?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm" title="Delete"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center text-muted">No questions found. <a href="{{ route('admin.questions.create') }}" class="text-orange">Create the first question</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="wedo-pagination mt-6">{{ $questions->links('pagination.wedo') }}</div>
@endsection
