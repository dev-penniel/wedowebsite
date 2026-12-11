<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'subtitle' => 'How WeDo Collective collects, uses and protects your information.',
                'template' => 'legal',
                'sort_order' => 10,
                'meta_title' => 'Privacy Policy — WeDo Collective',
                'meta_description' => 'How WeDo Collective collects, uses, stores and protects personal information submitted through our website.',
                'body' => <<<'MD'
## The short version

We collect only what we need to respond to your enquiry, improve the website and measure the performance of our own content. We do not sell personal information, and we do not build advertising profiles from your visit.

## Information you give us

When you submit a growth audit, hosting interest form or popup enquiry, we collect the details you choose to provide. That usually includes your name, email address, phone number, company, website and the goals or challenges you describe.

We use this information to reply to your enquiry, prepare recommendations and keep a record of our conversation. Enquiries are stored in our own systems and are available only to authorised team members.

## Information collected automatically

We record limited technical information when you visit the site: the pages you view, how long you stay, the site that referred you, your device type, browser, operating system and, where our hosting provider supplies it, your country.

We do not store raw IP addresses in our analytics database. Where an IP address is needed for rate limiting or spam prevention, it is hashed with an application secret before storage. Analytics identifiers are random and cannot be used to identify you personally.

## Cookies and consent

Essential cookies keep the site secure and remember your session. Optional analytics cookies are switched on only after you choose “Accept analytics” in the cookie banner.

You can change your mind at any time by opening **Cookie Settings** in the footer. Declining analytics cookies does not restrict any part of the website.

## Third-party services

We use trusted service providers for hosting, email delivery and — if configured by the site owner — Google Analytics 4 or Google Tag Manager. These providers process data on our instructions and under their own security and privacy commitments.

We do not share your enquiry details with advertisers or data brokers.

## How long we keep information

Enquiry records are retained for as long as needed to serve the relationship and to meet legal or accounting obligations. Analytics data is aggregated and retained for reporting purposes; individual visitor identifiers can be removed on request.

## Your rights

Under applicable data protection law, including the Protection of Personal Information Act (POPIA) in South Africa, you may ask us to access, correct or delete the personal information we hold about you, or to stop using it for a particular purpose.

Email **info@wedocollective.co.za** with your request and we will respond within a reasonable period.

## Security

We apply industry-standard safeguards, including encrypted transport, access controls, audit-friendly logging and least-privilege administration. No system is perfectly secure, but we work to keep your information safe and to respond quickly if something goes wrong.

## Contact

WeDo Creative Agency is responsible for the processing described here. Questions can be sent to **info@wedocollective.co.za**.
MD,
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-and-conditions',
                'subtitle' => 'The terms that apply when you use the WeDo Collective website.',
                'template' => 'legal',
                'sort_order' => 20,
                'meta_title' => 'Terms & Conditions — WeDo Collective',
                'meta_description' => 'The terms governing use of the WeDo Collective website, content and enquiry forms.',
                'body' => <<<'MD'
## Agreement

By using this website you agree to these terms. If you do not agree, please stop using the site. We may update the terms from time to time and will publish the current version on this page.

## Using the website

You may browse the site, read our journal and submit enquiries for legitimate business purposes. You may not attempt to gain unauthorised access to the administration area, interfere with the site’s availability, scrape content at scale or use the site to send unlawful, misleading or abusive material.

## Our content

All text, design, imagery, code and brand assets on this website are owned by WeDo Creative Agency or used with permission. You may link to our pages and quote short excerpts with attribution, but you may not reproduce substantial portions for commercial use without written consent.

## Enquiries and proposals

Submitting an enquiry does not create a contract. Any engagement begins only when both parties sign a written agreement or accept a written proposal that sets out scope, fees, timelines and responsibilities.

Estimates, examples and performance figures on the site are illustrative. Results depend on your market, offer, budget and execution, and are never guaranteed.

## Hosting service

The hosting page describes a service that is being prepared. Registering interest does not reserve capacity, create a billing relationship or guarantee a launch date. We will confirm availability and terms directly before any service starts.

## Third-party links

Where we link to other websites, we do so for convenience. We are not responsible for their content, availability or privacy practices.

## Limitation of liability

To the extent permitted by law, WeDo Creative Agency is not liable for indirect or consequential loss arising from use of this website. Nothing in these terms limits liability that cannot lawfully be excluded.

## Governing law

These terms are governed by the laws of the Republic of South Africa. Disputes will be handled by the competent courts of South Africa, unless another forum is required by applicable consumer law.

## Contact

Questions about these terms: **info@wedocollective.co.za**.
MD,
            ],
            [
                'title' => 'Cookie Policy',
                'slug' => 'cookie-policy',
                'subtitle' => 'What cookies we use, why we use them and how to change your choice.',
                'template' => 'legal',
                'sort_order' => 30,
                'meta_title' => 'Cookie Policy — WeDo Collective',
                'meta_description' => 'A plain-language guide to the essential and optional analytics cookies used on the WeDo Collective website.',
                'body' => <<<'MD'
## What cookies are

Cookies are small text files stored by your browser. They help a website remember a choice, keep a session secure or understand which pages are useful. Similar technologies, such as local storage, work in much the same way.

## Essential cookies

These are required for the website to function safely:

- **Session cookie** — keeps your visit secure and protects forms from cross-site request forgery.
- **Consent preference** — remembers whether you accepted or declined optional analytics.

Essential cookies do not track you across other websites and cannot be switched off through the banner.

## Optional analytics cookies

When you choose **Accept analytics**, we set first-party cookies that let us count visitors and sessions and measure how pages perform:

- **wedo_vid** — a random visitor identifier, valid for up to one year.
- **wedo_sid** — a random session identifier, valid for 30 minutes of inactivity.

The data is stored in our own database. We record page paths, referrers, device type, browser, operating system and country, but not your name, email address or raw IP address. This helps us improve the journal, service pages and enquiry flow.

If Google Analytics 4 or Google Tag Manager IDs are configured by the site owner, those scripts load only after consent and may set their own cookies under Google’s policies.

## Changing your choice

Open **Cookie Settings** in the footer at any time. Selecting **Essential only** removes the analytics choice and stops new optional measurement; existing aggregate records remain in our reporting.

You can also clear cookies in your browser settings. Blocking all cookies may affect how forms and navigation behave.

## More information

Read our [Privacy Policy](/privacy-policy) for the full picture of how information is handled, or email **info@wedocollective.co.za** with a question.
MD,
            ],
        ];

        foreach ($pages as $page) {
            Page::updateOrCreate(
                ['slug' => $page['slug']],
                $page + [
                    'robots' => 'index,follow',
                    'schema_type' => 'WebPage',
                    'is_published' => true,
                    'is_home' => false,
                    'show_in_sitemap' => true,
                ]
            );
        }
    }
}
