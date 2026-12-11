<?php

use App\Models\Page;

test('the homepage renders the brand, key sections and structured data', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('WeDo Collective')
        ->assertSee('Performance marketing', false)
        ->assertSee('id="audit"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('Request a free AUDIT', false);
});

test('the hosting page renders its interest form', function () {
    $this->get('/hosting')
        ->assertOk()
        ->assertSee('Your next home')
        ->assertSee('Register my interest')
        ->assertSee('hosting-field', false);
});

test('published cms pages render markdown safely', function () {
    $page = Page::factory()->create([
        'title' => 'Test Page',
        'slug' => 'test-page',
        'body' => "## A heading\n\nSome **bold** text & <script>alert('x')</script>.",
    ]);

    $this->get('/'.$page->slug)
        ->assertOk()
        ->assertSee('Test Page')
        ->assertSee('A heading')
        ->assertSee('<strong>bold</strong>', false)
        ->assertDontSee('<script>alert', false);
});

test('draft pages are not publicly visible', function () {
    $page = Page::factory()->draft()->create(['slug' => 'secret-page']);

    $this->get('/'.$page->slug)->assertNotFound();
});

test('unknown urls return a 404', function () {
    $this->get('/this-page-does-not-exist')->assertNotFound();
});

test('legacy php urls redirect to their new routes', function () {
    $this->get('/index.php')->assertStatus(301)->assertRedirect('/');
    $this->get('/hosting.php')->assertStatus(301)->assertRedirect('/hosting');
    $this->get('/send-inquiry.php')->assertStatus(301)->assertRedirect('/#audit');
});
