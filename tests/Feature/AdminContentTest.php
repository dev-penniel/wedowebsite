<?php

use App\Models\Page;
use App\Models\Post;
use App\Support\Settings;

test('an administrator can create, update and delete an article', function () {
    $admin = adminUser();
    $this->actingAs($admin);

    $this->post('/admin/posts', [
        'title' => 'A brand new article',
        'slug' => 'a-brand-new-article',
        'excerpt' => 'A short summary.',
        'body' => "## First heading\n\nThe body.",
        'status' => Post::STATUS_PUBLISHED,
        'published_at' => now()->toDateTimeString(),
        'robots' => 'index,follow',
        'schema_type' => 'BlogPosting',
    ])->assertRedirect();

    $post = Post::where('slug', 'a-brand-new-article')->firstOrFail();

    expect($post->author_id)->toBe($admin->id)
        ->and($post->status)->toBe(Post::STATUS_PUBLISHED);

    $this->put('/admin/posts/'.$post->slug, [
        'title' => 'An updated article',
        'slug' => $post->slug,
        'body' => $post->body,
        'status' => Post::STATUS_DRAFT,
        'robots' => 'noindex,follow',
    ])->assertRedirect();

    $post->refresh();

    expect($post->title)->toBe('An updated article')
        ->and($post->status)->toBe(Post::STATUS_DRAFT);

    $this->delete('/admin/posts/'.$post->slug)->assertRedirect('/admin/posts');

    expect(Post::whereKey($post->id)->exists())->toBeFalse();
});

test('articles require a title and body', function () {
    $this->actingAs(adminUser());

    $this->post('/admin/posts', [
        'status' => Post::STATUS_DRAFT,
        'robots' => 'index,follow',
    ])->assertSessionHasErrors(['title', 'body']);
});

test('the publish toggle switches an article between draft and published', function () {
    $post = Post::factory()->draft()->create(['published_at' => null]);

    $this->actingAs(adminUser())
        ->post('/admin/posts/'.$post->slug.'/toggle')
        ->assertRedirect();

    $post->refresh();

    expect($post->status)->toBe(Post::STATUS_PUBLISHED)
        ->and($post->published_at)->not->toBeNull();
});

test('an administrator can manage cms pages', function () {
    $this->actingAs(adminUser());

    $this->post('/admin/pages', [
        'title' => 'Careers',
        'slug' => 'careers',
        'subtitle' => 'Join the team.',
        'body' => "## Open roles\n\nNone right now.",
        'template' => 'default',
        'robots' => 'index,follow',
        'is_published' => true,
        'show_in_sitemap' => true,
    ])->assertRedirect();

    $page = Page::where('slug', 'careers')->firstOrFail();

    expect($page->is_published)->toBeTrue();

    $this->get('/careers')->assertOk()->assertSee('Open roles');

    $this->put('/admin/pages/'.$page->slug, [
        'title' => 'Careers at WeDo',
        'slug' => 'careers',
        'body' => $page->body,
        'template' => 'default',
        'robots' => 'index,follow',
        'is_published' => true,
        'show_in_sitemap' => true,
    ])->assertRedirect();

    expect($page->fresh()->title)->toBe('Careers at WeDo');

    $this->delete('/admin/pages/'.$page->slug)->assertRedirect('/admin/pages');
});

test('an administrator can update site settings', function () {
    $this->actingAs(adminUser());

    $this->put('/admin/settings/general', [
        'settings' => [
            'site.name' => 'WeDo Collective Test',
            'site.email' => 'hello@example.com',
        ],
    ])->assertRedirect();

    app(Settings::class)->flush();

    expect(setting('site.name'))->toBe('WeDo Collective Test')
        ->and(setting('site.email'))->toBe('hello@example.com');
});

test('editors cannot update site settings', function () {
    $this->actingAs(editorUser());

    $this->put('/admin/settings/general', [
        'settings' => ['site.name' => 'Hijacked'],
    ])->assertForbidden();
});
