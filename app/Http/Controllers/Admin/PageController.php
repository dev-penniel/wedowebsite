<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', [
            'pages' => Page::orderBy('sort_order')->orderBy('title')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.pages.form', [
            'page' => new Page([
                'is_published' => true,
                'show_in_sitemap' => true,
                'robots' => 'index,follow',
                'schema_type' => 'WebPage',
            ]),
        ]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title']);
        $data['og_image'] = $this->image($request, $media, $data['og_image'] ?? null);

        $page = Page::create($data);

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page created.');
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', ['page' => $page]);
    }

    public function update(Request $request, Page $page, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request, $page);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: $data['title'], $page->id);
        $data['og_image'] = $this->image($request, $media, $data['og_image'] ?? $page->og_image);

        $page->update($data);

        return back()->with('status', 'Page updated.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        if ($page->is_home) {
            return back()->withErrors(['page' => 'The homepage page cannot be deleted.']);
        }

        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
    }

    protected function validated(Request $request, ?Page $page = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('pages', 'slug')->ignore($page?->id)],
            'subtitle' => ['nullable', 'string', 'max:300'],
            'body' => ['nullable', 'string'],
            'template' => ['required', 'string', 'max:60'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_title' => ['nullable', 'string', 'max:190'],
            'og_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:2048'],
            'og_upload' => ['nullable', 'image', 'max:5120'],
            'canonical_url' => ['nullable', 'url', 'max:2048'],
            'robots' => ['required', 'string', 'max:40'],
            'schema_type' => ['nullable', 'string', 'max:60'],
            'is_published' => ['boolean'],
            'is_home' => ['boolean'],
            'show_in_sitemap' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        unset($data['og_upload']);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_home'] = $request->boolean('is_home');
        $data['show_in_sitemap'] = $request->boolean('show_in_sitemap');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    protected function image(Request $request, MediaService $media, ?string $current): ?string
    {
        if ($request->hasFile('og_upload')) {
            return $media->store($request->file('og_upload'), $request->user()->id)->path;
        }

        return $current;
    }

    protected function uniqueSlug(string $value, ?int $ignore = null): string
    {
        $base = Str::slug($value) ?: 'page';
        $slug = $base;
        $i = 2;

        while (Page::where('slug', $slug)->when($ignore, fn ($q) => $q->whereKeyNot($ignore))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
