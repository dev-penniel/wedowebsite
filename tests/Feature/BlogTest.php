<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;

test('the journal index only lists live articles', function () {
    $published = Post::factory()->create(['title' => 'A published article']);
    $draft = Post::factory()->draft()->create(['title' => 'A hidden draft']);
    $scheduled = Post::factory()->scheduled(now()->addWeek()->toDateTimeString())->create(['title' => 'A future article']);

    $this->get('/articles')
        ->assertOk()
        ->assertSee($published->title)
        ->assertDontSee($draft->title)
        ->assertDontSee($scheduled->title);
});

test('an article page renders markdown, a table of contents and increments views', function () {
    $post = Post::factory()->create([
        'title' => 'Measurement that matters',
        'body' => "## Why measurement matters\n\nSome **bold** thinking.\n\n### A smaller heading\n\nMore detail.",
    ]);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('Measurement that matters')
        ->assertSee('id="why-measurement-matters"', false)
        ->assertSee('id="a-smaller-heading"', false)
        ->assertSee('<strong>bold</strong>', false)
        ->assertSee('On this page');

    expect($post->fresh()->views)->toBe(1);
});

test('draft and future articles return a 404', function () {
    $draft = Post::factory()->draft()->create();
    $future = Post::factory()->scheduled(now()->addDay()->toDateTimeString())->create();

    $this->get($draft->url())->assertNotFound();
    $this->get($future->url())->assertNotFound();
});

test('category, tag and author archives list their live articles', function () {
    $category = Category::factory()->create(['name' => 'Strategy', 'is_active' => true]);
    $tag = Tag::factory()->create(['name' => 'Growth']);
    $author = User::factory()->create(['name' => 'Naledi Mokoena']);

    $post = Post::factory()->create([
        'title' => 'A strategy article',
        'category_id' => $category->id,
        'author_id' => $author->id,
    ]);
    $post->tags()->attach($tag->id);

    $this->get(route('blog.category', $category->slug))->assertOk()->assertSee($post->title);
    $this->get(route('blog.tag', $tag->slug))->assertOk()->assertSee($post->title);
    $this->get(route('blog.author', $author->slug))->assertOk()->assertSee($post->title);
});

test('inactive categories and authors without live articles are hidden', function () {
    $category = Category::factory()->create(['is_active' => false]);
    $author = User::factory()->create();
    Post::factory()->draft()->create(['author_id' => $author->id]);

    $this->get(route('blog.category', $category->slug))->assertNotFound();
    $this->get(route('blog.author', $author->slug))->assertNotFound();
});

test('the journal search filters by keyword and marks results noindex', function () {
    Post::factory()->create(['title' => 'Attribution without guesswork']);
    Post::factory()->create(['title' => 'A different article']);

    $this->get('/articles?q=attribution')
        ->assertOk()
        ->assertSee('Attribution without guesswork')
        ->assertDontSee('A different article')
        ->assertSee('noindex,follow');
});

test('the sitemap includes live articles and the robots file points to it', function () {
    $live = Post::factory()->create(['title' => 'Live sitemap article']);
    $draft = Post::factory()->draft()->create(['title' => 'Draft sitemap article']);

    $this->get('/sitemap.xml')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('services'), false)
        ->assertSee($live->url(), false)
        ->assertDontSee($draft->url(), false);

    $this->get('/robots.txt')
        ->assertOk()
        ->assertSee('Sitemap: '.route('sitemap'))
        ->assertSee('Disallow: /admin');
});
