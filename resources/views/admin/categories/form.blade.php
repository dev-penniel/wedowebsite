@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'New category')
@section('heading', $category->exists ? 'Edit category' : 'New category')

@section('content')
    <form method="post" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="admin-card max-w-3xl p-6">
        @csrf
        @if ($category->exists) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $category->name) }}" required class="a-input" />
            </div>
            <div>
                <label class="a-label" for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="a-input" placeholder="auto-generated" />
            </div>
        </div>

        <div class="mt-4">
            <label class="a-label" for="description">Description</label>
            <textarea id="description" name="description" rows="4" class="a-input">{{ old('description', $category->description) }}</textarea>
        </div>

        <div class="mt-4 grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="meta_title">Meta title</label>
                <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" class="a-input" />
            </div>
            <div>
                <label class="a-label" for="meta_description">Meta description</label>
                <input id="meta_description" type="text" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}" class="a-input" />
            </div>
        </div>

        <label class="mt-5 flex items-center gap-2 text-xs">
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-orange" @checked(old('is_active', $category->is_active)) />
            Visible on the website
        </label>

        <div class="mt-6 flex gap-2">
            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save category</button>
            <a href="{{ route('admin.categories.index') }}" class="a-btn a-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
