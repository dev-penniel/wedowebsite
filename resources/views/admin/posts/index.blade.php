@extends('layouts.admin')

@section('title', 'Journal')
@section('heading', 'Journal')
@section('subheading', 'Create, schedule and publish articles.')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="get" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search articles…" class="a-input w-52" />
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
            <button class="a-btn a-btn-ghost" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
        <a href="{{ route('admin.posts.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New article</a>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead>
                <tr><th>Article</th><th>Category</th><th>Status</th><th>Published</th><th>Views</th><th class="text-right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>
                            <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold hover:text-orange">{{ $post->title }}</a>
                            <div class="text-[11px] text-muted">By {{ $post->author?->name }} · {{ $post->readingMinutes() }} min read</div>
                        </td>
                        <td class="text-muted">{{ $post->category?->name ?? '—' }}</td>
                        <td><span class="a-badge {{ $post->statusClasses() }}">{{ $post->statusLabel() }}</span></td>
                        <td class="whitespace-nowrap text-muted">{{ $post->published_at?->format('j M Y H:i') ?? '—' }}</td>
                        <td>{{ number_format($post->views) }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ $post->url() }}" target="_blank" class="a-btn a-btn-ghost a-btn-sm" title="View"><i class="fa-solid fa-eye"></i></a>
                                <form method="post" action="{{ route('admin.posts.toggle', $post) }}">
                                    @csrf
                                    <button class="a-btn a-btn-ghost a-btn-sm" title="{{ $post->status === 'published' ? 'Unpublish' : 'Publish' }}">
                                        <i class="fa-solid {{ $post->status === 'published' ? 'fa-pause' : 'fa-play' }}"></i>
                                    </button>
                                </form>
                                <a href="{{ route('admin.posts.edit', $post) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                <form method="post" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this article permanently?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-muted">No articles found. <a href="{{ route('admin.posts.create') }}" class="text-orange">Write the first one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="wedo-pagination mt-6">{{ $posts->links('pagination.wedo') }}</div>
@endsection
