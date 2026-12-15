@extends('layouts.admin')

@section('title', $post->exists ? 'Edit article' : 'New article')
@section('heading', $post->exists ? 'Edit article' : 'New article')
@section('subheading', $post->exists ? 'Last updated '.$post->updated_at?->diffForHumans() : 'Draft a new journal entry.')

@section('content')
    <form method="post" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="grid gap-5 xl:grid-cols-[1fr_320px]">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div class="admin-card p-5">
                <div>
                    <label class="a-label" for="title">Title</label>
                    <input id="title" type="text" name="title" value="{{ old('title', $post->title) }}" required class="a-input text-lg" placeholder="Article headline" />
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="slug">Slug</label>
                        <input id="slug" type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="a-input" placeholder="auto-generated-from-title" />
                    </div>
                    <div>
                        <label class="a-label" for="category_id">Category</label>
                        <select id="category_id" name="category_id" class="a-input">
                            <option value="">Uncategorised</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="excerpt">Excerpt</label>
                    <textarea id="excerpt" name="excerpt" rows="3" class="a-input" placeholder="Short summary shown in listings and search results.">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>

                <div class="mt-4">
                    @php($editorBody = \App\Services\PostContent::toEditorHtml(old('body', $post->body)))
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="a-label" for="body">Body</label>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-muted">Visual editor &mdash; no Markdown needed</span>
                            <button type="button" class="a-btn a-btn-ghost a-btn-sm" data-post-editor-toggle hidden>
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                <span data-post-editor-toggle-label>Preview</span>
                            </button>
                        </div>
                    </div>
                    <div class="post-editor mt-1" data-post-editor>
                        <textarea id="body" name="body" rows="22" class="a-input post-editor__fallback font-mono text-[12.5px] leading-6" placeholder="Write your article...">{{ $editorBody }}</textarea>
                        <div class="post-editor__shell" hidden>
                            <div id="post-editor-toolbar" class="post-editor__toolbar" role="toolbar" aria-label="Text formatting">
                                <span class="ql-formats">
                                    <button type="button" class="ql-undo" title="Undo" aria-label="Undo"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
                                    <button type="button" class="ql-redo" title="Redo" aria-label="Redo"><i class="fa-solid fa-rotate-right" aria-hidden="true"></i></button>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-header" value="2" title="Heading 2" aria-label="Heading 2">H2</button>
                                    <button type="button" class="ql-header" value="3" title="Heading 3" aria-label="Heading 3">H3</button>
                                    <button type="button" class="ql-header" value="4" title="Heading 4" aria-label="Heading 4">H4</button>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-bold" title="Bold" aria-label="Bold"></button>
                                    <button type="button" class="ql-italic" title="Italic" aria-label="Italic"></button>
                                    <button type="button" class="ql-underline" title="Underline" aria-label="Underline"></button>
                                    <button type="button" class="ql-strike" title="Strikethrough" aria-label="Strikethrough"></button>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-blockquote" title="Blockquote" aria-label="Blockquote"></button>
                                    <button type="button" class="ql-code-block" title="Code block" aria-label="Code block"></button>
                                    <button type="button" class="ql-list" value="ordered" title="Numbered list" aria-label="Numbered list"></button>
                                    <button type="button" class="ql-list" value="bullet" title="Bulleted list" aria-label="Bulleted list"></button>
                                </span>
                                <span class="ql-formats">
                                    <button type="button" class="ql-link" title="Link" aria-label="Insert or edit link"></button>
                                    <button type="button" class="ql-image" title="Image" aria-label="Insert image"></button>
                                    <button type="button" class="ql-divider" title="Horizontal divider" aria-label="Insert horizontal divider"><i class="fa-solid fa-minus" aria-hidden="true"></i></button>
                                    <button type="button" class="ql-clean" title="Clear formatting" aria-label="Clear formatting"></button>
                                </span>
                            </div>
                            <div id="post-editor-canvas" class="post-editor__canvas"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">SEO & sharing</h2>
                <p class="text-[11px] text-muted">Every field is optional — sensible defaults are filled in automatically.</p>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="meta_title">Meta title</label>
                        <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="a-input" maxlength="190" />
                    </div>
                    <div>
                        <label class="a-label" for="canonical_url">Canonical URL</label>
                        <input id="canonical_url" type="url" name="canonical_url" value="{{ old('canonical_url', $post->canonical_url) }}" class="a-input" placeholder="https://…" />
                    </div>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" class="a-input" maxlength="300">{{ old('meta_description', $post->meta_description) }}</textarea>
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="og_title">Social title</label>
                        <input id="og_title" type="text" name="og_title" value="{{ old('og_title', $post->og_title) }}" class="a-input" />
                    </div>
                    <div>
                        <label class="a-label" for="og_image">Social image path</label>
                        <input id="og_image" type="text" name="og_image" value="{{ old('og_image', $post->og_image) }}" class="a-input" placeholder="media/… or images/…" />
                    </div>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="og_description">Social description</label>
                    <textarea id="og_description" name="og_description" rows="2" class="a-input" maxlength="300">{{ old('og_description', $post->og_description) }}</textarea>
                </div>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    <div>
                        <label class="a-label" for="robots">Robots</label>
                        <select id="robots" name="robots" class="a-input">
                            @foreach (['index,follow', 'noindex,follow', 'index,nofollow', 'noindex,nofollow'] as $robots)
                                <option value="{{ $robots }}" @selected(old('robots', $post->robots) === $robots)>{{ $robots }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="a-label" for="schema_type">Schema type</label>
                        <input id="schema_type" type="text" name="schema_type" value="{{ old('schema_type', $post->schema_type ?: 'BlogPosting') }}" class="a-input" />
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Publishing</h2>

                <div class="mt-4">
                    <label class="a-label" for="status">Status</label>
                    <select id="status" name="status" class="a-input">
                        <option value="draft" @selected(old('status', $post->status) === 'draft')>Draft</option>
                        <option value="published" @selected(old('status', $post->status) === 'published')>Published</option>
                        <option value="scheduled" @selected(old('status', $post->status) === 'scheduled')>Scheduled</option>
                    </select>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="published_at">Publish date & time</label>
                    <input id="published_at" type="datetime-local" name="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="a-input" />
                </div>

                <div class="mt-4">
                    <label class="a-label" for="author_id">Author</label>
                    <select id="author_id" name="author_id" class="a-input">
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" @selected((string) old('author_id', $post->author_id) === (string) $author->id)>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="tags_input">Tags</label>
                    <input id="tags_input" type="text" name="tags_input" value="{{ old('tags_input', $tagsInput ?? '') }}" class="a-input" placeholder="seo, analytics, growth" />
                    <p class="mt-1 text-[10px] text-muted">Comma-separated. New tags are created automatically.</p>
                </div>

                <label class="mt-4 flex items-center gap-2 text-xs">
                    <input type="checkbox" name="is_featured" value="1" class="h-4 w-4 accent-orange" @checked(old('is_featured', $post->is_featured)) />
                    Feature on journal index
                </label>
                <label class="mt-2 flex items-center gap-2 text-xs">
                    <input type="checkbox" name="show_in_sitemap" value="1" class="h-4 w-4 accent-orange" @checked(old('show_in_sitemap', $post->show_in_sitemap ?? true)) />
                    Include in sitemap
                </label>

                <div class="mt-5 flex gap-2">
                    <button type="submit" class="a-btn a-btn-orange flex-1"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    @if ($post->exists)
                        <a href="{{ $post->url() }}" target="_blank" class="a-btn a-btn-ghost"><i class="fa-solid fa-eye"></i></a>
                    @endif
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Featured image</h2>

                @if ($post->featuredImageUrl())
                    <img src="{{ $post->featuredImageUrl() }}" alt="{{ $post->image_alt ?: $post->title }}" class="mt-3 aspect-[16/10] w-full object-cover" />
                @endif

                <div class="mt-4">
                    <label class="a-label" for="featured_upload">Upload image</label>
                    <input id="featured_upload" type="file" name="featured_upload" accept="image/*" class="a-input" />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="featured_image">Or image path</label>
                    <input id="featured_image" type="text" name="featured_image" value="{{ old('featured_image', $post->featured_image) }}" class="a-input" placeholder="media/… or images/…" />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="image_alt">Image alt text</label>
                    <input id="image_alt" type="text" name="image_alt" value="{{ old('image_alt', $post->image_alt) }}" class="a-input" placeholder="Describe the image" />
                </div>

                <p class="mt-2 text-[10px] text-muted">Browse the <a href="{{ route('admin.media.index') }}" class="text-orange">media library</a> to copy a path.</p>
            </div>
        </div>
    </form>
@endsection
