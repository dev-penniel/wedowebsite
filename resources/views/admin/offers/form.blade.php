@extends('layouts.admin')

@section('title', $offer->exists ? 'Edit offer' : 'New offer')
@section('heading', $offer->exists ? 'Edit offer' : 'New offer')
@section('subheading', $offer->exists ? 'Last updated '.$offer->updated_at?->diffForHumans() : 'Create a promotion or offer for the public website.')

@section('content')
    <form method="post" action="{{ $offer->exists ? route('admin.offers.update', $offer) : route('admin.offers.store') }}" enctype="multipart/form-data" class="grid gap-5 xl:grid-cols-[1fr_340px]">
        @csrf
        @if ($offer->exists)
            @method('PUT')
        @endif

        <div class="space-y-5">
            <div class="admin-card p-5">
                <div class="grid gap-4 md:grid-cols-[1fr_240px]">
                    <div>
                        <label class="a-label" for="title">Title</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $offer->title) }}" required class="a-input text-lg" placeholder="Offer headline" />
                    </div>
                    <div>
                        <label class="a-label" for="offer_category_id">Category</label>
                        <select id="offer_category_id" name="offer_category_id" class="a-input">
                            <option value="">Uncategorised</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('offer_category_id', $offer->offer_category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-[10px] text-muted"><a href="{{ route('admin.offer-categories.index') }}" class="text-orange">Manage categories</a></p>
                    </div>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="slug">Slug</label>
                    <input id="slug" type="text" name="slug" value="{{ old('slug', $offer->slug) }}" class="a-input" placeholder="auto-generated-from-title" />
                    <p class="mt-1 text-[10px] text-muted">Leave blank to generate a unique SEO-friendly slug from the title.</p>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="short_description">Short description</label>
                    <textarea id="short_description" name="short_description" rows="3" class="a-input" maxlength="600" placeholder="Short summary shown on offer cards and in search results.">{{ old('short_description', $offer->short_description) }}</textarea>
                </div>

                <div class="mt-4">
                    @php($editorBody = \App\Services\PostContent::toEditorHtml(old('body', $offer->body)))
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <label class="a-label" for="body">Offer description</label>
                        <div class="flex items-center gap-2">
                            <span class="text-[10px] text-muted">Visual editor &mdash; no Markdown needed</span>
                            <button type="button" class="a-btn a-btn-ghost a-btn-sm" data-post-editor-toggle hidden>
                                <i class="fa-solid fa-eye" aria-hidden="true"></i>
                                <span data-post-editor-toggle-label>Preview</span>
                            </button>
                        </div>
                    </div>
                    <div class="post-editor mt-1" data-post-editor>
                        <textarea id="body" name="body" rows="20" class="a-input post-editor__fallback font-mono text-[12.5px] leading-6" placeholder="Describe the offer...">{{ $editorBody }}</textarea>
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
                                    <button type="button" class="ql-clean" title="Clear formatting" aria-label="Clear formatting"></button>
                                </span>
                            </div>
                            <div id="post-editor-canvas" class="post-editor__canvas"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Terms &amp; conditions</h2>
                <p class="mt-1 text-[11px] text-muted">Optional. Shown in a dedicated section on the offer page. Markdown and rich HTML are supported.</p>
                <div class="mt-4">
                    <label class="a-label" for="terms_conditions">Terms and conditions</label>
                    <textarea id="terms_conditions" name="terms_conditions" rows="6" class="a-input" placeholder="List eligibility, redemption steps and any fine print.">{{ old('terms_conditions', $offer->terms_conditions) }}</textarea>
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">SEO &amp; sharing</h2>
                <p class="text-[11px] text-muted">Optional &mdash; sensible defaults are filled in automatically.</p>

                <div class="mt-4">
                    <label class="a-label" for="meta_title">Meta title</label>
                    <input id="meta_title" type="text" name="meta_title" value="{{ old('meta_title', $offer->meta_title) }}" class="a-input" maxlength="190" />
                </div>

                <div class="mt-4">
                    <label class="a-label" for="meta_description">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="2" class="a-input" maxlength="300">{{ old('meta_description', $offer->meta_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Publishing</h2>

                @if ($offer->exists)
                    <div class="mt-4 flex items-center justify-between gap-2 border-b border-black/5 pb-4">
                        <span class="text-[11px] text-muted">Current status</span>
                        <span class="a-badge {{ $offer->stateClasses() }}">{{ $offer->stateLabel() }}</span>
                    </div>
                @endif

                <input type="hidden" name="is_published" value="0" />
                <label class="mt-4 flex items-start gap-2 text-xs">
                    <input type="checkbox" name="is_published" value="1" class="mt-0.5 h-4 w-4 accent-orange" @checked(old('is_published', $offer->is_published)) />
                    <span>
                        <strong class="block font-semibold">Published</strong>
                        <span class="text-[10px] text-muted">Uncheck to save as a draft or unpublish a live offer.</span>
                    </span>
                </label>

                <div class="mt-4">
                    <label class="a-label" for="starts_at">Start date &amp; time</label>
                    <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $offer->starts_at?->format('Y-m-d\TH:i')) }}" class="a-input" />
                    <p class="mt-1 text-[10px] text-muted">A future start date makes a published offer Scheduled.</p>
                </div>

                <div class="mt-4">
                    <label class="a-label" for="expires_at">Expiry date &amp; time</label>
                    <input id="expires_at" type="datetime-local" name="expires_at" value="{{ old('expires_at', $offer->expires_at?->format('Y-m-d\TH:i')) }}" class="a-input" />
                    <p class="mt-1 text-[10px] text-muted">Once this passes the offer is automatically Expired and hidden from the public site.</p>
                </div>

                <div class="mt-5 flex gap-2">
                    <button type="submit" class="a-btn a-btn-orange flex-1"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                    @if ($offer->exists && $offer->isLive())
                        <a href="{{ $offer->url() }}" target="_blank" rel="noopener" class="a-btn a-btn-ghost" title="View public page"><i class="fa-solid fa-eye"></i></a>
                    @endif
                </div>

                @if ($offer->exists && $offer->enquiries_count > 0)
                    <p class="mt-3 text-[10px] text-muted">{{ $offer->enquiries_count }} {{ \Illuminate\Support\Str::plural('enquiry', $offer->enquiries_count) }} linked to this offer. <a href="{{ route('admin.offer-enquiries.index', ['offer' => $offer->id]) }}" class="text-orange">View enquiries</a></p>
                @endif
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Featured image</h2>
                <p class="mt-1 text-[11px] text-muted">Shown on offer cards and as a fallback banner.</p>

                @if ($offer->featuredImageUrl())
                    <img src="{{ $offer->featuredImageUrl() }}" alt="{{ $offer->featured_image_alt ?: $offer->title }}" class="mt-3 aspect-[16/10] w-full border border-black/10 object-cover" />
                @endif

                <div class="mt-4">
                    <label class="a-label" for="featured_upload">Upload image</label>
                    <input id="featured_upload" type="file" name="featured_upload" accept="image/*" class="a-input" />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="featured_image">Or image path</label>
                    <input id="featured_image" type="text" name="featured_image" value="{{ old('featured_image', $offer->featured_image) }}" class="a-input" placeholder="media/... or images/..." />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="featured_image_alt">Image alt text</label>
                    <input id="featured_image_alt" type="text" name="featured_image_alt" value="{{ old('featured_image_alt', $offer->featured_image_alt) }}" class="a-input" placeholder="Describe the image" />
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Banner image</h2>
                <p class="mt-1 text-[11px] text-muted">Wide promotional graphic at the top of the offer detail page.</p>

                @if ($offer->bannerImageUrl())
                    <img src="{{ $offer->bannerImageUrl() }}" alt="{{ $offer->banner_image_alt ?: $offer->title }}" class="mt-3 aspect-[16/8] w-full border border-black/10 object-cover" />
                @endif

                <div class="mt-4">
                    <label class="a-label" for="banner_upload">Upload image</label>
                    <input id="banner_upload" type="file" name="banner_upload" accept="image/*" class="a-input" />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="banner_image">Or image path</label>
                    <input id="banner_image" type="text" name="banner_image" value="{{ old('banner_image', $offer->banner_image) }}" class="a-input" placeholder="media/... or images/..." />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="banner_image_alt">Image alt text</label>
                    <input id="banner_image_alt" type="text" name="banner_image_alt" value="{{ old('banner_image_alt', $offer->banner_image_alt) }}" class="a-input" placeholder="Describe the banner" />
                </div>
            </div>

            <div class="admin-card p-5">
                <h2 class="font-display text-base font-semibold">Supporting image</h2>
                <p class="mt-1 text-[11px] text-muted">Optional secondary image shown within the offer content.</p>

                @if ($offer->supportingImageUrl())
                    <img src="{{ $offer->supportingImageUrl() }}" alt="{{ $offer->supporting_image_alt ?: $offer->title }}" class="mt-3 aspect-[16/10] w-full border border-black/10 object-cover" />
                @endif

                <div class="mt-4">
                    <label class="a-label" for="supporting_upload">Upload image</label>
                    <input id="supporting_upload" type="file" name="supporting_upload" accept="image/*" class="a-input" />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="supporting_image">Or image path</label>
                    <input id="supporting_image" type="text" name="supporting_image" value="{{ old('supporting_image', $offer->supporting_image) }}" class="a-input" placeholder="media/... or images/..." />
                </div>

                <div class="mt-3">
                    <label class="a-label" for="supporting_image_alt">Image alt text</label>
                    <input id="supporting_image_alt" type="text" name="supporting_image_alt" value="{{ old('supporting_image_alt', $offer->supporting_image_alt) }}" class="a-input" placeholder="Describe the image" />
                </div>

                <p class="mt-3 text-[10px] text-muted">Browse the <a href="{{ route('admin.media.index') }}" class="text-orange">media library</a> to copy an image path.</p>
            </div>
        </div>
    </form>
@endsection
