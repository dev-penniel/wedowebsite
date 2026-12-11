@extends('layouts.admin')

@section('title', 'Pages')
@section('heading', 'Pages')
@section('subheading', 'Static content, legal pages and the URL structure.')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.pages.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New page</a>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Page</th><th>URL</th><th>Status</th><th>Updated</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($pages as $page)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $page->title }}</div>
                            <div class="text-[11px] text-muted">{{ $page->subtitle }}</div>
                        </td>
                        <td class="text-muted">/{{ $page->slug }}</td>
                        <td>
                            <span class="a-badge {{ $page->is_published ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">{{ $page->is_published ? 'Published' : 'Draft' }}</span>
                            @if ($page->is_home)
                                <span class="a-badge bg-orange-100 text-orange-800">Homepage</span>
                            @endif
                        </td>
                        <td class="text-muted">{{ $page->updated_at?->format('j M Y') }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="a-btn a-btn-ghost a-btn-sm"><i class="fa-solid fa-eye"></i></a>
                                <a href="{{ route('admin.pages.edit', $page) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                <form method="post" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Delete this page?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-12 text-center text-muted">No pages yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
