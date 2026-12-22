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
        'site.tagline' => 'Step Up in the Digital Space',
        'site.description' => 'We help businesses get found online and in AI search, set up reliable websites and hosting, and build simple systems that save time and drive sales.',
        'site.email' => 'info@wedocollective.co.za',
        'site.phone' => '062 035 5158',
        'site.phone_link' => '+27620355158',
        'site.website' => 'https://www.wedocollective.co.za',
        'site.website_label' => 'www.wedocollective.co.za',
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
        'home.hero_eyebrow' => 'Uncomplicate-it.',
        'home.hero_title' => 'Step Up in the Digital Space',
        'home.hero_highlight' => 'Step Up',
        'home.hero_subtitle' => 'Let’s Uncomplicate your digital presence and needs. WeDo all the heavy tech stuff.',
        'home.hero_brand_line' => 'WeDo — Creative Collective of specialized digital experts.',
        'home.hero_intro' => 'We help businesses get found online and in AI search, set up reliable websites and hosting, and build simple systems that save time and drive sales.',
        'home.hero_cta_label' => 'Explore Our Services',
        'home.hero_cta_url' => '/services',
        'home.hero_secondary_label' => 'Request a free AUDIT',
        'home.hero_secondary_url' => '#audit',
        'home.hero_bar_items' => ['WeDo this', 'Let US Explain..', 'Why YOU need this...'],

        // Homepage – about
        'home.about_eyebrow' => 'Who We Are',
        'home.about_title' => 'WeDo — Creative Collective of Specialized Digital Experts',
        'home.about_body' => 'Most digital agencies bury business owners in confusing jargon, complicated reports, and disconnected tools. We take the opposite approach: Uncomplicate-it.

We combine clean, standout design with practical marketing, AI search visibility, reliable website hosting, and custom business systems. Whether you need more customers finding you online or simpler tools to run your daily operations, we handle all the heavy tech stuff so you can focus on running your business.',

        // Homepage – services
        'home.services_eyebrow' => 'What WeDo',
        'home.services_title' => 'Our Services',
        'home.services_highlight' => 'Services',

        // Homepage – why
        'home.why_eyebrow' => 'Why Us',
        'home.why_title' => 'Why Us',
        'home.why_highlight' => 'Us',
        'home.why_lead' => '',
        'home.why_cards' => [
            [
                'title' => 'Plain English, Zero Jargon',
                'description' => 'We translate complex tech and AI into clear business steps you actually understand—no confusing buzzwords.',
            ],
            [
                'title' => 'Everything Under One Roof',
                'description' => 'From your domain, hosting, and website to AI visibility and custom software, you deal with one accountable team.',
            ],
            [
                'title' => 'Built Around Real Enquiries & Sales',
                'description' => 'We focus on practical improvements that bring in leads, save admin hours, and grow your bottom line.',
            ],
            [
                'title' => 'Design Meets Practical Tech',
                'description' => 'You get standout creative design backed by reliable technical systems that work smoothly behind the scenes.',
            ],
        ],

        // Homepage – audit section
        'home.audit_eyebrow' => 'DIGITAL & WEBSITE HEALTH CHECKUPS',
        'home.audit_title' => 'Request a free AUDIT',
        'home.audit_highlight' => 'free AUDIT',
        'home.audit_copy' => 'A practical, plain-English health check of your website, Google presence, and AI visibility—showing how you compare to competitors, what’s broken or slow, and what needs urgent attention first.',
        'home.audit_aside' => 'Clarity before commitment.',
        'home.audit_aside_strong' => "Let’s find your next growth lever.",

        // Footer
        'footer.description' => 'We help businesses get found online and in AI search, set up reliable websites and hosting, and build simple systems that save time and drive sales.',
        'footer.cta_eyebrow' => 'Uncomplicate-it.',
        'footer.cta_heading' => 'Step Up in the Digital Space',
        'footer.cta_label' => 'Contact Us',
        'footer.cta_url' => 'mailto:info@wedocollective.co.za',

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

        // Promotions & Offers
        'offers.eyebrow' => 'THE WEDO OFFERS BOARD',
        'offers.title' => 'Promotions & Offers',
        'offers.description' => 'Current promotions, seasonal packages and exclusive offers from the WeDo Collective team. Explore what is available and enquire directly about the offer that fits your business.',
        'offers.per_page' => '9',

        // Questions & Answers
        'qa.eyebrow' => 'CLEAR ANSWERS, NO JARGON',
        'qa.title' => 'Questions & Answers',
        'qa.description' => 'Straightforward answers to the questions business owners ask most about websites, hosting, AI search visibility, content and digital growth. Search by topic or browse by category.',
        'qa.per_page' => '20',

        // SEO
        'seo.title_suffix' => '— WeDo Collective',
        'seo.default_title' => 'WeDo Collective — Step Up in the Digital Space',
        'seo.default_description' => 'We help businesses get found online and in AI search, set up reliable websites and hosting, and build simple systems that save time and drive sales.',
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

    /*
    |--------------------------------------------------------------------------
    | Management-approved website content
    |--------------------------------------------------------------------------
    | The services page and homepage service overview are rendered from this
    | single source so the three-part Uncomplicate-it structure stays exact.
    */
    'services' => [
        [
            'slug' => 'ai-search-chatgpt-business-profile',
            'name' => 'AI Search & ChatGPT Business Profile',
            'we_do' => 'GEO (Generative Engine Optimization), AEO (Answer Engine Optimization) & AI Business Profile Activations',
            'explain' => 'We structure your online business information, website content, and verified business profiles (including preparing your required verification documents) so AI tools like ChatGPT, Google AI Overviews, and Perplexity understand exactly who you are and what you sell.',
            'why' => "Customers aren't just scrolling through blue links anymore—they ask AI who to hire or buy from. If AI doesn't recognize or trust your business data, it recommends your competitors instead.",
            'glyph' => 'search',
        ],
        [
            'slug' => 'digital-website-health-checkups',
            'name' => 'Digital & Website Health Checkups',
            'we_do' => 'Comprehensive Digital Audits, Website Health Checks & Competitor Benchmarking',
            'explain' => 'A practical, plain-English health check of your website, Google presence, and AI visibility—showing how you compare to competitors, what’s broken or slow, and what needs urgent attention first.',
            'why' => "You can't fix leaks you can't see. Instead of wasting money guessing what to market next, you get a clear priority list of what is costing you enquiries right now.",
            'glyph' => 'pulse',
        ],
        [
            'slug' => 'domain-secure-hosting-turnkey-launch',
            'name' => 'Domain, Secure Hosting & Turnkey Launch',
            'we_do' => 'Domain Registration, SSL Security Protocols, Secure Hosting & End-to-End Infrastructure',
            'explain' => 'We handle the entire technical setup from start to finish—registering your web address, locking down security certificates, hosting your site on fast servers, and connecting all your business tools into one fully functional system.',
            'why' => 'Disconnected domains, expired security certificates, and slow hosting break trust and lose sales. Having one team manage everything from domain to live launch means nothing falls through the cracks.',
            'glyph' => 'server',
        ],
        [
            'slug' => 'website-design-care-public-relations',
            'name' => 'Website Design, Care & Public Relations',
            'we_do' => 'Conversion-Focused Website Design, Ongoing Maintenance & Digital Public Relations (PR)',
            'explain' => "We design clean, modern websites that turn visitors into enquiries, keep them updated and secure every month, and build your brand's credibility across trusted online publications and channels.",
            'why' => 'People judge your credibility within seconds of landing on your site. An outdated, clunky, or unmaintained website sends buyers straight to a competitor who looks more trustworthy.',
            'glyph' => 'browser',
        ],
        [
            'slug' => 'google-search-high-intent-content',
            'name' => 'Google Search & High-Intent Content',
            'we_do' => 'SEO (Search Engine Optimization), Google Visibility & Blogs for SEO | AEO | GEO',
            'explain' => 'We write helpful, structured articles and optimize your website pages so both Google and AI search tools match your business to the exact questions your customers are typing in.',
            'why' => 'Paid ads stop bringing leads the second you pause your budget. Strong search content works 24/7 to bring ready-to-buy customers straight to your door without paying for every single click.',
            'glyph' => 'content',
        ],
        [
            'slug' => 'custom-software-business-automation',
            'name' => 'Custom Software & Business Automation',
            'we_do' => 'Software Development, Business Automations, CRM, Inventory Management, Sales & Distribution Systems, Field Operations Apps & Retailer Ordering Platforms',
            'explain' => 'We replace messy spreadsheets, manual follow-ups, and scattered admin with simple, tailored systems—connecting your customer leads (CRM), stock tracking, sales teams, field reps, and retailer ordering portals in one place.',
            'why' => 'Marketing brings leads in, but manual admin slows growth down. Automating repetitive tasks saves hours every week, prevents costly human errors, and lets your business scale without hiring extra admin staff.',
            'glyph' => 'code',
        ],
        [
            'slug' => 'live-dashboards-integration-tech-support',
            'name' => 'Live Dashboards, Integration & Ongoing Tech Support',
            'we_do' => 'Business Intelligence (BI) Dashboards, Software Integration, Maintenance & Ongoing Technical Support',
            'explain' => 'We connect your existing software tools so they talk to each other automatically, display your real sales and performance numbers on one simple screen, and stay on standby to maintain and fix issues whenever they pop up.',
            'why' => "You shouldn't have to dig through five different spreadsheets to know if you're making money—or panic when a system goes down. You get clear numbers to make fast decisions and a dedicated tech partner who has your back.",
            'glyph' => 'dashboard',
        ],
    ],

    'team' => [
        ['name' => 'Levi', 'role' => 'Creative Director (Management)'],
        ['name' => 'Hazel', 'role' => 'Business Development'],
        ['name' => 'Penniel', 'role' => 'Web & App Development'],
        ['name' => 'Robin', 'role' => 'Brand Designer'],
        ['name' => 'Sam', 'role' => 'Content Lead'],
        ['name' => 'Nova', 'role' => 'Citation Researcher'],
        ['name' => 'Zintle', 'role' => 'Accounts'],
        ['name' => 'Tebogo', 'role' => 'FAQ Lead'],
        ['name' => 'Thembi', 'role' => 'Course Administrator'],
        ['name' => 'Zola & Casey', 'role' => 'Support'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Navigation defaults
    |--------------------------------------------------------------------------
    | Seeded into the navigation table. Anchor links resolve against the
    | homepage; absolute paths are used for standalone pages.
    */
    'navigation' => [
        'header' => [
            ['Home', '#home'],
            ['Web Hosting', 'https://hosting.wedocollective.co.ls'],
            ['Services', '/services'],
            ['Academy', 'https://wix.app/mobile.apps/EZIBG1h?ref=2_cl'],
            ['About', '#about'],
            ['Why Us', '#why-us'],
            ['Team', '#team'],
            ['Offers', '/offers'],
            ['Articles', '/articles'],
            ['Contact', '#contact'],
        ],
        'footer_services' => [
            ['AI Search & ChatGPT Business Profile', '/services#service-ai-search-chatgpt-business-profile'],
            ['Digital & Website Health Checkups', '/services#service-digital-website-health-checkups'],
            ['Domain, Secure Hosting & Turnkey Launch', '/services#service-domain-secure-hosting-turnkey-launch'],
            ['Website Design, Care & Public Relations', '/services#service-website-design-care-public-relations'],
            ['Google Search & High-Intent Content', '/services#service-google-search-high-intent-content'],
            ['Custom Software & Business Automation', '/services#service-custom-software-business-automation'],
            ['Live Dashboards, Integration & Ongoing Tech Support', '/services#service-live-dashboards-integration-tech-support'],
        ],
        'footer_company' => [
            ['About Us', '#about'],
            ['Why Us', '#why-us'],
            ['Team', '#team'],
            ['Articles', '/articles'],
            ['Q&A', '/questions'],
            ['Contact', '#contact'],
            ['Privacy Policy', '/privacy-policy'],
            ['Terms & Conditions', '/terms-and-conditions'],
        ],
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
                ['key' => 'site.website', 'label' => 'Website URL', 'type' => 'text'],
                ['key' => 'site.website_label', 'label' => 'Website display text', 'type' => 'text'],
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
                ['key' => 'home.hero_brand_line', 'label' => 'Brand positioning line', 'type' => 'text'],
                ['key' => 'home.hero_intro', 'label' => 'Supporting intro copy', 'type' => 'textarea'],
                ['key' => 'home.hero_cta_label', 'label' => 'Primary button label', 'type' => 'text'],
                ['key' => 'home.hero_cta_url', 'label' => 'Primary button link', 'type' => 'text'],
                ['key' => 'home.hero_secondary_label', 'label' => 'Secondary link label', 'type' => 'text'],
                ['key' => 'home.hero_secondary_url', 'label' => 'Secondary link URL', 'type' => 'text'],
                ['key' => 'home.about_eyebrow', 'label' => 'About eyebrow', 'type' => 'text'],
                ['key' => 'home.about_title', 'label' => 'About heading', 'type' => 'text'],
                ['key' => 'home.about_body', 'label' => 'About paragraphs', 'type' => 'textarea', 'help' => 'Separate paragraphs with a blank line.'],
                ['key' => 'home.services_eyebrow', 'label' => 'Services eyebrow', 'type' => 'text'],
                ['key' => 'home.services_title', 'label' => 'Services heading', 'type' => 'text'],
                ['key' => 'home.services_highlight', 'label' => 'Services highlight', 'type' => 'text'],
                ['key' => 'home.why_eyebrow', 'label' => 'Why Us eyebrow', 'type' => 'text'],
                ['key' => 'home.why_title', 'label' => 'Why Us heading', 'type' => 'text'],
                ['key' => 'home.why_highlight', 'label' => 'Why Us highlight', 'type' => 'text'],
                ['key' => 'home.why_lead', 'label' => 'Why Us intro', 'type' => 'textarea'],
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
        'offers' => [
            'label' => 'Offers page',
            'description' => 'Heading, intro copy and pagination for the public Promotions & Offers page.',
            'fields' => [
                ['key' => 'offers.eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                ['key' => 'offers.title', 'label' => 'Page heading', 'type' => 'text'],
                ['key' => 'offers.description', 'label' => 'Intro copy', 'type' => 'textarea'],
                ['key' => 'offers.per_page', 'label' => 'Offers per page', 'type' => 'number'],
            ],
        ],
        'qa' => [
            'label' => 'Q&A page',
            'description' => 'Heading, intro copy and pagination for the public Questions & Answers page.',
            'fields' => [
                ['key' => 'qa.eyebrow', 'label' => 'Eyebrow', 'type' => 'text'],
                ['key' => 'qa.title', 'label' => 'Page heading', 'type' => 'text'],
                ['key' => 'qa.description', 'label' => 'Intro copy', 'type' => 'textarea'],
                ['key' => 'qa.per_page', 'label' => 'Questions per page', 'type' => 'number'],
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
