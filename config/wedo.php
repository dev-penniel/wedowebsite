<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Editable content defaults
    |--------------------------------------------------------------------------
    | These values seed the settings table. Anything stored in the database
    | overrides the defaults here, which keeps the site working even before
    | the first migration/seed run.
    */
    'defaults' => [
        // Brand & contact
        'site.name' => 'WeDo Collective',
        'site.legal_name' => 'WeDo Creative Agency',
        'site.tagline' => 'Performance Marketing Engineered for Growth',
        'site.description' => 'WeDo Collective engineers performance marketing, brand growth and data-driven acceleration for ambitious businesses.',
        'site.email' => 'info@wedocollective.co.za',
        'site.phone' => '+27 62 035 5158',
        'site.phone_link' => '+27620355158',
        'site.location' => 'South Africa · Working worldwide',
        'site.logo' => 'images/wedologo.svg',
        'site.footer_logo' => 'images/wedologo-footer.svg',
        'site.favicon' => 'images/favicon.svg',
        'site.copyright' => '©2026 WeDo Creative Agency. All rights reserved.',
        'site.social_facebook' => 'https://www.facebook.com/profile.php?id=61596043059388',
        'site.social_instagram' => 'https://www.instagram.com/wedo.cr8/',
        'site.social_tiktok' => 'https://www.tiktok.com/@wedo.cr8',
        'site.social_linkedin' => '',

        // Homepage – hero
        'home.hero_eyebrow' => 'PERFORMANCE · STRATEGY · GROWTH',
        'home.hero_title' => 'Performance marketing engineered for scalable revenue.',
        'home.hero_highlight' => 'engineered',
        'home.hero_subtitle' => 'Master the next generation of digital marketing. From generative engine optimization to algorithmic growth frameworks, our executive modules transform ambitious teams into industry leaders.',
        'home.hero_cta_label' => 'View Courses',
        'home.hero_cta_url' => '#academy',
        'home.hero_secondary_label' => 'Explore what we do',
        'home.hero_secondary_url' => '#services',
        'home.hero_footnote' => 'Built for ambitious brands ready to move forward.',
        'home.hero_bar_items' => ['INDEPENDENT THINKING.', 'MEASURABLE OUTCOMES.', 'BUILT TO SCALE.'],

        // Homepage – services
        'home.services_eyebrow' => 'WHAT WE DO',
        'home.services_title' => 'Our Capabilities',
        'home.services_highlight' => 'Capabilities',
        'home.services_lead' => '',
        'home.service_cards' => [
            [
                'kicker' => 'RELIABILITY',
                'title' => 'Web Hosting',
                'description' => 'Secure, high-performance hosting solutions built for speed, reliability, and the growth of your digital presence.',
                'art' => 'hosting',
                'link' => '/hosting',
            ],
            [
                'kicker' => 'CREATIVITY',
                'title' => 'Web Design',
                'description' => 'Beautiful, conversion-focused websites that communicate your brand, engage audiences, and turn visitors into customers.',
                'art' => 'design',
                'link' => '#audit',
            ],
            [
                'kicker' => 'PERFORMANCE',
                'title' => 'Paid Media & Marketing',
                'description' => 'Strategic Google and Meta campaigns, digital marketing, and audience targeting designed to increase visibility and drive measurable growth.',
                'art' => 'paid',
                'link' => '#audit',
            ],
            [
                'kicker' => 'INNOVATION',
                'title' => 'Development',
                'description' => 'Custom web applications, business systems, and digital solutions engineered to automate operations and solve complex challenges.',
                'art' => 'development',
                'link' => '#audit',
            ],
            [
                'kicker' => 'VISIBILITY',
                'title' => 'SEO & GEO Growth',
                'description' => 'Search engine optimization and generative engine strategies that improve rankings, strengthen discoverability, and expand organic reach.',
                'art' => 'search',
                'link' => '#audit',
            ],
            [
                'kicker' => 'CONVERSION',
                'title' => 'E-Commerce',
                'description' => 'Powerful online storefronts, seamless shopping experiences, and integrated payment solutions built to turn products into sales.',
                'art' => 'commerce',
                'link' => '#audit',
            ],
        ],

        // Homepage – statement
        'home.statement_eyebrow' => 'THE WEDO APPROACH',
        'home.statement_copy' => 'We build scalable marketing engines backed by transparent analytics, proprietary optimization models, and',
        'home.statement_highlight' => 'zero binding long-term contracts.',

        // Homepage – academy
        'home.academy_eyebrow' => "LEARN WHAT'S NEXT",
        'home.academy_title' => 'WeDo Academy',
        'home.academy_highlight' => 'Academy',
        'home.academy_lead' => 'Industry-led courses in digital marketing, search visibility, software development, and AI built for teams ready to scale.',
        'home.academy_body' => 'Hands-on cohorts, technical workshops, and battle-tested playbooks designed to turn complex digital skills into real business growth.',
        'home.academy_cta_label' => 'Explore the Academy',
        'home.academy_cta_url' => '#contact',
        'home.academy_strip' => ['GENERATIVE ENGINE OPTIMIZATION', 'SEMANTIC BRAND AUTHORITY', 'PREDICTIVE AUDIENCE MAPPING'],

        // Homepage – why
        'home.why_eyebrow' => 'THE DIFFERENCE',
        'home.why_title' => 'Why WeDo',
        'home.why_highlight' => 'WeDo',
        'home.why_lead' => "Growth is not guesswork. It's a system of clear decisions, rigorous execution and measurable progress.",
        'home.why_cards' => [
            [
                'title' => 'Transparent ROI',
                'description' => 'Real-time client dashboards track every dollar spent directly against pipeline revenue and verifiable conversion metrics.',
            ],
            [
                'title' => 'Flexible Retainer Partnerships',
                'description' => 'Retainer solutions tailored to your business needs, with clear deliverables, dedicated support, and the flexibility to scale as your goals evolve.',
            ],
            [
                'title' => 'AI Search Models',
                'description' => 'Dynamic intent mapping and algorithmic semantic optimization capture high-value organic traffic ahead of competitor curves.',
            ],
            [
                'title' => 'Growth Squad',
                'description' => 'Dedicated senior strategists, copywriters, and performance engineers integrated directly into your growth stack.',
            ],
        ],

        // Homepage – results
        'home.results_eyebrow' => 'EXPERIENCE THAT DELIVERS',
        'home.results_title' => 'Decades of expertise. One shared vision.',
        'home.results_highlight' => 'One shared vision.',
        'home.results_lead' => 'We deploy quantitative growth frameworks that systematically maximize ROAS across multi-channel campaigns with rigorous conversion tracking and full attribution.

Our team brings together decades of experience across technology, marketing, commercial strategy and business development.

Our collective experience spans over digital development, business growth, marketing strategy and commercial operations across diverse industries.

We don\'t just bring ideas to the table. We bring the experience, technical capability and strategic thinking make them happen.',
        'home.results_stat' => '45',
        'home.results_stat_label' => 'COMBINED EXPERIENCE',
        'home.results_cta_label' => 'Request a free AUDIT',
        'home.results_cta_url' => '#audit',

        // Homepage – audit section
        'home.audit_eyebrow' => 'PERFORMANCE AUDIT',
        'home.audit_title' => 'Request Your Free Growth Audit',
        'home.audit_highlight' => 'Free Growth Audit',
        'home.audit_copy' => 'Submit your website details and primary business goals below. Our growth strategists will analyze your acquisition funnel, SEO visibility, and conversion bottlenecks.',
        'home.audit_aside' => 'Clarity before commitment.',
        'home.audit_aside_strong' => "Let's find your next growth lever.",

        // Footer
        'footer.description' => 'Performance marketing, brand engineering, and data-driven acceleration for high-growth enterprises and ambitious brands worldwide.',
        'footer.cta_eyebrow' => "LET'S MAKE THE NEXT MOVE",
        'footer.cta_heading' => 'Stay Ahead of the Curve',
        'footer.cta_label' => 'Book Strategy Call',
        'footer.cta_url' => 'mailto:info@wedocollective.co.za?subject=Strategy%20Call',

        // Hosting page
        'hosting.eyebrow' => 'WEB HOSTING · COMING SOON',
        'hosting.title' => 'Your next home on the web.',
        'hosting.highlight' => 'web.',
        'hosting.copy' => "We're preparing our web hosting service to give your website a reliable home. Our hosting platform is currently under construction, but you can register your interest today and our team will get in touch when we're ready.",
        'hosting.note_title' => "We're getting things ready.",
        'hosting.note_copy' => "Leave your details and we'll contact you with the next steps.",
        'hosting.form_heading' => 'Ready to host with us?',
        'hosting.form_intro' => "Tell us a little about yourself and what you're looking to host. We'll be in touch.",
        'hosting.form_cta' => 'Register my interest',
        'hosting.privacy' => 'Your details will only be used to respond to your hosting enquiry.',

        // AI verification popup
        'popup.enabled' => '1',
        'popup.delay' => '2',
        'popup.eyebrow' => 'OUR SERVICES',
        'popup.heading' => 'Is your business visible on ChatGPT?',
        'popup.body' => 'Make it easier for people to discover your business through AI-powered search. Get in touch with our team about ChatGPT business verification.',
        'popup.image' => 'images/wedo-ad.jpeg',
        'popup.image_alt' => 'WeDo Collective AI verification service',
        'popup.badge' => 'WEDO COLLECTIVE',
        'popup.image_heading' => 'Get your business verified on ChatGPT.',
        'popup.cta' => "I'm interested — Get in touch",
        'popup.privacy' => 'Your details will only be used to contact you about this service.',

        // Blog
        'blog.title' => 'Insights & Growth Notes',
        'blog.eyebrow' => 'THE WEDO JOURNAL',
        'blog.description' => 'Performance marketing strategy, search visibility, analytics and growth engineering from the WeDo Collective team.',
        'blog.per_page' => '9',

        // SEO
        'seo.title_suffix' => '— WeDo Collective',
        'seo.default_title' => 'WeDo Collective — Performance Marketing Engineered for Growth',
        'seo.default_description' => 'WeDo Collective engineers performance marketing, brand growth and data-driven acceleration for ambitious businesses.',
        'seo.default_og_image' => 'images/wedo-ad.jpeg',
        'seo.twitter_handle' => '',
        'seo.robots' => "User-agent: *\nAllow: /\n\nSitemap: /sitemap.xml",
        'seo.ga4_id' => '',
        'seo.gtm_id' => '',
        'seo.google_verification' => 'hBoEIRkpISp_exRkhgL1trfOrRp3rYuIgKkpWyIrMe',
        'seo.organization_schema' => '',

        // Cookies
        'cookies.enabled' => '1',
        'cookies.title' => 'Your privacy matters',
        'cookies.body' => 'We use essential cookies to run this website and optional first-party analytics cookies to understand how visitors use it. We never store sensitive personal information.',
        'cookies.accept' => 'Accept analytics',
        'cookies.decline' => 'Essential only',
        'cookies.policy_url' => '/cookie-policy',
        'cookies.reopen_label' => 'Cookie settings',

        // Inquiries
        'contact.notify_email' => env('MAIL_ENQUIRY_TO', 'info@wedocollective.co.za'),
        'contact.notify_name' => 'WeDo Collective',
    ],

    'analytics' => [
        'enabled' => env('WEDO_ANALYTICS_ENABLED', true),
        'require_consent' => env('WEDO_ANALYTICS_REQUIRE_CONSENT', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin setting definitions
    |--------------------------------------------------------------------------
    | Drives the settings screens. Types: text, textarea, number, toggle,
    | image, select.
    */
    'settings' => [
        'general' => [
            'label' => 'General',
            'description' => 'Brand, contact details and footer content.',
            'fields' => [
                ['key' => 'site.name', 'label' => 'Site name', 'type' => 'text'],
                ['key' => 'site.legal_name', 'label' => 'Legal / company name', 'type' => 'text'],
                ['key' => 'site.tagline', 'label' => 'Tagline', 'type' => 'text'],
                ['key' => 'site.description', 'label' => 'Site description', 'type' => 'textarea'],
                ['key' => 'site.email', 'label' => 'Contact email', 'type' => 'text'],
                ['key' => 'site.phone', 'label' => 'Contact phone (display)', 'type' => 'text'],
                ['key' => 'site.phone_link', 'label' => 'Contact phone (dial link)', 'type' => 'text'],
                ['key' => 'site.location', 'label' => 'Location line', 'type' => 'text'],
                ['key' => 'site.copyright', 'label' => 'Copyright line', 'type' => 'text'],
                ['key' => 'site.logo', 'label' => 'Header logo', 'type' => 'image'],
                ['key' => 'site.footer_logo', 'label' => 'Footer logo', 'type' => 'image'],
                ['key' => 'site.favicon', 'label' => 'Favicon', 'type' => 'image'],
                ['key' => 'site.social_facebook', 'label' => 'Facebook URL', 'type' => 'text'],
                ['key' => 'site.social_instagram', 'label' => 'Instagram URL', 'type' => 'text'],
                ['key' => 'site.social_tiktok', 'label' => 'TikTok URL', 'type' => 'text'],
                ['key' => 'site.social_linkedin', 'label' => 'LinkedIn URL', 'type' => 'text'],
                ['key' => 'footer.description', 'label' => 'Footer description', 'type' => 'textarea'],
                ['key' => 'footer.cta_eyebrow', 'label' => 'Footer CTA eyebrow', 'type' => 'text'],
                ['key' => 'footer.cta_heading', 'label' => 'Footer CTA heading', 'type' => 'text'],
                ['key' => 'footer.cta_label', 'label' => 'Footer CTA button label', 'type' => 'text'],
                ['key' => 'footer.cta_url', 'label' => 'Footer CTA link', 'type' => 'text'],
                ['key' => 'contact.notify_email', 'label' => 'Enquiry notification email', 'type' => 'text'],
            ],
        ],
        'homepage' => [
            'label' => 'Homepage',
            'description' => 'Hero, section headings and the copy that shapes the homepage.',
            'fields' => [
                ['key' => 'home.hero_eyebrow', 'label' => 'Hero eyebrow', 'type' => 'text'],
                ['key' => 'home.hero_title', 'label' => 'Hero headline', 'type' => 'textarea'],
                ['key' => 'home.hero_highlight', 'label' => 'Headline word to highlight', 'type' => 'text', 'help' => 'This word is shown in orange. Must match the headline exactly.'],
                ['key' => 'home.hero_subtitle', 'label' => 'Hero paragraph', 'type' => 'textarea'],
                ['key' => 'home.hero_cta_label', 'label' => 'Primary button label', 'type' => 'text'],
                ['key' => 'home.hero_cta_url', 'label' => 'Primary button link', 'type' => 'text'],
                ['key' => 'home.hero_secondary_label', 'label' => 'Secondary link label', 'type' => 'text'],
                ['key' => 'home.hero_secondary_url', 'label' => 'Secondary link URL', 'type' => 'text'],
                ['key' => 'home.hero_footnote', 'label' => 'Hero footnote', 'type' => 'text'],
                ['key' => 'home.services_eyebrow', 'label' => 'Services eyebrow', 'type' => 'text'],
                ['key' => 'home.services_title', 'label' => 'Services heading', 'type' => 'text'],
                ['key' => 'home.services_highlight', 'label' => 'Services highlight', 'type' => 'text'],
                ['key' => 'home.statement_eyebrow', 'label' => 'Statement eyebrow', 'type' => 'text'],
                ['key' => 'home.statement_copy', 'label' => 'Statement copy', 'type' => 'textarea'],
                ['key' => 'home.statement_highlight', 'label' => 'Statement highlighted tail', 'type' => 'text'],
                ['key' => 'home.academy_eyebrow', 'label' => 'Academy eyebrow', 'type' => 'text'],
                ['key' => 'home.academy_title', 'label' => 'Academy heading', 'type' => 'text'],
                ['key' => 'home.academy_highlight', 'label' => 'Academy highlight', 'type' => 'text'],
                ['key' => 'home.academy_lead', 'label' => 'Academy lead', 'type' => 'textarea'],
                ['key' => 'home.academy_body', 'label' => 'Academy paragraph', 'type' => 'textarea'],
                ['key' => 'home.academy_cta_label', 'label' => 'Academy link label', 'type' => 'text'],
                ['key' => 'home.academy_cta_url', 'label' => 'Academy link URL', 'type' => 'text'],
                ['key' => 'home.why_eyebrow', 'label' => 'Why WeDo eyebrow', 'type' => 'text'],
                ['key' => 'home.why_title', 'label' => 'Why WeDo heading', 'type' => 'text'],
                ['key' => 'home.why_highlight', 'label' => 'Why WeDo highlight', 'type' => 'text'],
                ['key' => 'home.why_lead', 'label' => 'Why WeDo intro', 'type' => 'textarea'],
                ['key' => 'home.results_eyebrow', 'label' => 'Results eyebrow', 'type' => 'text'],
                ['key' => 'home.results_title', 'label' => 'Results heading', 'type' => 'text'],
                ['key' => 'home.results_highlight', 'label' => 'Results highlight', 'type' => 'text'],
                ['key' => 'home.results_lead', 'label' => 'Results paragraphs', 'type' => 'textarea', 'help' => 'Separate paragraphs with a blank line.'],
                ['key' => 'home.results_stat', 'label' => 'Statistic', 'type' => 'text'],
                ['key' => 'home.results_stat_label', 'label' => 'Statistic label', 'type' => 'text'],
                ['key' => 'home.results_cta_label', 'label' => 'Results CTA label', 'type' => 'text'],
                ['key' => 'home.results_cta_url', 'label' => 'Results CTA URL', 'type' => 'text'],
                ['key' => 'home.audit_eyebrow', 'label' => 'Audit eyebrow', 'type' => 'text'],
                ['key' => 'home.audit_title', 'label' => 'Audit heading', 'type' => 'text'],
                ['key' => 'home.audit_highlight', 'label' => 'Audit highlight', 'type' => 'text'],
                ['key' => 'home.audit_copy', 'label' => 'Audit paragraph', 'type' => 'textarea'],
                ['key' => 'home.audit_aside', 'label' => 'Audit aside', 'type' => 'text'],
                ['key' => 'home.audit_aside_strong', 'label' => 'Audit aside (bold)', 'type' => 'text'],
            ],
        ],
        'hosting' => [
            'label' => 'Hosting page',
            'description' => 'Content for the web hosting coming-soon page.',
            'fields' => [
                ['key' => 'hosting.eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                ['key' => 'hosting.title', 'label' => 'Heading', 'type' => 'text'],
                ['key' => 'hosting.highlight', 'label' => 'Heading highlight', 'type' => 'text'],
                ['key' => 'hosting.copy', 'label' => 'Intro copy', 'type' => 'textarea'],
                ['key' => 'hosting.note_title', 'label' => 'Note title', 'type' => 'text'],
                ['key' => 'hosting.note_copy', 'label' => 'Note copy', 'type' => 'textarea'],
                ['key' => 'hosting.form_heading', 'label' => 'Form heading', 'type' => 'text'],
                ['key' => 'hosting.form_intro', 'label' => 'Form intro', 'type' => 'textarea'],
                ['key' => 'hosting.form_cta', 'label' => 'Form button label', 'type' => 'text'],
                ['key' => 'hosting.privacy', 'label' => 'Form privacy note', 'type' => 'text'],
            ],
        ],
        'popup' => [
            'label' => 'AI popup',
            'description' => 'The ChatGPT verification lead popup shown on the website.',
            'fields' => [
                ['key' => 'popup.enabled', 'label' => 'Enable popup', 'type' => 'toggle'],
                ['key' => 'popup.delay', 'label' => 'Delay (seconds)', 'type' => 'number'],
                ['key' => 'popup.eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                ['key' => 'popup.heading', 'label' => 'Heading', 'type' => 'text'],
                ['key' => 'popup.body', 'label' => 'Body copy', 'type' => 'textarea'],
                ['key' => 'popup.image', 'label' => 'Promotional image', 'type' => 'image'],
                ['key' => 'popup.image_alt', 'label' => 'Image alt text', 'type' => 'text'],
                ['key' => 'popup.badge', 'label' => 'Image badge', 'type' => 'text'],
                ['key' => 'popup.image_heading', 'label' => 'Image heading', 'type' => 'text'],
                ['key' => 'popup.cta', 'label' => 'Button label', 'type' => 'text'],
                ['key' => 'popup.privacy', 'label' => 'Privacy note', 'type' => 'text'],
            ],
        ],
        'seo' => [
            'label' => 'SEO & tracking',
            'description' => 'Global search defaults and optional third-party tracking IDs.',
            'fields' => [
                ['key' => 'seo.default_title', 'label' => 'Default meta title', 'type' => 'text'],
                ['key' => 'seo.default_description', 'label' => 'Default meta description', 'type' => 'textarea'],
                ['key' => 'seo.default_og_image', 'label' => 'Default social share image', 'type' => 'image'],
                ['key' => 'seo.twitter_handle', 'label' => 'X / Twitter handle', 'type' => 'text'],
                ['key' => 'seo.google_verification', 'label' => 'Google Search Console verification', 'type' => 'text'],
                ['key' => 'seo.ga4_id', 'label' => 'Google Analytics 4 ID (optional)', 'type' => 'text', 'help' => 'Only loaded after cookie consent.'],
                ['key' => 'seo.gtm_id', 'label' => 'Google Tag Manager ID (optional)', 'type' => 'text', 'help' => 'Only loaded after cookie consent.'],
                ['key' => 'blog.title', 'label' => 'Blog index heading', 'type' => 'text'],
                ['key' => 'blog.description', 'label' => 'Blog index description', 'type' => 'textarea'],
                ['key' => 'blog.per_page', 'label' => 'Posts per page', 'type' => 'number'],
            ],
        ],
        'cookies' => [
            'label' => 'Cookies',
            'description' => 'Cookie consent banner and privacy messaging.',
            'fields' => [
                ['key' => 'cookies.enabled', 'label' => 'Show consent banner', 'type' => 'toggle'],
                ['key' => 'cookies.title', 'label' => 'Banner title', 'type' => 'text'],
                ['key' => 'cookies.body', 'label' => 'Banner copy', 'type' => 'textarea'],
                ['key' => 'cookies.accept', 'label' => 'Accept button label', 'type' => 'text'],
                ['key' => 'cookies.decline', 'label' => 'Decline button label', 'type' => 'text'],
                ['key' => 'cookies.policy_url', 'label' => 'Cookie policy URL', 'type' => 'text'],
                ['key' => 'cookies.reopen_label', 'label' => 'Footer reopen label', 'type' => 'text'],
            ],
        ],
    ],
];
