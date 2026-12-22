<?php

namespace App\Http\Controllers\Blog;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use App\Services\PostContent;
use App\Support\Seo\SeoData;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $query = Post::query()->visible()->with(['author', 'category', 'tags']);

        $search = trim((string) $request->query('q'));
        $query->search($search);

        $posts = $query->latest('published_at')->paginate((int) setting('blog.per_page', 9))->withQueryString();
        $featured = Post::query()->visible()->with(['author', 'category'])->featured()->latest('published_at')->first();

        $seo = SeoData::forArchive(
            $search !== ''
                ? 'Search: '.$search.' '.setting('seo.title_suffix')
                : setting('blog.title').' '.setting('seo.title_suffix'),
            setting('blog.description'),
            route('blog.index')
        );

        if ($search !== '') {
            $seo->robots = 'noindex,follow';
        }

        return view('blog.index', [
            'seo' => $seo,
            'posts' => $posts,
            'featured' => $featured,
            'search' => $search,
            'categories' => Category::query()->active()->withCount(['posts' => fn ($q) => $q->visible()])->orderBy('name')->get(),
            'tags' => Tag::query()->withCount(['posts' => fn ($q) => $q->visible()])->orderBy('name')->get(),
        ]);
    }

    public function category(Category $category): View
    {
        abort_unless($category->is_active, 404);

        $posts = $category->posts()
            ->visible()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at')
            ->paginate((int) setting('blog.per_page', 9));

        $seo = SeoData::forArchive(
            ($category->meta_title ?: $category->name).' '.setting('seo.title_suffix'),
            $category->meta_description ?: $category->description,
            route('blog.category', $category->slug)
        );

        return view('blog.index', [
            'seo' => $seo,
            'posts' => $posts,
            'featured' => null,
            'search' => '',
            'activeCategory' => $category,
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'archiveHeading' => $category->name,
            'archiveDescription' => $category->description,
        ]);
    }

    public function tag(Tag $tag): View
    {
        $posts = $tag->posts()
            ->visible()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at')
            ->paginate((int) setting('blog.per_page', 9));

        $seo = SeoData::forArchive(
            'Articles tagged “'.$tag->name.'” '.setting('seo.title_suffix'),
            $tag->description ?: 'Articles tagged '.$tag->name.' from the WeDo Collective journal.',
            route('blog.tag', $tag->slug)
        );

        return view('blog.index', [
            'seo' => $seo,
            'posts' => $posts,
            'featured' => null,
            'search' => '',
            'activeTag' => $tag,
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'archiveHeading' => 'Tagged: '.$tag->name,
            'archiveDescription' => $tag->description,
        ]);
    }

    public function author(User $author): View
    {
        abort_unless($author->posts()->visible()->exists(), 404);

        $posts = $author->posts()
            ->visible()
            ->with(['author', 'category', 'tags'])
            ->latest('published_at')
            ->paginate((int) setting('blog.per_page', 9));

        $seo = SeoData::forArchive(
            'Articles by '.$author->name.' '.setting('seo.title_suffix'),
            $author->bio ?: 'Insights from '.$author->name.' at '.setting('site.name'),
            route('blog.author', $author->slug)
        );

        return view('blog.index', [
            'seo' => $seo,
            'posts' => $posts,
            'featured' => null,
            'search' => '',
            'activeAuthor' => $author,
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'archiveHeading' => 'Written by '.$author->name,
            'archiveDescription' => $author->bio,
        ]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->isLive(), 404);

        $post->incrementQuietly('views');
        $post->load(['author', 'category', 'tags']);

        [$html, $toc] = $this->renderBody($post->body);

        return view('blog.show', [
            'seo' => SeoData::forPost($post),
            'post' => $post,
            'bodyHtml' => $html,
            'toc' => $toc,
            'related' => $post->relatedPosts(3),
            'promoBanners' => Offer::query()
                ->promoBannerEligible()
                ->orderByDesc('published_at')
                ->orderBy('id')
                ->get(),
            'categories' => Category::query()->active()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
        ]);
    }

    /**
     * @return array{0:string,1:array<int,array{level:int,id:string,title:string}>}
     */
    protected function renderBody(string $body): array
    {
        $html = PostContent::toHtml($body);

        $toc = [];
        $used = [];

        $html = preg_replace_callback('/<h([2-4])>(.*?)<\/h\1>/s', function (array $match) use (&$toc, &$used) {
            $level = (int) $match[1];
            $title = trim(strip_tags($match[2]));
            $base = Str::slug($title) ?: 'section';
            $id = $base;
            $i = 2;

            while (in_array($id, $used, true)) {
                $id = $base.'-'.$i++;
            }

            $used[] = $id;

            if ($level <= 3 && $title !== '') {
                $toc[] = ['level' => $level, 'id' => $id, 'title' => $title];
            }

            return '<h'.$level.' id="'.e($id).'">'.$match[2].'</h'.$level.'>';
        }, $html);

        return [$html, $toc];
    }
}
