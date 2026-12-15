<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\MediaService;
use App\Services\PostContent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $posts = Post::query()
            ->with(['author', 'category'])
            ->search($request->query('q'))
            ->when($request->query('status'), fn ($query, $status) => $query->where('status', $status))
            ->when($request->query('category'), fn ($query, $category) => $query->where('category_id', $category))
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.posts.index', [
            'posts' => $posts,
            'categories' => Category::orderBy('name')->get(),
            'statuses' => [
                Post::STATUS_DRAFT => 'Draft',
                Post::STATUS_PUBLISHED => 'Published',
                Post::STATUS_SCHEDULED => 'Scheduled',
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.form', [
            'post' => new Post(['status' => Post::STATUS_DRAFT, 'robots' => 'index,follow']),
            'categories' => Category::orderBy('name')->get(),
            'authors' => User::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request);
        $data['author_id'] = $request->input('author_id') ?: $request->user()->id;
        $data['featured_image'] = $this->featuredImage($request, $media, $data['featured_image'] ?? null);

        $post = Post::create($data);
        $this->syncTags($post, $request->input('tags_input'));

        return redirect()->route('admin.posts.edit', $post)->with('status', 'Article saved.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.form', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
            'authors' => User::orderBy('name')->get(),
            'tags' => Tag::orderBy('name')->get(),
            'tagsInput' => $post->tags->pluck('name')->implode(', '),
        ]);
    }

    public function update(Request $request, Post $post, MediaService $media): RedirectResponse
    {
        $data = $this->validated($request, $post);
        $data['author_id'] = $request->input('author_id') ?: $post->author_id;
        $data['featured_image'] = $this->featuredImage($request, $media, $data['featured_image'] ?? $post->featured_image);

        $post->update($data);
        $this->syncTags($post, $request->input('tags_input'));

        return back()->with('status', 'Article updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', 'Article deleted.');
    }

    public function toggle(Post $post): RedirectResponse
    {
        $post->update([
            'status' => $post->status === Post::STATUS_PUBLISHED ? Post::STATUS_DRAFT : Post::STATUS_PUBLISHED,
            'published_at' => $post->published_at ?? now(),
        ]);

        return back()->with('status', $post->status === Post::STATUS_PUBLISHED ? 'Article published.' : 'Article moved to draft.');
    }

    protected function validated(Request $request, ?Post $post = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', Rule::unique('posts', 'slug')->ignore($post?->id)],
            'excerpt' => ['nullable', 'string', 'max:600'],
            'body' => ['required', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED, Post::STATUS_SCHEDULED])],
            'published_at' => ['nullable', 'date'],
            'featured_image' => ['nullable', 'string', 'max:2048'],
            'featured_upload' => ['nullable', 'image', 'max:5120'],
            'image_alt' => ['nullable', 'string', 'max:190'],
            'meta_title' => ['nullable', 'string', 'max:190'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'og_title' => ['nullable', 'string', 'max:190'],
            'og_description' => ['nullable', 'string', 'max:300'],
            'og_image' => ['nullable', 'string', 'max:2048'],
            'canonical_url' => ['nullable', 'url', 'max:2048'],
            'robots' => ['required', 'string', 'max:40'],
            'schema_type' => ['nullable', 'string', 'max:60'],
            'is_featured' => ['boolean'],
            'show_in_sitemap' => ['boolean'],
        ]);

        unset($data['featured_upload']);

        $data['body'] = PostContent::forStorage($data['body']);

        if (! PostContent::hasContent($data['body'])) {
            throw ValidationException::withMessages([
                'body' => 'Write some content for the article body.',
            ]);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['show_in_sitemap'] = $request->boolean('show_in_sitemap');

        if ($data['status'] === Post::STATUS_SCHEDULED && blank($data['published_at'] ?? null)) {
            $data['published_at'] = now()->addDay();
        }

        return $data;
    }

    protected function featuredImage(Request $request, MediaService $media, ?string $current): ?string
    {
        if ($request->hasFile('featured_upload')) {
            return $media->store($request->file('featured_upload'), $request->user()->id)->path;
        }

        return $current;
    }

    protected function syncTags(Post $post, ?string $input): void
    {
        $names = collect(explode(',', (string) $input))
            ->map(fn ($name) => trim($name))
            ->filter()
            ->unique(fn ($name) => strtolower($name))
            ->take(15);

        $ids = $names->map(function (string $name) {
            return Tag::firstOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($name)],
                ['name' => $name]
            )->id;
        });

        $post->tags()->sync($ids->all());
    }
}
