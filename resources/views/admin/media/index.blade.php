@extends('layouts.admin')

@section('title', 'Media')
@section('heading', 'Media library')
@section('subheading', 'Images and documents used across the site.')

@section('content')
    <div class="grid gap-5 xl:grid-cols-[1fr_320px]">
        <div class="admin-card p-5">
            <form method="get" action="{{ route('admin.media.index') }}" class="flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search files…" class="a-input" />
                <button class="a-btn a-btn-ghost" type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
            </form>

            <div class="mt-5 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
                @forelse ($media as $item)
                    <div class="group overflow-hidden border border-black/10 bg-white">
                        <div class="aspect-square bg-stone-100">
                            @if ($item->isImage())
                                <img src="{{ $item->url() }}" alt="{{ $item->alt }}" class="h-full w-full object-cover" loading="lazy" />
                            @else
                                <div class="flex h-full items-center justify-center text-3xl text-muted"><i class="fa-solid fa-file"></i></div>
                            @endif
                        </div>
                        <div class="p-2.5">
                            <div class="truncate text-[11px] font-semibold" title="{{ $item->filename }}">{{ $item->filename }}</div>
                            <div class="mt-0.5 flex items-center justify-between text-[10px] text-muted">
                                <span>{{ number_format($item->size / 1024, 0) }} KB</span>
                                <span>{{ $item->width ? $item->width.'×'.$item->height : '' }}</span>
                            </div>
                            <div class="mt-2 flex items-center gap-1.5">
                                <button type="button" class="a-btn a-btn-ghost a-btn-sm flex-1" onclick="navigator.clipboard.writeText('{{ $item->path }}'); this.textContent='Copied'">Copy path</button>
                                <form method="post" action="{{ route('admin.media.destroy', $item) }}" onsubmit="return confirm('Delete this file?')">
                                    @csrf @method('DELETE')
                                    <button class="a-btn a-btn-danger a-btn-sm"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full border border-dashed border-black/15 p-10 text-center text-sm text-muted">
                        No files uploaded yet.
                    </div>
                @endforelse
            </div>

            <div class="wedo-pagination mt-6">{{ $media->links('pagination.wedo') }}</div>
        </div>

        <div class="admin-card h-fit p-5">
            <h2 class="font-display text-base font-semibold">Upload files</h2>
            <p class="mt-1 text-[11px] text-muted">JPG, PNG, WebP, GIF, SVG, AVIF or PDF. Max 10 MB each.</p>

            <form method="post" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-4">
                @csrf
                <input type="file" name="files[]" multiple required accept="image/*,.pdf" class="a-input" />
                <button class="a-btn a-btn-orange mt-3 w-full justify-center" type="submit"><i class="fa-solid fa-upload"></i> Upload</button>
            </form>

            <div class="mt-5 border-t border-black/5 pt-4 text-[11px] leading-6 text-muted">
                <strong class="text-ink">Tip:</strong> copy a file path after uploading and paste it into a post's featured image or a settings image field.
            </div>
        </div>
    </div>
@endsection
