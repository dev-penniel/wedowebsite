<?php

use App\Models\NavigationItem;
use App\Models\QaCategory;
use App\Models\Question;
use Database\Seeders\NavigationSeeder;
use Illuminate\Support\Facades\Cache;

test('public Q&A page lists only live questions grouped by category', function () {
    $category = QaCategory::factory()->create([
        'name' => 'Websites',
        'slug' => 'websites',
        'description' => 'Everything about planning and launching a website.',
        'sort_order' => 1,
    ]);

    $live = Question::factory()->create([
        'qa_category_id' => $category->id,
        'question' => 'How much does a business website cost?',
        'answer' => '<p>Pricing depends on scope, pages and integrations.</p>',
    ]);
    $draft = Question::factory()->draft()->create(['question' => 'Secret draft question?']);
    $scheduled = Question::factory()->scheduled()->create(['question' => 'Future scheduled question?']);

    $this->get(route('qa.index'))
        ->assertOk()
        ->assertSee('Questions &amp; Answers', false)
        ->assertSee($live->question)
        ->assertSee('Websites')
        ->assertSee('Pricing depends on scope')
        ->assertSee('<details', false)
        ->assertSee('<summary', false)
        ->assertSee('CollectionPage', false)
        ->assertDontSee($draft->question)
        ->assertDontSee($scheduled->question);

    $this->get('/questions?q=integrations')
        ->assertOk()
        ->assertSee($live->question)
        ->assertSee('noindex,follow', false)
        ->assertSee('matching');

    $this->get('/questions?q=Secret+draft')
        ->assertOk()
        ->assertDontSee($draft->question);
});

test('Q&A category pages filter questions and hide inactive categories', function () {
    $websites = QaCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites']);
    $hosting = QaCategory::factory()->create(['name' => 'Hosting', 'slug' => 'hosting']);
    $hidden = QaCategory::factory()->inactive()->create(['name' => 'Hidden Topics', 'slug' => 'hidden-topics']);

    $websiteQuestion = Question::factory()->create([
        'qa_category_id' => $websites->id,
        'question' => 'Do I need ongoing website care?',
    ]);
    $hostingQuestion = Question::factory()->create([
        'qa_category_id' => $hosting->id,
        'question' => 'How does secure hosting work?',
    ]);
    Question::factory()->create([
        'qa_category_id' => $hidden->id,
        'question' => 'Hidden category question?',
    ]);

    $this->get(route('qa.category', $websites->slug))
        ->assertOk()
        ->assertSee('Websites')
        ->assertSee($websiteQuestion->question)
        ->assertDontSee($hostingQuestion->question);

    $this->get(route('qa.category', $hidden->slug))
        ->assertNotFound();
});

test('Q&A detail page shows answer, related questions and structured data', function () {
    $category = QaCategory::factory()->create(['name' => 'Search', 'slug' => 'search']);
    $live = Question::factory()->create([
        'qa_category_id' => $category->id,
        'question' => 'How do I get cited by AI search engines?',
        'slug' => 'how-do-i-get-cited-by-ai-search-engines',
        'answer' => '<h2>Answer clearly</h2><p>Publish structured answers to real questions.</p>',
        'meta_title' => 'AI Search Citation Guide',
        'meta_description' => 'Learn how to earn citations in AI search results.',
    ]);
    $related = Question::factory()->create([
        'qa_category_id' => $category->id,
        'question' => 'What is an entity profile?',
    ]);

    $response = $this->get($live->url());

    $response
        ->assertOk()
        ->assertSee($live->question)
        ->assertSee('Publish structured answers to real questions.')
        ->assertSee($related->question)
        ->assertSee('QAPage', false)
        ->assertSee('acceptedAnswer', false)
        ->assertSee('"@type": "Answer"', false)
        ->assertSee('BreadcrumbList', false)
        ->assertSee('<link rel="canonical" href="'.$live->url().'"', false)
        ->assertSee('<title>AI Search Citation Guide</title>', false)
        ->assertSee('Learn how to earn citations in AI search results.');

    foreach ([
        Question::factory()->draft()->create(),
        Question::factory()->scheduled()->create(),
    ] as $hidden) {
        $this->get('/questions/'.$hidden->slug)->assertNotFound();
    }
});

test('Q&A answers are sanitised before public display and in schema data', function () {
    $question = Question::factory()->create([
        'question' => 'Is script content safe here?',
        'answer' => '<p>Safe answer.</p><script>alert("xss")</script><a href="javascript:alert(1)">bad link</a>',
    ]);

    $this->get($question->url())
        ->assertOk()
        ->assertSee('Safe answer.')
        ->assertDontSee('alert("xss")', false)
        ->assertDontSee('javascript:alert(1)', false);
});

test('Q&A admin uses the shared rich text editor and saves formatted answers', function () {
    $admin = adminUser();
    $category = QaCategory::factory()->create();
    $this->actingAs($admin);

    $this->get(route('admin.questions.create'))
        ->assertOk()
        ->assertSee('data-post-editor', false)
        ->assertSee('data-editor-placeholder="Write a clear, helpful answer..."', false)
        ->assertSee('data-editor-label="Answer"', false)
        ->assertSee('id="post-editor-toolbar"', false)
        ->assertSee('class="ql-header" value="2"', false)
        ->assertSee('class="ql-bold"', false)
        ->assertSee('class="ql-list" value="bullet"', false)
        ->assertSee('class="ql-link"', false)
        ->assertSee('class="ql-divider"', false)
        ->assertSee('data-post-editor-toggle', false)
        ->assertSee('name="answer"', false);

    $this->post(route('admin.questions.store'), [
        'question' => 'How do I format a rich answer?',
        'qa_category_id' => $category->id,
        'answer' => '<h2>Overview</h2>'
            .'<p><strong>Bold</strong>, <em>italic</em>, <u>underlined</u> and <a href="https://example.com" target="_blank">a link</a>.</p>'
            .'<ul><li>First point</li><li>Second point</li></ul>'
            .'<blockquote><p>A useful quote.</p></blockquote>'
            .'<script>alert(1)</script>',
        'is_published' => '1',
        'sort_order' => 0,
    ])->assertRedirect();

    $question = Question::sole();

    expect($question->answer)
        ->toContain('<h2>Overview</h2>')
        ->toContain('<strong>Bold</strong>')
        ->toContain('<em>italic</em>')
        ->toContain('<a href="https://example.com" target="_blank" rel="noopener noreferrer">a link</a>')
        ->toContain('<ul><li>First point</li><li>Second point</li></ul>')
        ->toContain('<blockquote><p>A useful quote.</p></blockquote>')
        ->not->toContain('<script>');

    $this->get(route('admin.questions.edit', $question))
        ->assertOk()
        ->assertSee('data-post-editor', false)
        ->assertSee('&lt;h2&gt;Overview&lt;/h2&gt;', false)
        ->assertSee('&lt;strong&gt;Bold&lt;/strong&gt;', false);

    $this->get($question->url())
        ->assertOk()
        ->assertSee('<h2>Overview</h2>', false)
        ->assertSee('<strong>Bold</strong>', false)
        ->assertSee('<em>italic</em>', false)
        ->assertSee('<a href="https://example.com" target="_blank" rel="noopener noreferrer">a link</a>', false)
        ->assertSee('<ul><li>First point</li><li>Second point</li></ul>', false)
        ->assertSee('<blockquote><p>A useful quote.</p></blockquote>', false)
        ->assertDontSee('alert(1)', false);

    $this->get(route('qa.index'))
        ->assertOk()
        ->assertSee('<h2>Overview</h2>', false)
        ->assertSee('<ul><li>First point</li><li>Second point</li></ul>', false);
});

test('administrators can manage Q&A categories and questions', function () {
    $admin = adminUser();
    $this->actingAs($admin);

    Cache::forget('wedo.sitemap');

    $this->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Questions &amp; Answers', false)
        ->assertSee('Q&amp;A categories', false);

    $this->post(route('admin.qa-categories.store'), [
        'name' => 'AI Search',
        'slug' => '',
        'description' => 'Questions about AI search visibility.',
        'sort_order' => 2,
        'is_active' => '1',
    ])->assertRedirect(route('admin.qa-categories.index'));

    $category = QaCategory::sole();

    expect($category->slug)->toBe('ai-search')
        ->and($category->is_active)->toBeTrue()
        ->and($category->sort_order)->toBe(2);

    $this->post(route('admin.questions.store'), [
        'question' => 'What does AI search visibility mean?',
        'slug' => '',
        'qa_category_id' => $category->id,
        'answer' => '<p>It means being accurately mentioned and cited by AI assistants.</p>',
        'meta_title' => 'AI Search Visibility',
        'meta_description' => 'A plain-English explanation of AI search visibility.',
        'is_published' => '1',
        'sort_order' => 3,
    ])->assertRedirect();

    $question = Question::sole();

    expect($question->slug)->toBe('what-does-ai-search-visibility-mean')
        ->and($question->is_published)->toBeTrue()
        ->and($question->published_at)->not->toBeNull()
        ->and($question->qa_category_id)->toBe($category->id)
        ->and($question->sort_order)->toBe(3);

    $this->get(route('admin.questions.index'))
        ->assertOk()
        ->assertSee($question->question);

    $this->put(route('admin.questions.update', $question), [
        'question' => 'What does AI search visibility mean for my business?',
        'slug' => '',
        'qa_category_id' => $category->id,
        'answer' => '<p>Updated answer content.</p>',
        'is_published' => '1',
        'sort_order' => 1,
    ])->assertRedirect(route('admin.questions.edit', $question));

    $question->refresh();

    expect($question->question)->toBe('What does AI search visibility mean for my business?')
        ->and($question->slug)->toBe('what-does-ai-search-visibility-mean')
        ->and($question->answer)->toContain('Updated answer content.')
        ->and($question->sort_order)->toBe(1);

    $this->post(route('admin.questions.toggle', $question))
        ->assertRedirect();

    expect($question->fresh()->is_published)->toBeFalse();

    $this->post(route('admin.questions.toggle', $question))
        ->assertRedirect();

    expect($question->fresh()->is_published)->toBeTrue();

    $this->put(route('admin.qa-categories.update', $category), [
        'name' => 'AI Search & Citations',
        'slug' => '',
        'description' => 'Updated category description.',
        'sort_order' => 1,
        'is_active' => '0',
    ])->assertRedirect(route('admin.qa-categories.index'));

    $category->refresh();

    expect($category->name)->toBe('AI Search & Citations')
        ->and($category->slug)->toBe('ai-search')
        ->and($category->is_active)->toBeFalse();

    $this->delete(route('admin.qa-categories.destroy', $category))
        ->assertRedirect();

    expect($question->fresh()->qa_category_id)->toBeNull();

    $this->delete(route('admin.questions.destroy', $question))
        ->assertRedirect(route('admin.questions.index'));

    expect(Question::count())->toBe(0);
});

test('admin Q&A management validates input and requires an administrator', function () {
    $category = QaCategory::factory()->create();

    $this->get(route('admin.questions.index'))->assertRedirect(route('login'));
    $this->get(route('admin.qa-categories.index'))->assertRedirect(route('login'));

    $this->actingAs(editorUser());

    $this->get(route('admin.questions.index'))->assertForbidden();
    $this->get(route('admin.qa-categories.index'))->assertForbidden();
    $this->post(route('admin.questions.store'), [])->assertForbidden();

    $this->actingAs(adminUser());

    $this->post(route('admin.questions.store'), [
        'question' => '',
        'qa_category_id' => 999999,
        'answer' => '<p></p>',
    ])->assertSessionHasErrors(['question', 'qa_category_id']);

    $this->post(route('admin.qa-categories.store'), [
        'name' => '',
        'sort_order' => -1,
    ])->assertSessionHasErrors(['name', 'sort_order']);

    $this->post(route('admin.questions.store'), [
        'question' => 'Valid question with empty answer?',
        'qa_category_id' => $category->id,
        'answer' => '<p></p>',
    ])->assertSessionHasErrors('answer');

    expect(Question::count())->toBe(0);
});

test('Q&A pages are included in footer navigation and sitemap', function () {
    $this->seed(NavigationSeeder::class);

    $footer = NavigationItem::forLocation('footer_company');
    $urls = $footer->pluck('url')->all();

    expect($urls)->toContain('/questions')
        ->and(array_search('/questions', $urls, true))->toBeLessThan(array_search('/contact', $urls, true) ?: array_search('#contact', $urls, true));

    $active = QaCategory::factory()->create(['name' => 'Websites', 'slug' => 'websites-qa', 'is_active' => true]);
    $inactive = QaCategory::factory()->inactive()->create(['slug' => 'hidden-qa']);
    $live = Question::factory()->create([
        'qa_category_id' => $active->id,
        'slug' => 'sitemap-live-question',
        'question' => 'Sitemap live question?',
    ]);
    $draft = Question::factory()->draft()->create(['slug' => 'sitemap-draft-question']);
    $scheduled = Question::factory()->scheduled()->create(['slug' => 'sitemap-scheduled-question']);

    $this->get('/')
        ->assertOk()
        ->assertSee('/questions', false);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertSee(route('qa.index'), false)
        ->assertSee($live->url(), false)
        ->assertSee($active->url(), false)
        ->assertDontSee($draft->url(), false)
        ->assertDontSee($scheduled->url(), false)
        ->assertDontSee($inactive->url(), false);
});
