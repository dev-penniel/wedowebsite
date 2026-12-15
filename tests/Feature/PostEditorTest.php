<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Services\PostContent;

test('the create and edit screens render the visual editor', function () {
    $admin = adminUser();
    $post = Post::factory()->create([
        'body' => "## Existing heading\n\nExisting **content**.",
    ]);

    $this->actingAs($admin)->get('/admin/posts/create')
        ->assertOk()
        ->assertSee('data-post-editor', false)
        ->assertSee('id="post-editor-toolbar"', false)
        ->assertSee('class="ql-header" value="2"', false)
        ->assertSee('class="ql-bold"', false)
        ->assertSee('data-post-editor-toggle', false)
        ->assertDontSee('Markdown supported');

    $this->actingAs($admin)->get('/admin/posts/'.$post->slug.'/edit')
        ->assertOk()
        ->assertSee('data-post-editor', false)
        ->assertSee('id="post-editor-toolbar"', false)
        ->assertSee('&lt;h2&gt;Existing heading&lt;/h2&gt;', false)
        ->assertSee('&lt;strong&gt;content&lt;/strong&gt;', false);
});

test('rich HTML article content renders semantic formatting and a table of contents', function () {
    $body = '<h2>Rich heading</h2>'
        .'<p>Intro with <strong>bold</strong>, <em>italic</em>, <u>underline</u>, <s>strike</s> and <code>inline code</code>.</p>'
        .'<h3>Nested heading</h3>'
        .'<blockquote><p>A memorable quote.</p></blockquote>'
        .'<h4>Detail heading</h4>'
        .'<ul><li>Bullet one</li><li>Bullet two</li></ul>'
        .'<ol><li>First</li><li>Second</li></ol>'
        .'<pre>echo "hello";</pre>'
        .'<hr>'
        .'<p><a href="https://example.com" target="_blank">External link</a></p>'
        .'<figure><img src="/images/wedo-ad.jpeg" alt="Dashboard"><figcaption>Caption</figcaption></figure>';

    $post = Post::factory()->create(['body' => $body]);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('<h2 id="rich-heading">Rich heading</h2>', false)
        ->assertSee('<h3 id="nested-heading">Nested heading</h3>', false)
        ->assertSee('<h4 id="detail-heading">Detail heading</h4>', false)
        ->assertSee('<strong>bold</strong>', false)
        ->assertSee('<em>italic</em>', false)
        ->assertSee('<u>underline</u>', false)
        ->assertSee('<s>strike</s>', false)
        ->assertSee('<code>inline code</code>', false)
        ->assertSee('<blockquote><p>A memorable quote.</p></blockquote>', false)
        ->assertSee('<ul><li>Bullet one</li><li>Bullet two</li></ul>', false)
        ->assertSee('<ol><li>First</li><li>Second</li></ol>', false)
        ->assertSee('<pre>echo "hello";</pre>', false)
        ->assertSee('<hr>', false)
        ->assertSee('href="https://example.com" target="_blank" rel="noopener noreferrer"', false)
        ->assertSee('src="/images/wedo-ad.jpeg" alt="Dashboard"', false)
        ->assertSee('<figcaption>Caption</figcaption>', false)
        ->assertSee('href="#rich-heading"', false)
        ->assertSee('href="#nested-heading"', false)
        ->assertDontSee('href="#detail-heading"', false);
});

test('rich post content is sanitized against unsafe markup on render', function () {
    $post = Post::factory()->create([
        'body' => '<p onclick="alert(1)">Safe copy<script>alert(2)</script>'
            .'<a href="javascript:alert(3)" onmouseover="alert(4)">unsafe link</a></p>'
            .'<iframe src="https://evil.test"></iframe>'
            .'<img src="/images/safe.png" onerror="alert(5)" alt="Safe image">'
            .'<p><a href="mailto:hello@example.com">Email us</a></p>',
    ]);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('Safe copy')
        ->assertSee('<img src="/images/safe.png" alt="Safe image">', false)
        ->assertSee('href="mailto:hello@example.com"', false)
        ->assertDontSee('alert(1)', false)
        ->assertDontSee('alert(2)', false)
        ->assertDontSee('alert(3)', false)
        ->assertDontSee('alert(4)', false)
        ->assertDontSee('alert(5)', false)
        ->assertDontSee('javascript:', false)
        ->assertDontSee('onclick=', false)
        ->assertDontSee('onmouseover=', false)
        ->assertDontSee('onerror=', false)
        ->assertDontSee('evil.test', false)
        ->assertDontSee('<script>alert', false)
        ->assertDontSee('<iframe', false);
});

test('legacy markdown posts remain compatible and open as formatted rich content', function () {
    $body = "## Legacy heading\n\nSome **bold** text and a [link](https://example.com).\n\n- One\n- Two";

    $post = Post::factory()->create(['body' => $body]);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('<h2 id="legacy-heading">Legacy heading</h2>', false)
        ->assertSee('<strong>bold</strong>', false)
        ->assertSee('<a href="https://example.com">link</a>', false)
        ->assertSee('<li>One</li>', false);

    expect(PostContent::toEditorHtml($body))
        ->toContain('<h2>Legacy heading</h2>')
        ->toContain('<strong>bold</strong>')
        ->toContain('<li>One</li>');

    // Opening the editor must not rewrite the stored legacy body.
    expect($post->fresh()->body)->toBe($body);
});

test('an administrator can create and update a rich HTML post with its metadata intact', function () {
    $admin = adminUser();
    $category = Category::factory()->create();

    $this->actingAs($admin)->post('/admin/posts', [
        'title' => 'Visual Editor Launch',
        'slug' => 'visual-editor-launch',
        'excerpt' => 'A visual launch.',
        'body' => '<h2>Overview</h2><p><strong>Bold</strong> and <em>italic</em>.</p><script>alert(1)</script>',
        'category_id' => $category->id,
        'status' => Post::STATUS_PUBLISHED,
        'published_at' => '2026-02-10 09:00:00',
        'robots' => 'index,follow',
        'meta_title' => 'Visual Editor Launch',
        'meta_description' => 'A launch article written in the visual editor.',
        'tags_input' => 'News, Growth',
        'is_featured' => '1',
        'show_in_sitemap' => '1',
    ])->assertRedirect('/admin/posts/visual-editor-launch/edit');

    $post = Post::where('slug', 'visual-editor-launch')->firstOrFail();

    expect($post->body)->toBe('<h2>Overview</h2><p><strong>Bold</strong> and <em>italic</em>.</p>')
        ->and($post->category_id)->toBe($category->id)
        ->and($post->status)->toBe(Post::STATUS_PUBLISHED)
        ->and($post->is_featured)->toBeTrue()
        ->and($post->meta_title)->toBe('Visual Editor Launch')
        ->and($post->tags->pluck('name')->all())->toEqualCanonicalizing(['News', 'Growth']);

    $this->actingAs($admin)->put('/admin/posts/visual-editor-launch', [
        'title' => 'Visual Editor Launch Updated',
        'slug' => 'visual-editor-launch',
        'excerpt' => 'Updated excerpt.',
        'body' => '<h3>Updated section</h3><blockquote><p>Fresh quote.</p></blockquote>'
            .'<ul><li>Point one</li></ul><p><a href="https://example.com" target="_blank">Source</a></p>'
            .'<p onclick="evil()">Clean text</p>',
        'category_id' => $category->id,
        'status' => Post::STATUS_PUBLISHED,
        'published_at' => '2026-02-10 09:00:00',
        'robots' => 'index,follow',
        'meta_description' => 'Updated description.',
        'tags_input' => 'Growth, Strategy',
        'show_in_sitemap' => '1',
    ])->assertRedirect();

    $post->refresh();

    expect($post->title)->toBe('Visual Editor Launch Updated')
        ->and($post->body)->toContain('<h3>Updated section</h3>')
        ->and($post->body)->toContain('<blockquote><p>Fresh quote.</p></blockquote>')
        ->and($post->body)->toContain('<ul><li>Point one</li></ul>')
        ->and($post->body)->not->toContain('onclick')
        ->and($post->meta_description)->toBe('Updated description.')
        ->and($post->category_id)->toBe($category->id)
        ->and($post->tags->pluck('name')->all())->toEqualCanonicalizing(['Growth', 'Strategy']);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('<h3 id="updated-section">Updated section</h3>', false)
        ->assertSee('<blockquote><p>Fresh quote.</p></blockquote>', false)
        ->assertSee('<ul><li>Point one</li></ul>', false)
        ->assertSee('Clean text');

    expect(Tag::where('name', 'Strategy')->exists())->toBeTrue();
});

test('editor-exported non-breaking spaces are normalised on render', function () {
    $post = Post::factory()->create([
        'body' => '<p>Hello&nbsp;world &amp; friends</p>',
    ]);

    expect(PostContent::toHtml($post->body))->toBe('<p>Hello world &amp; friends</p>');

    $this->get($post->url())
        ->assertOk()
        ->assertSee('<p>Hello world &amp; friends</p>', false)
        ->assertDontSee('&nbsp;', false);
});

test('the visual editor rejects a body with no readable content', function () {
    $this->actingAs(adminUser())->post('/admin/posts', [
        'title' => 'Empty visual post',
        'slug' => 'empty-visual-post',
        'body' => '<p><br></p>',
        'status' => Post::STATUS_DRAFT,
        'robots' => 'index,follow',
    ])->assertSessionHasErrors('body');

    expect(Post::where('slug', 'empty-visual-post')->exists())->toBeFalse();
});
