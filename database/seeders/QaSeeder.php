<?php

namespace Database\Seeders;

use App\Models\QaCategory;
use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class QaSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Websites & Design' => 'Questions about planning, designing and maintaining a website that earns trust and turns visitors into enquiries.',
            'AI Search & Google Visibility' => 'How search engines, AI assistants and structured content help customers find, understand and cite your business.',
            'Hosting & Technical Care' => 'Domains, secure hosting, maintenance and the technical foundations behind a reliable website.',
            'Software & Automation' => 'Custom systems, integrations and dashboards that remove admin bottlenecks as your business grows.',
        ];

        $categoryIds = [];

        foreach ($categories as $name => $description) {
            $category = QaCategory::query()->updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'description' => $description,
                    'sort_order' => array_search($name, array_keys($categories), true) + 1,
                    'is_active' => true,
                ]
            );

            $categoryIds[$name] = $category->id;
        }

        $questions = [
            [
                'category' => 'Websites & Design',
                'question' => 'How much does a business website cost?',
                'slug' => 'how-much-does-a-business-website-cost',
                'answer' => '<p>The cost of a business website depends on scope, not just the number of pages. A focused brochure site is very different from a lead-generation platform with booking, payments or custom integrations.</p><p>When we quote a project, we look at four things:</p><ul><li><strong>Structure and content:</strong> how many pages or templates you need and how much copywriting or content support is required.</li><li><strong>Design and conversion:</strong> whether we are adapting a clear layout or designing a fully custom experience around your brand.</li><li><strong>Functionality:</strong> enquiry forms, booking flows, e-commerce, member areas or integrations with your existing tools.</li><li><strong>Ongoing care:</strong> hosting, security updates, backups and improvements after launch.</li></ul><p>The result is a fixed, itemised proposal so you can see exactly what is included. Start with a free website and digital health check and we will recommend the smallest investment that solves the real problem.</p>',
                'meta_title' => 'How Much Does a Business Website Cost? | WeDo Collective',
                'meta_description' => 'What determines the cost of a business website, from scope and content to functionality and ongoing care.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Websites & Design',
                'question' => 'How long does it take to design and launch a website?',
                'slug' => 'how-long-does-it-take-to-design-and-launch-a-website',
                'answer' => '<p>Most business websites take between <strong>four and ten weeks</strong> from kick-off to launch. The exact timeline depends on the size of the site, how quickly content is ready and how many people need to review each stage.</p><h2>Typical project stages</h2><ol><li><strong>Discovery:</strong> goals, audience, content plan and technical requirements.</li><li><strong>Structure and design:</strong> sitemap, page layouts and visual direction.</li><li><strong>Build:</strong> responsive development, content loading, forms and integrations.</li><li><strong>Quality assurance:</strong> mobile checks, speed, accessibility, tracking and search setup.</li><li><strong>Launch and handover:</strong> go-live, redirects, final checks and training on how to manage your content.</li></ol><p>The biggest cause of delays is usually content and feedback, not development. We break work into clear milestones so you always know what is due and what is blocking progress.</p>',
                'meta_title' => 'How Long Does a Website Take to Build? | WeDo Collective',
                'meta_description' => 'A clear timeline for designing and launching a business website, including the stages that affect delivery.',
                'sort_order' => 2,
            ],
            [
                'category' => 'Websites & Design',
                'question' => 'Do I need ongoing website maintenance after launch?',
                'slug' => 'do-i-need-ongoing-website-maintenance-after-launch',
                'answer' => '<p>Yes. A website is software, and software needs regular care. Without maintenance, updates, security patches and backups can fall behind, plugins or themes can break and performance gradually slips.</p><p>Ongoing care usually covers:</p><ul><li>Security updates, monitoring and backups.</li><li>Uptime and performance checks.</li><li>Content updates and small improvements.</li><li>Fixing broken links, forms or integrations.</li><li>Reviewing how the site is performing and what to improve next.</li></ul><p>The right plan depends on your website. A simple brochure site may only need occasional support, while a booking or e-commerce site needs proactive monitoring. We scope a care plan around the risk and value of the site, not a one-size-fits-all package.</p>',
                'meta_title' => 'Do I Need Website Maintenance After Launch? | WeDo Collective',
                'meta_description' => 'Why ongoing website care matters and what a practical maintenance plan should include.',
                'sort_order' => 3,
            ],
            [
                'category' => 'AI Search & Google Visibility',
                'question' => 'What is AI search visibility and why does it matter?',
                'slug' => 'what-is-ai-search-visibility-and-why-does-it-matter',
                'answer' => '<p>AI search visibility is the extent to which AI assistants and answer engines, such as ChatGPT, Google AI Overviews and Perplexity, can find, understand and accurately mention your business when someone asks a relevant question.</p><p>Traditional SEO focuses on ranking a page in a list of links. AI search also needs clear facts, consistent business information and trustworthy content that an answer engine can summarise and cite.</p><h2>What improves AI search visibility</h2><ul><li>Clear, well-structured pages that answer specific customer questions.</li><li>Consistent business details across your website and verified profiles.</li><li>Structured data such as organisation, product and question-and-answer schema.</li><li>Original expertise and helpful content published under a recognisable brand.</li><li>Accurate citations and mentions on trusted third-party sites.</li></ul><p>We approach AI search as an extension of good SEO and web structure: make the business easy to understand, verify and reference.</p>',
                'meta_title' => 'What Is AI Search Visibility? | WeDo Collective',
                'meta_description' => 'AI search visibility explained: how AI assistants find and cite businesses, and what improves your chances.',
                'sort_order' => 1,
            ],
            [
                'category' => 'AI Search & Google Visibility',
                'question' => 'How do I get my business cited by ChatGPT and AI search engines?',
                'slug' => 'how-do-i-get-my-business-cited-by-chatgpt-and-ai-search-engines',
                'answer' => '<p>AI assistants cite businesses when they can identify the business, understand its expertise and find clear evidence on the web. There is no paid shortcut, but there is a practical process.</p><ol><li><strong>Define your entity:</strong> use one consistent business name, service list, location and contact details everywhere.</li><li><strong>Answer real questions:</strong> publish specific Q&amp;A and service pages that directly address what customers ask.</li><li><strong>Use structured data:</strong> add schema markup so search engines and AI tools can parse your organisation, services and answers reliably.</li><li><strong>Strengthen profiles:</strong> complete Google Business Profile, relevant directories and professional listings with matching details.</li><li><strong>Earn trustworthy mentions:</strong> publish expertise and seek accurate references from credible publications and partners.</li><li><strong>Measure and refresh:</strong> test prompts regularly, see which sources are cited and update outdated facts.</li></ol><p>Citations are earned through clarity and credibility. Our AI Search &amp; Business Profile service prepares the content, profiles and verification documents that support that work.</p>',
                'meta_title' => 'How to Get Cited by ChatGPT and AI Search | WeDo Collective',
                'meta_description' => 'Practical steps to help ChatGPT, Google AI Overviews and other AI search tools understand and cite your business.',
                'sort_order' => 2,
            ],
            [
                'category' => 'AI Search & Google Visibility',
                'question' => 'How is AEO different from SEO and GEO?',
                'slug' => 'how-is-aeo-different-from-seo-and-geo',
                'answer' => '<p>The terms overlap, but they describe different parts of the same goal: being discoverable and trusted online.</p><ul><li><strong>SEO (Search Engine Optimisation)</strong> improves how well your pages rank in search results for relevant queries.</li><li><strong>AEO (Answer Engine Optimisation)</strong> structures content so it can be selected as a direct answer for a specific question, often in featured snippets, voice results or AI summaries.</li><li><strong>GEO (Generative Engine Optimisation)</strong> focuses on being understood, recommended and cited by generative AI systems that synthesise answers from multiple sources.</li></ul><p>In practice, they share foundations: clear site architecture, fast pages, accurate content, structured data and consistent business information. AEO and GEO add emphasis on direct question-and-answer formats, entity clarity and third-party trust signals.</p>',
                'meta_title' => 'AEO vs SEO vs GEO Explained | WeDo Collective',
                'meta_description' => 'The difference between SEO, AEO and GEO and how the three work together for search and AI visibility.',
                'sort_order' => 3,
            ],
            [
                'category' => 'Hosting & Technical Care',
                'question' => 'What is included in secure website hosting?',
                'slug' => 'what-is-included-in-secure-website-hosting',
                'answer' => '<p>Secure hosting is more than server space. It is the stack of infrastructure and safeguards that keeps your website available, fast and protected.</p><p>A solid hosting setup includes:</p><ul><li>Reliable servers with good uptime and performance.</li><li>SSL certificates so traffic is encrypted over HTTPS.</li><li>Firewall, malware scanning and timely software updates.</li><li>Automated backups with a tested recovery process.</li><li>Monitoring for downtime, errors and certificate expiry.</li><li>Email or DNS configuration connected correctly to your domain.</li></ul><p>We handle domain registration, SSL, hosting and launch as one end-to-end setup so you do not have to coordinate several providers when something goes wrong.</p>',
                'meta_title' => 'What Is Included in Secure Website Hosting? | WeDo Collective',
                'meta_description' => 'What secure website hosting includes, from SSL and backups to monitoring and DNS setup.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Hosting & Technical Care',
                'question' => 'Can you migrate my existing website without losing content or search rankings?',
                'slug' => 'can-you-migrate-my-website-without-losing-content-or-rankings',
                'answer' => '<p>Yes, when the migration is planned properly. Moving a website safely means preserving content, URLs and technical signals that search engines rely on.</p><p>Our migration process includes:</p><ul><li>Auditing existing pages, files, forms and integrations.</li><li>Backing up the old site before any change.</li><li>Rebuilding or transferring content and checking it page by page.</li><li>Mapping old URLs to new ones and applying permanent 301 redirects.</li><li>Preserving titles, meta descriptions and structured data where appropriate.</li><li>Submitting the updated sitemap and monitoring search performance after launch.</li></ul><p>Some ranking fluctuation is normal immediately after a move, but a careful redirect map and clean technical setup protect the value you have already built.</p>',
                'meta_title' => 'Website Migration Without Losing Rankings | WeDo Collective',
                'meta_description' => 'How a careful website migration preserves content, URLs and search rankings with redirects and QA.',
                'sort_order' => 2,
            ],
            [
                'category' => 'Software & Automation',
                'question' => 'When does my business need custom software instead of spreadsheets?',
                'slug' => 'when-does-my-business-need-custom-software-instead-of-spreadsheets',
                'answer' => '<p>Spreadsheets are excellent for starting out, but they become a bottleneck when several people rely on the same data, updates happen in real time or mistakes become costly.</p><p>Consider a custom system when you notice:</p><ul><li>The same information is captured in more than one place.</li><li>Staff spend hours copying data, sending reminders or reconciling stock.</li><li>You cannot see current sales, orders or pipeline without asking someone.</li><li>Customers or field teams need a simple portal to place orders or update jobs.</li><li>Reports are inconsistent or arrive too late to make decisions.</li></ul><p>A good custom system does not need to replace everything at once. We usually start with the process causing the most friction, connect it to your existing tools and expand from there.</p>',
                'meta_title' => 'When Do You Need Custom Business Software? | WeDo Collective',
                'meta_description' => 'Signs that spreadsheets are holding your business back and how to approach custom software and automation.',
                'sort_order' => 1,
            ],
            [
                'category' => 'Software & Automation',
                'question' => 'Can you connect our CRM, inventory, sales and reporting tools?',
                'slug' => 'can-you-connect-crm-inventory-sales-and-reporting-tools',
                'answer' => '<p>Yes. Most growing businesses end up with separate tools for leads, stock, sales, field teams and finance. When those systems do not talk to each other, data gets re-entered and decisions are based on outdated numbers.</p><p>We integrate existing software through APIs or build lightweight custom modules where an integration is not practical. A typical project might connect:</p><ul><li>Website enquiries and lead forms into a CRM or sales pipeline.</li><li>Stock and order data across retail, warehouse and field teams.</li><li>Invoicing or payment records into a central dashboard.</li><li>Automated notifications and follow-ups that replace manual reminders.</li></ul><p>We start by mapping your current workflow and data, then recommend the simplest integration or dashboard that gives your team one reliable view of what is happening.</p>',
                'meta_title' => 'Connecting CRM, Inventory and Sales Systems | WeDo Collective',
                'meta_description' => 'How software integration and live dashboards connect CRM, inventory, sales and reporting tools.',
                'sort_order' => 2,
            ],
        ];

        $now = now();

        foreach ($questions as $question) {
            Question::query()->firstOrCreate(
                ['slug' => $question['slug']],
                [
                    'qa_category_id' => $categoryIds[$question['category']] ?? null,
                    'question' => $question['question'],
                    'answer' => $question['answer'],
                    'meta_title' => $question['meta_title'],
                    'meta_description' => $question['meta_description'],
                    'is_published' => true,
                    'published_at' => $now,
                    'sort_order' => $question['sort_order'],
                ]
            );
        }
    }
}
