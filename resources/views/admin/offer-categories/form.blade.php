@extends('layouts.admin')

@section('title', $category->exists ? 'Edit offer category' : 'New offer category')
@section('heading', $category->exists ? 'Edit offer category' : 'New offer category')

@section('content')
    <form method="post" action="{{ $category->exists ? route('admin.offer-categories.update', $category) : route('admin.offer-categories.store') }}" class="admin-card max-w-3xl p-6">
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
            <textarea id="description" name="description" rows="4" class="a-input" maxlength="600">{{ old('description', $category->description) }}</textarea>
        </div>

        <label class="mt-5 flex items-center gap-2 text-xs">
            <input type="hidden" name="is_active" value="0" />
            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 accent-orange" @checked(old('is_active', $category->is_active)) />
            Visible on the website
        </label>

        <div class="mt-6 flex gap-2">
            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save category</button>
            <a href="{{ route('admin.offer-categories.index') }}" class="a-btn a-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
