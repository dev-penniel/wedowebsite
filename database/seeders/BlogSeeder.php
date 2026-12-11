<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('is_admin', true)->orderBy('id')->first()
            ?? User::query()->orderBy('id')->firstOrFail();

        $editor = User::query()->where('email', 'editor@wedocollective.co.za')->first() ?? $author;

        $categories = [
            'Strategy' => 'Positioning, offers and the commercial decisions that make growth repeatable.',
            'Search & AI' => 'SEO, generative engine optimization and the future of organic discovery.',
            'Paid Media' => 'Google, Meta and the measurement discipline behind profitable campaigns.',
            'Analytics' => 'First-party measurement, attribution and dashboards you can trust.',
            'Web & Development' => 'Conversion-focused design, performance and custom digital systems.',
            'E-commerce' => 'Storefronts, retention and the operational details that turn traffic into revenue.',
            'Academy' => 'Courses, cohorts and playbooks for teams building in-house capability.',
        ];

        foreach ($categories as $name => $description) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'meta_title' => $name.' insights — WeDo Collective',
                    'meta_description' => $description,
                    'is_active' => true,
                ]
            );
        }

        $tagNames = [
            'ai search', 'seo', 'geo', 'growth', 'conversion', 'analytics',
            'attribution', 'paid media', 'first-party data', 'web design',
            'ecommerce', 'brand', 'academy', 'measurement', 'strategy',
        ];

        $tagIds = [];

        foreach ($tagNames as $name) {
            $tagIds[$name] = Tag::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => 'Articles about '.$name.' from the WeDo Collective journal.']
            )->id;
        }

        $posts = [
            [
                'title' => 'Why AI search is rewriting the rules of organic growth',
                'slug' => 'why-ai-search-is-rewriting-organic-growth',
                'category' => 'Search & AI',
                'tags' => ['ai search', 'seo', 'geo', 'strategy'],
                'author' => $author,
                'days_ago' => 4,
                'is_featured' => true,
                'featured_image' => 'images/wedo-ad.jpeg',
                'image_alt' => 'WeDo Collective generative engine optimization service',
                'excerpt' => 'Rankings are still useful, but they are no longer the whole game. Here is how discovery is shifting from blue links to cited answers — and what to do about it.',
                'body' => <<<'MD'
## The interface changed before the strategy did

For two decades, organic growth followed a familiar pattern: publish useful pages, earn links, rank for intent-led keywords, and watch sessions arrive. That model still matters, but a growing share of buying research now happens inside AI assistants that answer questions directly.

When someone asks an assistant for “the best performance marketing partner for a mid-sized retailer”, the response is assembled from sources the model trusts. Your page may be part of that answer without ever receiving a click. Or a competitor may be cited while you are invisible.

That is the shift: from competing for positions to competing for **inclusion**.

## From rankings to citations

Generative engines do not simply match keywords. They look for entities, corroboration and clarity. A page that clearly explains who you are, what you do, who you serve and how you are different gives the model something reliable to work with.

Three signals consistently show up in the work we do:

- **Entity clarity.** Consistent names, services and locations across your site, profiles and directories.
- **Answer-shaped content.** Sections that resolve a specific question in plain language, with evidence and named sources.
- **Corroboration.** Mentions, reviews, partnerships and citations on sites the model already trusts.

This is why generative engine optimization (GEO) is not a replacement for SEO. It is an extension of the same discipline, applied to a new retrieval layer.

## What generative engines reward

Assistant answers reward specificity. Vague claims such as “we deliver results” are easy to ignore. Concrete statements are easier to quote: “We rebuilt the checkout flow for a South African retailer and reduced abandoned carts by 23% in six weeks.”

Structure helps too. Descriptive headings, short paragraphs, tables and internal links make a page easier to parse and easier to trust. Schema markup does not guarantee inclusion, but it removes ambiguity about the entity behind the content.

> The goal is not to trick a model into citing you. It is to become the most legible, credible answer in your category.

## A practical starting point

Start with the questions your best salesperson hears in the first fifteen minutes of a call. Map each one to a page that answers it directly. Then tighten the entity signals around your brand and measure the result.

If you want a structured starting point, request our [free growth audit](/#audit) and we will review your search visibility, content structure and citation footprint together.
MD,
            ],
            [
                'title' => 'The growth audit: five questions that expose your real bottlenecks',
                'slug' => 'growth-audit-five-questions',
                'category' => 'Strategy',
                'tags' => ['growth', 'strategy', 'conversion', 'measurement'],
                'author' => $author,
                'days_ago' => 12,
                'excerpt' => 'Most growth problems look like traffic problems. They usually are not. Five questions we ask before recommending a single campaign.',
                'body' => <<<'MD'
## Start with the constraint, not the channel

It is tempting to respond to a revenue plateau with a new campaign. More traffic feels like progress. But if the underlying constraint is a confusing offer, a slow checkout or a sales team that cannot follow up, additional traffic simply makes the leak more expensive.

A useful audit begins with one question: **where does the system break?**

## The five questions

### 1. Who is the offer actually for?

“Everyone” is not a market. A clear ideal customer profile changes the message, the proof you need and the channels worth testing. If two people in the business describe the buyer differently, the website is probably speaking to neither.

### 2. What is the measurable next step?

A homepage can be beautiful and still fail if the visitor does not know what to do next. Every high-intent page should have one obvious action, one alternative for people who are not ready, and a reason to trust you before they take it.

### 3. Where does the funnel leak?

Pull a month of data and compare three numbers: sessions, qualified enquiries and closed revenue. If sessions are healthy but enquiries are weak, the problem is message or UX. If enquiries are healthy but close rates are low, the problem is qualification or sales process.

### 4. What evidence do we have?

Buyers do not need more adjectives. They need proof: named case studies, before-and-after numbers, reviews, guarantees and a clear picture of what working together looks like. Evidence compounds across every channel.

### 5. What will we measure after 30, 60 and 90 days?

A growth plan without checkpoints is a hope. Define leading indicators — demo requests, add-to-cart rate, reply rate — and a decision rule for each one. If the indicator does not move, change the hypothesis rather than adding another channel.

## What happens next

Once those answers are written down, the channel plan becomes much less mysterious. You know which pages need work, which audiences deserve budget and which metrics should trigger a rethink.

If you would like an outside view, our [free growth audit](/#audit) walks through these questions with your team and produces a prioritised action list.
MD,
            ],
            [
                'title' => 'Attribution without the guesswork: a practical measurement stack',
                'slug' => 'attribution-without-guesswork',
                'category' => 'Analytics',
                'tags' => ['analytics', 'attribution', 'measurement', 'first-party data'],
                'author' => $editor,
                'days_ago' => 21,
                'excerpt' => 'Platform dashboards disagree, cookies disappear and everyone has a different number. A first-party measurement stack brings the conversation back to reality.',
                'body' => <<<'MD'
## Why the numbers never match

Open Google Ads, Meta Ads Manager and your CRM on the same morning and you will usually see three different versions of the truth. Each platform counts conversions with its own window, its own identity signals and its own incentive to look good.

That does not mean measurement is broken. It means measurement needs an owner.

## Build the spine first

Before adding another dashboard, make sure four things are stable:

- **A consistent UTM taxonomy.** Lowercase source and medium, one naming convention per campaign, and a documented list the whole team uses.
- **Server-side capture.** Record the landing page, referrer and campaign on the lead itself, not only in a third-party tool.
- **A single conversion definition.** Decide what counts as a qualified enquiry and use that definition everywhere.
- **Consent-aware analytics.** Respect the visitor’s choice, then measure the population that has opted in without pretending it is the whole market.

Our own first-party analytics does exactly this: page views and sessions live in the same database as the enquiry record, with no raw IP address and no advertising profile.

## Use three layers, not one

A practical stack has three layers:

1. **Behavioural analytics** — what people do on the site: landing pages, scroll depth, form starts, drop-off points.
2. **Platform reporting** — what the ad platforms believe happened, used for optimisation inside each platform.
3. **Business outcomes** — qualified leads, pipeline and revenue from the CRM.

When the layers disagree, the business outcome wins. The other two explain why.

## Make incrementality a habit

The most useful question is not “which channel gets credit?” but “what would have happened without this activity?” Run holdout tests, pause campaigns deliberately and compare matched audiences. Small, repeated experiments teach you more than a perfect attribution model.

## A dashboard people actually use

A good dashboard answers three questions in under a minute: Are we on track? Where is the constraint? What should we do next? Everything else is supporting detail.

If your reporting feels heavier than the decisions it supports, start with our [growth audit](/#audit). We will help you simplify the stack and define the numbers that matter.
MD,
            ],
            [
                'title' => 'Paid media in a post-cookie world',
                'slug' => 'paid-media-post-cookie',
                'category' => 'Paid Media',
                'tags' => ['paid media', 'first-party data', 'measurement', 'growth'],
                'author' => $author,
                'days_ago' => 32,
                'excerpt' => 'Less third-party signal does not have to mean worse performance. The teams winning now are investing in creative, first-party data and honest experiments.',
                'body' => <<<'MD'
## The easy era is over

For years, paid media could lean on third-party cookies to find the right person, attribute the conversion and optimise automatically. Signal loss changed that. Platforms still work, but the margin for lazy creative and vague offers has narrowed.

The response is not nostalgia. It is better fundamentals.

## Creative is the new targeting

When granular targeting is limited, the ad itself does more of the qualification. Strong creative names the audience, states the problem and shows the proof. It also gives the platform more diverse signals about who responds.

Practical moves:

- Produce more variations of the **first three seconds**, not more variations of the same idea.
- Write for a specific buyer and a specific moment, then let the algorithm find more people like that.
- Refresh winning concepts before fatigue sets in, not after performance collapses.

## First-party data is the durable advantage

Your CRM, enquiry forms and newsletter list are assets no platform can take away. Capture the minimum useful information, keep it clean and use it to build audiences responsibly.

Consent still matters. A smaller, well-labelled audience usually outperforms a large, ambiguous one.

## Measure incrementality, not just attribution

Platform-reported ROAS is an optimisation signal, not an accounting statement. Pair it with business outcomes and run controlled tests:

- Geo holdouts for always-on campaigns.
- Pause tests for retargeting.
- Matched audience splits for creative concepts.

Document the hypothesis before the test and the decision rule after it. Otherwise the result becomes a story rather than a lesson.

## What to do this quarter

Audit your UTM discipline, rewrite your three best-performing ads around a sharper buyer, and pick one channel to test incrementally. Those three moves are unglamorous and usually more valuable than another dashboard.

Need a second pair of eyes? Our team can review your account structure and measurement plan as part of a [free growth audit](/#audit).
MD,
            ],
            [
                'title' => 'Building a conversion engine, not just a website',
                'slug' => 'conversion-engine-not-just-a-website',
                'category' => 'Web & Development',
                'tags' => ['web design', 'conversion', 'growth', 'strategy'],
                'author' => $editor,
                'days_ago' => 44,
                'excerpt' => 'A website is a delivery mechanism for trust, clarity and action. Treat it like a system that improves every month, not a project that ends at launch.',
                'body' => <<<'MD'
## Launch is the starting line

Most websites are judged on how they look in a proposal. The useful question is different: what happens after a stranger lands on the page with a problem, a budget and very little patience?

A conversion engine is a site designed to answer that question repeatedly, with evidence and iteration.

## Four layers that matter

### Clarity

The visitor should understand three things within seconds: what you do, who it is for and what to do next. Clever headlines that require interpretation are expensive.

### Speed

Performance is a conversion feature. Compress images, remove unnecessary scripts, use a CDN and test on a mid-range phone over a mobile connection. Our own site keeps optional tracking behind consent for exactly this reason.

### Proof

Testimonials, case studies, numbers and named clients reduce perceived risk. Put proof next to the decision, not buried on a separate page.

### Friction

Every extra field, unclear label and unexpected step costs conversions. Ask for the minimum needed to qualify an enquiry, then collect the rest in conversation.

## Instrument the journey

Track landing pages, form starts, form submissions and the pages viewed before conversion. Add server-side events so the data survives ad blockers and browser restrictions. Then review the funnel every month with one question: where did intent drop?

## Iterate in small, honest increments

A/B tests are useful when traffic supports them. When it does not, use qualitative research, session recordings and direct conversations. Change one meaningful thing, measure the outcome and write down what you learned.

## A system, not a sculpture

The best-performing sites we work on are not the ones with the most dramatic redesigns. They are the ones with a weekly rhythm of small improvements, clear ownership and a shared definition of success.

If your site looks good but does not convert, start with the [growth audit](/#audit). We will map the journey and show you where the friction is.
MD,
            ],
            [
                'title' => 'What we learned scaling e-commerce in South Africa',
                'slug' => 'scaling-ecommerce-south-africa',
                'category' => 'E-commerce',
                'tags' => ['ecommerce', 'growth', 'conversion', 'strategy'],
                'author' => $author,
                'days_ago' => 58,
                'excerpt' => 'Payments, logistics and trust shape the online buying experience long before a clever campaign does. Notes from stores that grew without sacrificing margin.',
                'body' => <<<'MD'
## The checkout is a local product

Global playbooks assume a checkout that South African shoppers often do not share. Payment preferences vary, data costs matter and delivery expectations are shaped by a handful of familiar brands.

The stores that scale well treat checkout as a local product decision, not a template.

## Payments and trust

Offer the methods people already use, explain fees before the final step and make the return policy easy to find. A visible support number and a physical address do more for trust than another badge.

Instant EFT, card, digital wallets and buy-now-pay-later options each attract different customers. Test them with real cohorts and watch conversion by payment method, not just overall.

## Delivery is part of the product

Delivery speed and reliability affect repeat purchase more than most acquisition tactics. Be explicit about dispatch cut-offs, tracking and what happens when something goes wrong.

Where possible, use delivery promise data in your ads and on product pages. “Order before 12:00 for next-day dispatch” is a conversion feature.

## Mobile-first is not a slogan

Most traffic arrives on a phone, often on a constrained connection. Compress images, lazy-load below the fold and remove third-party scripts that do not earn their weight. Test the full purchase on a mid-range Android device, not only on a desktop.

## Retention compounds

Acquisition gets the attention, but repeat customers make the economics work. Build a simple post-purchase sequence: dispatch confirmation, delivery follow-up, a useful care guide and a reason to return.

Measure repeat rate by cohort and by first product category. The insights are usually more actionable than another top-of-funnel report.

## A practical next step

Pick one friction point — payment, delivery promise, product page speed or post-purchase communication — and fix it properly. Then measure the effect on conversion and repeat rate before moving to the next.

Want help prioritising? Our [free growth audit](/#audit) reviews the full journey from first click to second purchase.
MD,
            ],
            [
                'title' => 'The executive case for generative engine optimization',
                'slug' => 'executive-case-generative-engine-optimization',
                'category' => 'Search & AI',
                'tags' => ['geo', 'ai search', 'brand', 'strategy'],
                'author' => $author,
                'days_ago' => 73,
                'excerpt' => 'GEO is not a niche SEO tactic. It is a board-level question about whether your brand is legible to the systems now shaping discovery.',
                'body' => <<<'MD'
## A new distribution layer

Every major shift in discovery creates a new distribution layer. Search did it. Social feeds did it. AI assistants are doing it now, and the companies that understand the layer early tend to enjoy a durable advantage.

For executives, the question is simple: when a buyer asks an AI assistant for a shortlist, does your brand appear, and is the description accurate?

## Why this is not just marketing

Inaccurate or missing information affects pipeline, hiring, partnerships and investor perception. If the model describes your business using outdated positioning, that is a brand problem with commercial consequences.

GEO work therefore sits at the intersection of marketing, communications, product and legal. It needs an owner with authority across those functions.

## What good looks like

- A canonical description of the business that is consistent everywhere.
- Service and product pages that answer real questions with evidence.
- Structured data that makes the entity unambiguous.
- Third-party corroboration: reviews, directories, partner pages and press.
- A measurement habit that tracks citations and branded demand, not only clicks.

## Measure what matters

Clicks are a lagging indicator. Track branded search volume, direct traffic, citation frequency in assistant answers and the quality of inbound enquiries. Survey sales teams about how buyers arrive. None of these is perfect; together they tell a clearer story.

## Start small, stay consistent

Choose ten high-value questions, document the current answers, fix the most inaccurate or incomplete sources and re-check monthly. Consistency beats a one-off content sprint.

If you would like a structured assessment, request our [free growth audit](/#audit). We will review how your brand appears across search and AI-assisted discovery.
MD,
            ],
            [
                'title' => 'Inside WeDo Academy: turning teams into growth operators',
                'slug' => 'inside-wedo-academy',
                'category' => 'Academy',
                'tags' => ['academy', 'growth', 'strategy', 'measurement'],
                'author' => $editor,
                'days_ago' => 88,
                'excerpt' => 'Courses are easy to buy and hard to apply. The Academy is built around cohorts, real briefs and the habits that make marketing capability stick.',
                'body' => <<<'MD'
## Why most training does not stick

A team can sit through a workshop, nod along and return to the same weekly rhythm the next morning. Knowledge without practice fades quickly. Capability needs repetition, feedback and a real problem to solve.

WeDo Academy is designed around that reality.

## Cohorts, not content libraries

Each cohort works on a live brief from the business. Participants learn a framework, apply it to their own funnel and present the result to peers and a senior strategist. The output is not a certificate; it is a decision the business can act on.

Modules cover:

- Performance marketing fundamentals and budget allocation.
- Search visibility, including generative engine optimization.
- First-party analytics and reporting that supports decisions.
- Conversion-focused web and landing page practice.
- AI-assisted workflows with clear quality controls.

## The operating habits

Between sessions, teams run small assignments: rewrite a landing page, instrument a form, audit a campaign. The point is to build a weekly habit of measurement and improvement that survives after the course ends.

## Who it is for

The Academy suits in-house marketers, founders and operators who own a number and want to understand the system behind it. It is deliberately practical. We assume curiosity, not prior technical depth.

## How to join

Cohorts run at scheduled points through the year, with corporate programmes available for larger teams. Start by telling us about your team and the outcome you need. The [contact section](/#contact) is the right place to begin.
MD,
            ],
            [
                'title' => '2026 search visibility forecast: what changes, what does not',
                'slug' => '2026-search-visibility-forecast',
                'category' => 'Search & AI',
                'tags' => ['seo', 'ai search', 'geo', 'measurement'],
                'author' => $author,
                'days_ago' => null,
                'status' => 'scheduled',
                'publish_in_days' => 4,
                'excerpt' => 'A working forecast for the year ahead: more AI-assisted research, stronger entity signals and a premium on original evidence.',
                'body' => <<<'MD'
## The direction of travel

Search is not disappearing. It is splitting into more surfaces: classic results, AI-generated answers, social search and in-app discovery. The winning strategy is built around being legible and credible across all of them.

## What changes

- More zero-click research inside assistants and answer panels.
- Greater weighting of entity consistency and third-party corroboration.
- Faster content refresh cycles as models retrieve recent sources.
- More scrutiny of claims, authorship and first-hand experience.

## What does not

Useful content still wins. Clear positioning still wins. Technical health still matters. Measurement still requires a definition of success that the business agrees on.

## Prepare now

Audit your canonical descriptions, publish evidence-led answers to real buyer questions and set up a monthly review of how your brand appears in AI-assisted discovery.

This article is scheduled to publish as part of our 2026 planning series.
MD,
            ],
            [
                'title' => 'The anatomy of a high-converting landing page',
                'slug' => 'anatomy-high-converting-landing-page',
                'category' => 'Web & Development',
                'tags' => ['conversion', 'web design', 'strategy'],
                'author' => $editor,
                'days_ago' => null,
                'status' => 'draft',
                'excerpt' => 'A section-by-section breakdown of the pages that turn paid traffic into qualified conversations.',
                'body' => <<<'MD'
## Draft outline

This article is still being written. It will cover the hero, proof, offer framing, form design and the post-submit experience.

## Hero

- One clear promise.
- One primary action.
- Proof within the first screen.

## Body

- The problem in the buyer’s words.
- How the solution works.
- Evidence and case studies.

## Form

- Minimum viable fields.
- Clear privacy note.
- Helpful success state.
MD,
            ],
        ];

        foreach ($posts as $data) {
            $category = Category::where('slug', Str::slug($data['category']))->first();
            $status = $data['status'] ?? 'published';

            $publishedAt = match ($status) {
                'published' => now()->subDays((int) $data['days_ago'])->setTime(9, 0),
                'scheduled' => now()->addDays((int) ($data['publish_in_days'] ?? 3))->setTime(9, 0),
                default => null,
            };

            $post = Post::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'author_id' => $data['author']->id,
                    'category_id' => $category?->id,
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'body' => trim($data['body']),
                    'featured_image' => $data['featured_image'] ?? null,
                    'image_alt' => $data['image_alt'] ?? null,
                    'status' => $status,
                    'published_at' => $publishedAt,
                    'meta_title' => $data['title'].' — WeDo Collective',
                    'meta_description' => $data['excerpt'],
                    'og_title' => $data['title'],
                    'og_description' => $data['excerpt'],
                    'og_image' => $data['featured_image'] ?? null,
                    'robots' => 'index,follow',
                    'schema_type' => 'BlogPosting',
                    'is_featured' => (bool) ($data['is_featured'] ?? false),
                    'show_in_sitemap' => true,
                ]
            );

            $post->tags()->sync(collect($data['tags'])->map(fn ($tag) => $tagIds[$tag])->all());
        }
    }
}
