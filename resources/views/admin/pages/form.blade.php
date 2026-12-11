@extends('layouts.admin')

@section('title', $page->exists ? 'Edit page' : 'New page')
@section('heading', $page->exists ? 'Edit page' : 'New page')

@section('content')
    <form method="post" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" enctype="multipart/form-data" class="grid gap-5 xl:grid-cols-[1fr_320px]">
        @csrf
        @if ($page->exists) @method('PUT') @endif

        <div class="space-y-5">
            <div class="admin-card p-5">
                <div class="grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="title">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $page->title) }}" required class="a-input" />
                    </div>
                    <div>
                        <label class="a-label" for="slug">Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $page->slug) }}" class="a-input" placeholder="auto-generated" />
                    </div>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="subtitle">Subtitle</label>
                    <input id="subtitle" type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}" class="a-input" />
                </div>

                <div class="mt-4">
                    <div class="flex items-center justify-between">
                        <label class="a-label" for="body">Body</label>
                        <span class="text-[10px] text-muted">Markdown supported</span>
                    </div>
                    <textarea id="body" name="body" rows="20" class="a-input font-mono text-[12.5px] leading-6">{{ old('body', $page->body) }}</textarea>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">SEO</h2>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}" class="a-input" />
                    </div>
                    <div>
                        <label class="a-label" for="canonical_url">Canonical URL</label>
                        <input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url', $page->canonical_url) }}" class="a-input" />
                    </div>
                </div>
                <div class="mt-4">
                    <label class="a-label" for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" class="a-input">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>
                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="robots">Robots</label>
                        <input id="robots" type="text" name="robots" value="{{ old('robots', $page->robots) }}" class="a-input" />
                    </div>
                    <div>
                        <label class="a-label" for="schema_type">Schema type</label>
                        <input id="schema_type" type="text" name="schema_type" value="{{ old('schema_type', $page->schema_type) }}" class="a-input" />
                    </div>
                </div>
                <div class="mt-4">
                    <label class="a-label" for="og_upload">Share image</label>
                    <input id="og_upload" type="file" name="og_upload" accept="image/*" class="a-input" />
                    <input type="hidden" name="og_image" value="{{ old('og_image', $page->og_image) }}" />
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Settings</h2>

                <div class="mt-4">
                    <label class="a-label" for="template">Template</label>
                    <select id="template" name="template" class="a-input">
                        @foreach (['default' => 'Default', 'legal' => 'Legal'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('template', $page->template) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="sort_order">Sort order</label>
                    <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order) }}" min="0" class="a-input" />
                </div>

                <label class="mt-4 flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_published" value="1" class="h-4 w-4 accent-orange" @checked(old('is_published', $page->is_published ?? true)) /> Published
                </label>
                <label class="mt-2 flex items-center gap-2 text-xs">
                    <input type="checkbox" name="show_in_sitemap" value="1" class="h-4 w-4 accent-orange" @checked(old('show_in_sitemap', $page->show_in_sitemap ?? true)) /> Include in sitemap
                </label>
                <label class="mt-2 flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_home" value="1" class="h-4 w-4 accent-orange" @checked(old('is_home', $page->is_home)) /> Use as homepage
                </label>

                <div class="mt-5 flex gap-2">
                    <button class="a-btn a-btn-orange flex-1" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save page</button>
                    @if ($page->exists)
                        <a href="{{ route('page.show', $page->slug) }}" target="_blank" class="a-btn a-btn-ghost"><i class="fa-solid fa-eye"></i></a>
                    @endif
                </div>
            </div>
        </div>
    </form>
@endsection
