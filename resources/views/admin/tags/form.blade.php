@extends('layouts.admin')

@section('title', $tag->exists ? 'Edit tag' : 'New tag')
@section('heading', $tag->exists ? 'Edit tag' : 'New tag')

@section('content')
    <form method="post" action="{{ $tag->exists ? route('admin.tags.update', $tag) : route('admin.tags.store') }}" class="admin-card max-w-2xl p-6">
        @csrf
        @if ($tag->exists) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="a-label" for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $tag->name) }}" required class="a-input" />
            </div>
            <div>
                <label class="a-label" for="slug">Slug</label>
                <input id="slug" type="text" name="slug" value="{{ old('slug', $tag->slug) }}" class="a-input" placeholder="auto-generated" />
            </div>
        </div>

        <div class="mt-4">
            <label class="a-label" for="description">Description</label>
            <textarea id="description" name="description" rows="3" class="a-input">{{ old('description', $tag->description) }}</textarea>
        </div>

        <div class="mt-6 flex gap-2">
            <button class="a-btn a-btn-orange" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save tag</button>
            <a href="{{ route('admin.tags.index') }}" class="a-btn a-btn-ghost">Cancel</a>
        </div>
    </form>
@endsection
