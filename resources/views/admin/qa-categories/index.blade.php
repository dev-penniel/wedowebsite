@extends('layouts.admin')

@section('title', 'Q&A categories')
@section('heading', 'Q&A categories')
@section('subheading', 'Group questions and answers into clear topical categories.')

@section('content')
    <div class="flex justify-end">
        <a href="{{ route('admin.qa-categories.create') }}" class="a-btn a-btn-primary"><i class="fa-solid fa-plus"></i> New category</a>
    </div>

    <div class="admin-card mt-5 overflow-x-auto">
        <table class="a-table">
            <thead>
                <tr><th>Name</th><th>Public URL</th><th>Questions</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td>
                            <div class="font-semibold">{{ $category->name }}</div>
                            <div class="text-[11px] text-muted">{{ \Illuminate\Support\Str::limit($category->description, 70) }}</div>
                        </td>
                        <td class="text-muted">/questions/category/{{ $category->slug }}</td>
                        <td>{{ $category->questions_count }}</td>
                        <td>{{ $category->sort_order }}</td>
                        <td><span class="a-badge {{ $category->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' }}">{{ $category->is_active ? 'Active' : 'Hidden' }}</span></td>
                        <td>
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('admin.qa-categories.edit', $category) }}" class="a-btn a-btn-ghost a-btn-sm">Edit</a>
                                <form method="post" action="{{ route('admin.qa-categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Questions in it will become uncategorised.')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="py-12 text-center text-muted">No Q&amp;A categories yet. <a href="{{ route('admin.qa-categories.create') }}" class="text-orange">Create the first one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
