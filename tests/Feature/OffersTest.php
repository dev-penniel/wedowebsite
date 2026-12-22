<?php

use App\Livewire\OfferEnquiryForm;
use App\Mail\OfferEnquiryReceived;
use App\Models\Media;
use App\Models\NavigationItem;
use App\Models\Offer;
use App\Models\OfferCategory;
use App\Models\OfferEnquiry;
use Database\Seeders\NavigationSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

afterEach(function () {
    Carbon::setTestNow();
});

test('offer statuses are derived automatically from publish state and dates', function () {
    Carbon::setTestNow('2026-12-17 10:00:00');

    $draft = Offer::factory()->draft()->create();
    $unpublished = Offer::factory()->unpublished()->create();
    $scheduled = Offer::factory()->scheduled('2026-12-24 10:00:00')->create();
    $active = Offer::factory()->create([
        'is_published' => true,
        'published_at' => now()->subDay(),
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);
    $expired = Offer::factory()->expired('2026-12-16 10:00:00')->create();

    expect($draft->state())->toBe(Offer::STATE_DRAFT)
        ->and($draft->stateLabel())->toBe('Draft')
        ->and($unpublished->state())->toBe(Offer::STATE_UNPUBLISHED)
        ->and($unpublished->stateLabel())->toBe('Unpublished')
        ->and($scheduled->state())->toBe(Offer::STATE_SCHEDULED)
        ->and($scheduled->stateLabel())->toBe('Scheduled')
        ->and($active->state())->toBe(Offer::STATE_ACTIVE)
        ->and($active->isLive())->toBeTrue()
        ->and($expired->state())->toBe(Offer::STATE_EXPIRED)
        ->and($expired->stateLabel())->toBe('Expired');

    expect(Offer::query()->visible()->pluck('id')->all())->toBe([$active->id])
        ->and(Offer::query()->inState(Offer::STATE_SCHEDULED)->pluck('id')->all())->toBe([$scheduled->id])
        ->and(Offer::query()->inState(Offer::STATE_EXPIRED)->pluck('id')->all())->toBe([$expired->id])
        ->and(Offer::query()->inState(Offer::STATE_DRAFT)->pluck('id')->all())->toBe([$draft->id])
        ->and(Offer::query()->inState(Offer::STATE_UNPUBLISHED)->pluck('id')->all())->toBe([$unpublished->id]);

    Carbon::setTestNow('2026-12-25 10:00:00');

    expect($scheduled->fresh()->state())->toBe(Offer::STATE_ACTIVE);

    Carbon::setTestNow('2026-12-19 10:00:00');

    expect($active->fresh()->state())->toBe(Offer::STATE_EXPIRED);
});

test('public offers page lists only live offers with category and search filters', function () {
    $category = OfferCategory::factory()->create(['name' => 'Seasonal']);

    $live = Offer::factory()->create([
        'title' => 'Festive Website Package',
        'offer_category_id' => $category->id,
        'is_published' => true,
        'published_at' => now()->subDay(),
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDays(10),
    ]);
    Offer::factory()->draft()->create(['title' => 'Secret Draft Package']);
    Offer::factory()->scheduled()->create(['title' => 'Future Winter Package']);
    Offer::factory()->expired()->create(['title' => 'Old Spring Package']);

    $this->get('/offers')
        ->assertOk()
        ->assertSee('Promotions &amp; Offers', false)
        ->assertSee('Festive Website Package')
        ->assertSee('Seasonal')
        ->assertDontSee('Secret Draft Package')
        ->assertDontSee('Future Winter Package')
        ->assertDontSee('Old Spring Package');

    $this->get('/offers?q=Festive')
        ->assertOk()
        ->assertSee('Festive Website Package')
        ->assertDontSee('Secret Draft Package');

    $this->get('/offers?category='.$category->slug)
        ->assertOk()
        ->assertSee('Festive Website Package');

    $this->get('/promotions')->assertRedirect('/offers');
});

test('offer detail page shows live content, images and terms but hides non-live offers', function () {
    $live = Offer::factory()->create([
        'title' => 'Spring Growth Package',
        'body' => '<h2>What you get</h2><p>Strategy, design and launch support.</p>',
        'terms_conditions' => '<p>Valid for South African businesses only.</p>',
        'banner_image' => 'images/wedo-ad.jpeg',
        'featured_image' => 'images/wedo-ad.jpeg',
        'is_published' => true,
        'published_at' => now()->subDay(),
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDays(5),
    ]);

    $this->get(route('offers.show', $live))
        ->assertOk()
        ->assertSee('Spring Growth Package')
        ->assertSee('What you get')
        ->assertSee('Valid for South African businesses only.')
        ->assertSee('Terms &amp; conditions', false)
        ->assertSeeLivewire(OfferEnquiryForm::class);

    foreach ([
        Offer::factory()->draft()->create(),
        Offer::factory()->unpublished()->create(),
        Offer::factory()->scheduled()->create(),
        Offer::factory()->expired()->create(),
    ] as $hidden) {
        $this->get('/offers/'.$hidden->slug)->assertNotFound();
    }
});

test('administrators can create, update, publish, unpublish and delete offers with uploads', function () {
    Storage::fake('public');
    Mail::fake();

    $admin = adminUser();
    $category = OfferCategory::factory()->create();
    $this->actingAs($admin);

    $response = $this->post(route('admin.offers.store'), [
        'title' => 'December CTA Bundle',
        'slug' => '',
        'offer_category_id' => $category->id,
        'short_description' => 'A short summary of the December bundle.',
        'body' => '<h2>Bundle details</h2><p>Everything you need to launch.</p>',
        'terms_conditions' => '<p>Terms apply.</p>',
        'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
        'expires_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        'is_published' => '1',
        'featured_upload' => UploadedFile::fake()->image('featured.jpg', 1200, 800),
        'banner_upload' => UploadedFile::fake()->image('banner.jpg', 1600, 700),
        'supporting_upload' => UploadedFile::fake()->image('supporting.jpg', 1200, 800),
        'featured_image_alt' => 'Featured alt',
        'banner_image_alt' => 'Banner alt',
        'supporting_image_alt' => 'Supporting alt',
    ]);

    $offer = Offer::sole();

    $response->assertRedirect(route('admin.offers.edit', $offer));

    expect($offer->slug)->toBe('december-cta-bundle')
        ->and($offer->is_published)->toBeTrue()
        ->and($offer->state())->toBe(Offer::STATE_ACTIVE)
        ->and($offer->offer_category_id)->toBe($category->id)
        ->and($offer->featured_image)->not->toBeNull()
        ->and($offer->banner_image)->not->toBeNull()
        ->and($offer->supporting_image)->not->toBeNull()
        ->and($offer->featured_image_alt)->toBe('Featured alt')
        ->and(Media::count())->toBe(3);

    Storage::disk('public')->assertExists($offer->featured_image);
    Storage::disk('public')->assertExists($offer->banner_image);
    Storage::disk('public')->assertExists($offer->supporting_image);

    $this->get(route('admin.offers.index'))->assertOk()->assertSee('December CTA Bundle')->assertSee('Active');
    $this->get(route('admin.offers.edit', $offer))->assertOk()->assertSee('December CTA Bundle');

    $this->put(route('admin.offers.update', $offer), [
        'title' => 'December CTA Bundle Updated',
        'offer_category_id' => $category->id,
        'short_description' => 'Updated summary.',
        'body' => '<p>Updated description content.</p>',
        'is_published' => '0',
        'featured_image' => $offer->featured_image,
        'banner_image' => $offer->banner_image,
        'supporting_image' => $offer->supporting_image,
    ])->assertRedirect();

    expect($offer->fresh()->title)->toBe('December CTA Bundle Updated')
        ->and($offer->fresh()->state())->toBe(Offer::STATE_UNPUBLISHED);

    $this->post(route('admin.offers.toggle', $offer))->assertRedirect();

    expect($offer->fresh()->is_published)->toBeTrue()
        ->and($offer->fresh()->state())->toBe(Offer::STATE_ACTIVE);

    $this->delete(route('admin.offers.destroy', $offer))
        ->assertRedirect(route('admin.offers.index'));

    expect(Offer::count())->toBe(0);
});

test('offer validation requires a body, valid dates and unique slugs', function () {
    $this->actingAs(adminUser());

    $this->post(route('admin.offers.store'), [
        'title' => 'Broken Offer',
        'body' => '<p>   </p>',
        'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
        'expires_at' => now()->addDay()->format('Y-m-d\TH:i'),
    ])->assertSessionHasErrors(['body']);

    $this->post(route('admin.offers.store'), [
        'title' => 'Broken Offer',
        'body' => '<p>Valid content.</p>',
        'expires_at' => now()->addDay()->format('Y-m-d\TH:i'),
        'starts_at' => now()->addDays(3)->format('Y-m-d\TH:i'),
    ])->assertSessionHasErrors(['expires_at']);

    Offer::factory()->create(['slug' => 'same-slug']);

    $this->post(route('admin.offers.store'), [
        'title' => 'Same Slug',
        'slug' => 'same-slug',
        'body' => '<p>Valid content.</p>',
    ])->assertRedirect();

    expect(Offer::where('slug', 'same-slug')->count())->toBe(1)
        ->and(Offer::where('slug', 'same-slug-2')->exists())->toBeTrue();
});

test('offer enquiries validate, reject bots, store association, notify admin and rate limit', function () {
    Mail::fake();
    Cache::flush();

    $offer = Offer::factory()->create([
        'title' => 'Hosting Launch Offer',
        'is_published' => true,
        'published_at' => now()->subDay(),
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addWeek(),
    ]);

    Livewire::test(OfferEnquiryForm::class, ['offer' => $offer])
        ->call('submit')
        ->assertHasErrors(['first_name', 'last_name', 'email', 'phone', 'message']);
    expect(OfferEnquiry::count())->toBe(0);

    Livewire::test(OfferEnquiryForm::class, ['offer' => $offer])
        ->set('first_name', 'Bot')
        ->set('last_name', 'Spammer')
        ->set('email', 'bot@example.com')
        ->set('phone', '0821234567')
        ->set('message', 'Spam message')
        ->set('website_check', 'https://spam.example')
        ->call('submit')
        ->assertSet('submitted', true);

    expect(OfferEnquiry::count())->toBe(0);
    Mail::assertNothingSent();

    Livewire::test(OfferEnquiryForm::class, ['offer' => $offer])
        ->set('first_name', 'Nomsa')
        ->set('last_name', 'Mthembu')
        ->set('email', 'nomsa@example.com')
        ->set('phone', '0837654321')
        ->set('message', 'Please tell me more about this hosting offer.')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertSet('submitted', true)
        ->assertSet('feedbackType', 'success');

    $enquiry = OfferEnquiry::sole();

    expect($enquiry->offer_id)->toBe($offer->id)
        ->and($enquiry->status)->toBe(OfferEnquiry::STATUS_NEW)
        ->and($enquiry->first_name)->toBe('Nomsa')
        ->and($enquiry->last_name)->toBe('Mthembu')
        ->and($enquiry->email)->toBe('nomsa@example.com')
        ->and($enquiry->phone)->toBe('0837654321')
        ->and($enquiry->message)->toContain('Please tell me more')
        ->and($enquiry->ip_hash)->not->toBeNull();

    Mail::assertSent(OfferEnquiryReceived::class, function (OfferEnquiryReceived $mail) use ($enquiry) {
        return $mail->enquiry->is($enquiry)
            && $mail->hasTo(setting('contact.notify_email'));
    });

    $expired = Offer::factory()->expired()->create();

    Livewire::test(OfferEnquiryForm::class, ['offer' => $expired])
        ->set('first_name', 'Late')
        ->set('last_name', 'Visitor')
        ->set('email', 'late@example.com')
        ->set('phone', '0820000000')
        ->set('message', 'Is this still available?')
        ->call('submit')
        ->assertSet('feedbackType', 'error');

    expect(OfferEnquiry::count())->toBe(1);

    for ($i = 0; $i < 4; $i++) {
        Livewire::test(OfferEnquiryForm::class, ['offer' => $offer])
            ->set('first_name', 'Repeat')
            ->set('last_name', 'Visitor')
            ->set('email', "repeat{$i}@example.com")
            ->set('phone', '0820000000')
            ->set('message', 'Another enquiry.')
            ->call('submit');
    }

    Livewire::test(OfferEnquiryForm::class, ['offer' => $offer])
        ->set('first_name', 'Blocked')
        ->set('last_name', 'Visitor')
        ->set('email', 'blocked@example.com')
        ->set('phone', '0820000000')
        ->set('message', 'One too many.')
        ->call('submit')
        ->assertSet('feedbackType', 'error');

    expect(OfferEnquiry::count())->toBe(5);
});

test('administrators can filter, view, update and delete offer enquiries', function () {
    Mail::fake();

    $this->actingAs(adminUser());

    $offerA = Offer::factory()->create(['title' => 'Alpha Offer']);
    $offerB = Offer::factory()->create(['title' => 'Beta Offer']);

    $enquiryA = OfferEnquiry::factory()->create([
        'offer_id' => $offerA->id,
        'first_name' => 'Ayanda',
        'last_name' => 'Khumalo',
        'email' => 'ayanda@example.com',
        'created_at' => now()->subDays(3),
        'status' => OfferEnquiry::STATUS_NEW,
    ]);
    $enquiryB = OfferEnquiry::factory()->create([
        'offer_id' => $offerB->id,
        'first_name' => 'Bongani',
        'last_name' => 'Ndlovu',
        'email' => 'bongani@example.com',
        'created_at' => now()->subDay(),
        'status' => OfferEnquiry::STATUS_CONTACTED,
    ]);

    $this->get(route('admin.offer-enquiries.index'))
        ->assertOk()
        ->assertSee('Ayanda Khumalo')
        ->assertSee('Bongani Ndlovu')
        ->assertSee('Alpha Offer');

    $this->get(route('admin.offer-enquiries.index', ['offer' => $offerA->id]))
        ->assertOk()
        ->assertSee('Ayanda Khumalo')
        ->assertDontSee('Bongani Ndlovu');

    $this->get(route('admin.offer-enquiries.index', ['status' => OfferEnquiry::STATUS_CONTACTED]))
        ->assertOk()
        ->assertSee('Bongani Ndlovu')
        ->assertDontSee('Ayanda Khumalo');

    $this->get(route('admin.offer-enquiries.index', [
        'from' => now()->subDay()->toDateString(),
        'to' => now()->toDateString(),
    ]))
        ->assertOk()
        ->assertSee('Bongani Ndlovu')
        ->assertDontSee('Ayanda Khumalo');

    $this->get(route('admin.offer-enquiries.index', ['q' => 'ayanda']))
        ->assertOk()
        ->assertSee('Ayanda Khumalo')
        ->assertDontSee('Bongani Ndlovu');

    expect($enquiryA->fresh()->read_at)->toBeNull();

    $this->get(route('admin.offer-enquiries.show', $enquiryA))
        ->assertOk()
        ->assertSee('Ayanda Khumalo')
        ->assertSee('Alpha Offer')
        ->assertSee('ayanda@example.com');

    expect($enquiryA->fresh()->read_at)->not->toBeNull();

    $this->put(route('admin.offer-enquiries.update', $enquiryA), [
        'status' => OfferEnquiry::STATUS_CONVERTED,
        'admin_notes' => 'Signed up for hosting after call.',
    ])->assertRedirect();

    expect($enquiryA->fresh()->status)->toBe(OfferEnquiry::STATUS_CONVERTED)
        ->and($enquiryA->fresh()->admin_notes)->toBe('Signed up for hosting after call.');

    $this->get(route('admin.offers.index'))
        ->assertOk()
        ->assertSee('Alpha Offer');

    $this->delete(route('admin.offer-enquiries.destroy', $enquiryB))
        ->assertRedirect(route('admin.offer-enquiries.index'));

    expect(OfferEnquiry::find($enquiryB->id))->toBeNull()
        ->and($enquiryA->fresh()->offer_id)->toBe($offerA->id);
});

test('offers with enquiries cannot be deleted, keeping enquiries linked', function () {
    $this->actingAs(adminUser());

    $offer = Offer::factory()->create();
    $enquiry = OfferEnquiry::factory()->create(['offer_id' => $offer->id]);

    $this->from(route('admin.offers.index'))
        ->delete(route('admin.offers.destroy', $offer))
        ->assertRedirect(route('admin.offers.index'))
        ->assertSessionHas('error');

    expect(Offer::find($offer->id))->not->toBeNull()
        ->and($enquiry->fresh()->offer_id)->toBe($offer->id);
});

test('administrators can manage offer categories and deleting one uncategorises offers', function () {
    $this->actingAs(adminUser());

    $this->post(route('admin.offer-categories.store'), [
        'name' => 'Black Friday',
        'description' => 'Seasonal deals.',
        'is_active' => '1',
    ])->assertRedirect(route('admin.offer-categories.index'));

    $category = OfferCategory::sole();

    expect($category->slug)->toBe('black-friday')
        ->and($category->is_active)->toBeTrue();

    $offer = Offer::factory()->create(['offer_category_id' => $category->id]);

    $this->get(route('admin.offer-categories.index'))->assertOk()->assertSee('Black Friday');

    $this->put(route('admin.offer-categories.update', $category), [
        'name' => 'Black Friday Deals',
        'is_active' => '0',
    ])->assertRedirect(route('admin.offer-categories.index'));

    expect($category->fresh()->name)->toBe('Black Friday Deals')
        ->and($category->fresh()->is_active)->toBeFalse();

    $this->delete(route('admin.offer-categories.destroy', $category))
        ->assertRedirect();

    expect(OfferCategory::count())->toBe(0)
        ->and($offer->fresh()->offer_category_id)->toBeNull();
});

test('editors cannot manage offers, categories or offer enquiries', function () {
    $editor = editorUser();
    $offer = Offer::factory()->create();
    $enquiry = OfferEnquiry::factory()->create(['offer_id' => $offer->id]);

    $this->actingAs($editor);

    $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('Offer enquiries');

    $this->get(route('admin.offers.index'))->assertForbidden();
    $this->get(route('admin.offers.create'))->assertForbidden();
    $this->get(route('admin.offers.edit', $offer))->assertForbidden();
    $this->post(route('admin.offers.toggle', $offer))->assertForbidden();
    $this->get(route('admin.offer-categories.index'))->assertForbidden();
    $this->get(route('admin.offer-enquiries.index'))->assertForbidden();
    $this->get(route('admin.offer-enquiries.show', $enquiry))->assertForbidden();
    $this->put(route('admin.offer-enquiries.update', $enquiry), ['status' => 'closed'])->assertForbidden();

    $this->actingAs(adminUser())
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Offer enquiries')
        ->assertSee('Promotions &amp; Offers', false);
});

test('header navigation and sitemap include offers', function () {
    $this->seed(NavigationSeeder::class);

    $header = NavigationItem::forLocation('header');
    $urls = $header->pluck('url')->all();

    expect($urls)->toContain('/offers')
        ->and(array_search('/offers', $urls, true))->toBeLessThan(array_search('/articles', $urls, true));

    $live = Offer::factory()->create([
        'title' => 'Sitemap Live Offer',
        'is_published' => true,
        'published_at' => now()->subDay(),
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);
    $draft = Offer::factory()->draft()->create(['slug' => 'sitemap-draft-offer']);

    $this->get('/')
        ->assertOk()
        ->assertSee('/offers', false);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee($live->url(), false)
        ->assertDontSee('/offers/'.$draft->slug, false);
});

test('administrators can manage independent promotional banner uploads, replacements and removals', function () {
    Storage::fake('public');
    Mail::fake();

    $admin = adminUser();
    $this->actingAs($admin);

    $this->post(route('admin.offers.store'), [
        'title' => 'Promo Banner Offer',
        'body' => '<p>Promo banner offer content.</p>',
        'is_published' => '1',
        'starts_at' => now()->subDay()->format('Y-m-d\TH:i'),
        'expires_at' => now()->addWeek()->format('Y-m-d\TH:i'),
        'featured_upload' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
        'promo_banner_enabled' => '1',
        'promo_banner_desktop_upload' => UploadedFile::fake()->image('promo-desktop.png', 728, 90),
        'promo_banner_desktop_alt' => 'Desktop promo alt',
        'promo_banner_mobile_upload' => UploadedFile::fake()->image('promo-mobile.png', 300, 250),
        'promo_banner_mobile_alt' => 'Mobile promo alt',
    ])->assertRedirect();

    $offer = Offer::sole();

    expect($offer->promo_banner_enabled)->toBeTrue()
        ->and($offer->promo_banner_desktop)->not->toBeNull()
        ->and($offer->promo_banner_mobile)->not->toBeNull()
        ->and($offer->promo_banner_desktop_alt)->toBe('Desktop promo alt')
        ->and($offer->promo_banner_mobile_alt)->toBe('Mobile promo alt')
        ->and($offer->featured_image)->not->toBeNull()
        ->and(Media::count())->toBe(3);

    $originalDesktop = $offer->promo_banner_desktop;
    $originalMobile = $offer->promo_banner_mobile;
    $originalCover = $offer->featured_image;

    Storage::disk('public')->assertExists($originalDesktop);
    Storage::disk('public')->assertExists($originalMobile);

    $this->get(route('admin.offers.edit', $offer))
        ->assertOk()
        ->assertSee('Promotional Banner')
        ->assertSee('Display on Promotional Banner')
        ->assertSee('Desktop banner')
        ->assertSee('Mobile banner')
        ->assertSee('Remove desktop banner')
        ->assertSee('Remove mobile banner');

    // Replace only the desktop banner; mobile and cover remain untouched.
    $this->put(route('admin.offers.update', $offer), [
        'title' => 'Promo Banner Offer',
        'body' => '<p>Promo banner offer content.</p>',
        'is_published' => '1',
        'promo_banner_enabled' => '1',
        'featured_image' => $originalCover,
        'promo_banner_mobile' => $originalMobile,
        'promo_banner_desktop_alt' => 'Updated desktop alt',
        'promo_banner_mobile_alt' => 'Mobile promo alt',
        'promo_banner_desktop_upload' => UploadedFile::fake()->image('promo-desktop-new.png', 728, 90),
    ])->assertRedirect();

    $offer->refresh();

    expect($offer->promo_banner_desktop)->not->toBe($originalDesktop)
        ->and($offer->promo_banner_mobile)->toBe($originalMobile)
        ->and($offer->featured_image)->toBe($originalCover)
        ->and($offer->promo_banner_desktop_alt)->toBe('Updated desktop alt');

    // Remove only the mobile banner; desktop stays intact.
    $this->put(route('admin.offers.update', $offer), [
        'title' => 'Promo Banner Offer',
        'body' => '<p>Promo banner offer content.</p>',
        'is_published' => '1',
        'promo_banner_enabled' => '1',
        'featured_image' => $originalCover,
        'promo_banner_desktop' => $offer->promo_banner_desktop,
        'promo_banner_desktop_alt' => 'Updated desktop alt',
        'remove_promo_banner_mobile' => '1',
    ])->assertRedirect();

    $offer->refresh();

    expect($offer->promo_banner_mobile)->toBeNull()
        ->and($offer->promo_banner_desktop)->not->toBeNull()
        ->and($offer->featured_image)->toBe($originalCover);

    // Non-image promotional uploads are rejected.
    $this->put(route('admin.offers.update', $offer), [
        'title' => 'Promo Banner Offer',
        'body' => '<p>Promo banner offer content.</p>',
        'promo_banner_desktop_upload' => UploadedFile::fake()->create('promo.pdf', 10, 'application/pdf'),
    ])->assertSessionHasErrors(['promo_banner_desktop_upload']);
});

test('blog posts show only eligible promotional banners with responsive images, links and alt text', function () {
    $post = \App\Models\Post::factory()->create([
        'title' => 'Promo Banner Article',
        'body' => "## Article content\n\nUnique article body paragraph for banner placement.",
    ]);

    $eligible = Offer::factory()->create([
        'title' => 'Eligible Promo Offer',
        'is_published' => true,
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/promo-desktop.png',
        'promo_banner_desktop_alt' => 'Desktop promo graphic alt',
        'promo_banner_mobile' => 'images/promo-mobile.png',
        'promo_banner_mobile_alt' => 'Mobile promo graphic alt',
    ]);

    $fallbackAlt = Offer::factory()->create([
        'title' => 'Fallback Alt Offer',
        'is_published' => true,
        'starts_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
        'promo_banner_enabled' => true,
        'promo_banner_mobile' => 'images/promo-mobile-2.png',
        'promo_banner_mobile_alt' => null,
    ]);

    // Ineligible offers: disabled, missing image, draft, unpublished, scheduled, expired.
    Offer::factory()->create([
        'title' => 'Disabled Banner Offer',
        'promo_banner_enabled' => false,
        'promo_banner_desktop' => 'images/disabled.png',
        'promo_banner_mobile' => 'images/disabled-mobile.png',
    ]);
    Offer::factory()->create([
        'title' => 'No Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => null,
        'promo_banner_mobile' => null,
    ]);
    Offer::factory()->draft()->create([
        'title' => 'Draft Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/draft.png',
    ]);
    Offer::factory()->unpublished()->create([
        'title' => 'Unpublished Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/unpublished.png',
    ]);
    Offer::factory()->scheduled()->create([
        'title' => 'Scheduled Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/scheduled.png',
    ]);
    Offer::factory()->expired()->create([
        'title' => 'Expired Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/expired.png',
    ]);

    $response = $this->get($post->url());

    $response->assertOk()
        ->assertSee('data-promo-banner', false)
        ->assertSee('Eligible Promo Offer')
        ->assertSee('Fallback Alt Offer')
        ->assertSee('href="'.$eligible->url().'"', false)
        ->assertSee('title="Eligible Promo Offer"', false)
        ->assertSee('media="(min-width: 768px)"', false)
        ->assertSee('srcset="'.media_url('images/promo-desktop.png').'"', false)
        ->assertSee('src="'.media_url('images/promo-mobile.png').'"', false)
        ->assertSee('data-desktop-alt="Desktop promo graphic alt"', false)
        ->assertSee('data-mobile-alt="Mobile promo graphic alt"', false)
        ->assertSee('alt="Fallback Alt Offer"', false)
        ->assertSee('src="'.media_url('images/promo-mobile-2.png').'"', false)
        ->assertSee('data-promo-banner', false)
        ->assertSee('class="promo-banner ', false)
        ->assertSee('aria-label="View offer: Fallback Alt Offer"', false)
        ->assertDontSee('Disabled Banner Offer')
        ->assertDontSee('No Banner Offer')
        ->assertDontSee('Draft Banner Offer')
        ->assertDontSee('Unpublished Banner Offer')
        ->assertDontSee('Scheduled Banner Offer')
        ->assertDontSee('Expired Banner Offer');

    // Banner appears directly below the article body and above the article footer.
    $html = $response->getContent();
    $bodyPosition = strpos($html, 'Unique article body paragraph for banner placement.');
    $bannerPosition = strpos($html, 'data-promo-banner');
    $footerPosition = strpos($html, 'article-footer');

    expect($bodyPosition)->not->toBeFalse()
        ->and($bannerPosition)->not->toBeFalse()
        ->and($bodyPosition)->toBeLessThan($bannerPosition);

    if ($footerPosition !== false) {
        expect($bannerPosition)->toBeLessThan($footerPosition);
    }

    // Only one offer is active at a time and only the first slide is keyboard-tabbable.
    expect(substr_count($html, 'promo-banner__slide is-active'))->toBe(1);
});

test('single promotional banner is static and the banner container is hidden when no offers qualify', function () {
    $post = \App\Models\Post::factory()->create([
        'title' => 'Single Banner Article',
        'body' => "## Content\n\nArticle body text.",
    ]);

    $this->get($post->url())
        ->assertOk()
        ->assertDontSee('data-promo-banner', false)
        ->assertDontSee('promo-banner-block', false);

    Offer::factory()->draft()->create([
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/draft-promo.png',
    ]);

    $this->get($post->url())
        ->assertOk()
        ->assertDontSee('data-promo-banner', false);

    $solo = Offer::factory()->create([
        'title' => 'Solo Banner Offer',
        'promo_banner_enabled' => true,
        'promo_banner_desktop' => 'images/solo-promo.png',
        'promo_banner_desktop_alt' => 'Solo promo alt',
    ]);

    $this->get($post->url())
        ->assertOk()
        ->assertSee('data-promo-banner', false)
        ->assertSee('promo-banner is-static', false)
        ->assertSee('src="'.media_url('images/solo-promo.png').'"', false)
        ->assertSee('alt="Solo promo alt"', false)
        ->assertSee('title="Solo Banner Offer"', false)
        ->assertSee('href="'.$solo->url().'"', false)
        ->assertSee('width="728"', false)
        ->assertSee('height="90"', false);
});
