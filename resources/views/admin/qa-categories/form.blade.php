@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Q&A category' : 'New Q&A category')
@section('heading', $category->exists ? 'Edit Q&A category' : 'New Q&A category')

@section('content')
    <form method="post" action="{{ $category->exists ? route('admin.qa-categories.update', $category) : route('admin.qa-categories.store') }}" class="admin-card max-w-3xl p-6">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required class="a-input" maxlength="120" />
            </div>
            <div>
                <label class="a-label" for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="a-input" maxlength="120" placeholder="auto-generated" />
            </div>
        </div>

        <div class="mt-4">
            <label class="a-label" for="description">Description</label>
            <textarea id="description" name="description" rows="4" class="a-input" maxlength="600">{{ old('description', $category->description) }}</textarea>
            <p class="mt-1 text-[10px] text-muted">Shown as the category page introduction and used in search snippets.</p>
        </div>

        <div class="mt-4 max-w-xs">
            <label class="a-label" for="sort_order">Display order</label>
            <input id="sort_order" type="number" name="sort_order" min="0" max="9999" value="{{ old('sort_order', $category->sort_order ?? 0) }}" class="a-input" />
        </div>

        <label class="mt-5 flex items-center gap-2 text-xs">
            <input type="hidden" name="is_active" value="0" />
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-orange" @checked(old('is_active', $category->is_active)) />
            Visible on the website
        </label>

        <div class="mt-6 flex gap-2">
            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save category</button>
            <a href="{{ route('admin.qa-categories.index') }}" class="a-btn a-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
