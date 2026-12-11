<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(Request $request): View
    {
        $media = Media::query()
            ->when($request->query('q'), fn ($query, $term) => $query->where('filename', 'like', '%'.$term.'%')->orWhere('alt', 'like', '%'.$term.'%'))
            ->latest()
            ->paginate(24);

        return view('admin.media.index', ['media' => $media]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,svg,pdf,avif'],
        ]);

        $count = 0;

        foreach ($request->file('files', []) as $file) {
            $media->store($file, $request->user()->id);
            $count++;
        }

        return back()->with('status', $count.' file'.($count === 1 ? '' : 's').' uploaded.');
    }

    public function destroy(Media $media, MediaService $service): RedirectResponse
    {
        $service->delete($media);

        return back()->with('status', 'Media deleted.');
    }
}
