@extends('layouts.admin')

@section('title', 'Tags')
@section('heading', 'Tags')
@section('subheading', 'Fine-grained topics for the journal.')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.tags.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New tag</a>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead><tr><th>Name</th><th>Slug</th><th>Articles</th><th class="text-right">Actions</th></tr></thead>
            <tbody>
                @forelse ($tags as $tag)
                    <tr>
                        <td class="font-semibold">{{ $tag->name }}</td>
                        <td class="text-muted">/journal/tag/{{ $tag->slug }}</td>
                        <td>{{ $tag->posts_count }}</td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.tags.edit', $tag) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                <form method="post" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Delete this tag?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-12 text-center text-muted">No tags yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
