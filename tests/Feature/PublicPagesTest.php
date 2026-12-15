<?php

use App\Models\Page;

test('the homepage renders the approved brand copy, sections and structured data', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('WeDo Collective')
        ->assertSee('Uncomplicate-it.')
        ->assertSee('Step Up in the Digital Space')
        ->assertSee('Let’s Uncomplicate your digital presence and needs. WeDo all the heavy tech stuff.')
        ->assertSee('Explore Our Services')
        ->assertSee('Plain English, Zero Jargon')
        ->assertSee('Levi')
        ->assertSee('Zola &amp; Casey', false)
        ->assertSee('id="audit"', false)
        ->assertSee('id="team"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('hero-ecosystem', false)
        ->assertSee('eco-svg', false)
        ->assertSee('A connected WEDO digital ecosystem', false)
        ->assertSee('ChatGPT Business')
        ->assertSee('Verified workspace')
        ->assertSee('data-count-to="12"', false)
        ->assertSee('data-count-to="148"', false)
        ->assertDontSee('hero-method', false)
        ->assertSee('Request a free AUDIT', false);
});

test('the services page lists all seven services in the uncomplicate layout', function () {
    $response = $this->get('/services')
        ->assertOk()
        ->assertSee('Our Services')
        ->assertSee('WeDo this')
        ->assertSee('Let US Explain..')
        ->assertSee('Why YOU need this...')
        ->assertSee('application/ld+json', false);

    foreach (config('wedo.services') as $service) {
        $response
            ->assertSee('id="service-'.$service['slug'].'"', false)
            ->assertSee($service['name'])
            ->assertSee($service['we_do'])
            ->assertSee($service['explain'])
            ->assertSee($service['why']);
    }
});

test('the main navigation links to the services page', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('href="'.route('services').'"', false)
        ->assertSee('Services');
});

test('the header contact bar exposes phone, email, whatsapp and social links', function () {
    $defaults = config('wedo.defaults');
    $whatsapp = 'https://wa.me/'.preg_replace('/\D+/', '', $defaults['site.phone_link']);

    $this->get('/')
        ->assertOk()
        ->assertSee('header-topbar', false)
        ->assertSee('href="tel:'.$defaults['site.phone_link'].'"', false)
        ->assertSee('href="mailto:'.$defaults['site.email'].'"', false)
        ->assertSee('href="'.$whatsapp.'"', false)
        ->assertSee('href="'.$defaults['site.social_facebook'].'"', false)
        ->assertSee('href="'.$defaults['site.social_instagram'].'"', false)
        ->assertSee('href="'.$defaults['site.social_tiktok'].'"', false);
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
