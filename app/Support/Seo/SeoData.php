<?php

namespace App\Support\Seo;

class SeoData
{
    public string $title;

    public ?string $description;

    public string $canonical;

    public string $robots;

    public ?string $ogTitle;

    public ?string $ogDescription;

    public ?string $ogImage;

    public string $ogType;

    public ?string $imageAlt;

    public ?string $publishedAt = null;

    public ?string $modifiedAt = null;

    public array $schema = [];

    public function __construct(?string $title = null, ?string $description = null, ?string $canonical = null)
    {
        $this->title = $title ?: (string) setting('seo.default_title');
        $this->description = $description ?: setting('seo.default_description');
        $this->canonical = $canonical ?: url()->current();
        $this->robots = 'index,follow';
        $this->ogTitle = $this->title;
        $this->ogDescription = $this->description;
        $this->ogImage = (string) setting('seo.default_og_image');
        $this->ogType = 'website';
        $this->imageAlt = setting('site.name');
    }

    public static function forHome(): static
    {
        $seo = new static(
            setting('seo.default_title'),
            setting('seo.default_description'),
            route('home')
        );

        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => setting('site.name'),
                'legalName' => setting('site.legal_name'),
                'url' => route('home'),
                'logo' => media_url(setting('site.logo')),
                'description' => setting('site.description'),
                'email' => setting('site.email'),
                'telephone' => setting('site.phone'),
                'areaServed' => 'Worldwide',
                'sameAs' => array_values(array_filter([
                    setting('site.social_facebook'),
                    setting('site.social_instagram'),
                    setting('site.social_tiktok'),
                    setting('site.social_linkedin'),
                ])),
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'WebSite',
                '@id' => route('home').'#website',
                'url' => route('home'),
                'name' => setting('site.name'),
                'description' => setting('site.description'),
                'publisher' => ['@id' => route('home').'#organization'],
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => route('blog.index').'?q={search_term_string}',
                    'query-input' => 'required name=search_term_string',
                ],
            ],
            [
                '@context' => 'https://schema.org',
                '@type' => 'ProfessionalService',
                'name' => setting('site.name'),
                'url' => route('home'),
                'image' => media_url(setting('seo.default_og_image')),
                'description' => setting('site.description'),
                'email' => setting('site.email'),
                'telephone' => setting('site.phone'),
                'priceRange' => 'Custom',
            ],
        ];

        return $seo;
    }

    public static function forServices(): static
    {
        $services = config('wedo.services', []);

        $seo = new static(
            'Our Services '.setting('seo.title_suffix'),
            setting('seo.default_description'),
            route('services')
        );
        $seo->ogType = 'website';
        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => 'Our Services',
                'description' => $seo->description,
                'url' => $seo->canonical,
                'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
                'hasPart' => collect($services)->map(fn (array $service) => [
                    '@type' => 'Service',
                    'name' => $service['name'],
                    'description' => $service['explain'],
                    'url' => route('services').'#service-'.$service['slug'],
                    'provider' => ['@type' => 'Organization', 'name' => setting('site.name')],
                ])->all(),
            ],
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Our Services', 'url' => route('services')],
            ]),
        ];

        return $seo;
    }

    public static function forPage(\App\Models\Page $page): static
    {
        $seo = new static(
            $page->meta_title ?: $page->title.' '.setting('seo.title_suffix'),
            $page->meta_description ?: $page->excerptFallback(),
            $page->canonical_url ?: url()->current()
        );

        $seo->robots = $page->robots ?: 'index,follow';
        $seo->ogTitle = $page->og_title ?: $seo->title;
        $seo->ogDescription = $page->og_description ?: $page->meta_description;
        $seo->ogImage = $page->og_image ?: $seo->ogImage;
        $seo->ogType = 'website';
        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => $page->schema_type ?: 'WebPage',
                'name' => $page->title,
                'url' => url()->current(),
                'description' => $seo->description,
                'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
            ],
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => $page->title, 'url' => url()->current()],
            ]),
        ];

        return $seo;
    }

    public static function forPost(\App\Models\Post $post): static
    {
        $seo = new static(
            $post->meta_title ?: $post->title.' '.setting('seo.title_suffix'),
            $post->meta_description ?: $post->excerptText(),
            $post->canonical_url ?: $post->url()
        );

        $seo->robots = $post->robots ?: 'index,follow';
        $seo->ogTitle = $post->og_title ?: $post->title;
        $seo->ogDescription = $post->og_description ?: $seo->description;
        $seo->ogImage = $post->ogImageUrl();
        $seo->ogType = 'article';
        $seo->imageAlt = $post->image_alt ?: $post->title;
        $seo->publishedAt = $post->published_at?->toIso8601String();
        $seo->modifiedAt = $post->updated_at?->toIso8601String();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $post->schema_type ?: 'BlogPosting',
            'headline' => $post->title,
            'description' => $seo->description,
            'image' => array_values(array_filter([$post->featuredImageUrl()])),
            'datePublished' => $post->published_at?->toIso8601String(),
            'dateModified' => $post->updated_at?->toIso8601String(),
            'author' => [
                '@type' => 'Person',
                'name' => $post->author?->name,
                'url' => $post->author ? route('blog.author', $post->author->slug) : null,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => setting('site.name'),
                'logo' => ['@type' => 'ImageObject', 'url' => media_url(setting('site.logo'))],
            ],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $post->url()],
            'articleSection' => $post->category?->name,
            'keywords' => $post->tags->pluck('name')->implode(', '),
            'wordCount' => str_word_count(strip_tags($post->body)),
        ];

        $seo->schema = [
            array_filter($schema, fn ($value) => $value !== null),
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Journal', 'url' => route('blog.index')],
                ['name' => $post->title, 'url' => $post->url()],
            ]),
        ];

        return $seo;
    }

    public static function forOffersIndex(?string $search = null): static
    {
        $heading = setting('offers.title', 'Promotions & Offers');
        $description = setting('offers.description', setting('seo.default_description'));
        $title = filled($search)
            ? 'Search: '.$search.' '.setting('seo.title_suffix')
            : $heading.' '.setting('seo.title_suffix');

        $seo = new static($title, $description, route('offers.index'));
        $seo->ogType = 'website';
        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $heading,
                'description' => $description,
                'url' => route('offers.index'),
                'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
            ],
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => $heading, 'url' => route('offers.index')],
            ]),
        ];

        return $seo;
    }

    public static function forOffer(\App\Models\Offer $offer): static
    {
        $seo = new static(
            $offer->meta_title ?: $offer->title.' '.setting('seo.title_suffix'),
            $offer->meta_description ?: $offer->excerptText(),
            $offer->url()
        );

        $seo->ogTitle = $offer->meta_title ?: $offer->title;
        $seo->ogDescription = $offer->meta_description ?: $offer->excerptText();
        $seo->ogImage = $offer->ogImageUrl();
        $seo->ogType = 'website';
        $seo->imageAlt = $offer->banner_image_alt ?: $offer->featured_image_alt ?: $offer->title;

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Offer',
            'name' => $offer->title,
            'description' => $seo->description,
            'url' => $offer->url(),
            'image' => array_values(array_filter([$offer->bannerImageUrl(), $offer->featuredImageUrl()])),
            'validFrom' => $offer->starts_at?->toIso8601String(),
            'validThrough' => $offer->expires_at?->toIso8601String(),
            'seller' => [
                '@type' => 'Organization',
                'name' => setting('site.name'),
                'url' => route('home'),
            ],
        ];

        $seo->schema = [
            array_filter($schema, fn ($value) => $value !== null && $value !== []),
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => setting('offers.title', 'Promotions & Offers'), 'url' => route('offers.index')],
                ['name' => $offer->title, 'url' => $offer->url()],
            ]),
        ];

        return $seo;
    }

    public static function forQaIndex(?string $search = null, ?\App\Models\QaCategory $category = null, iterable $questions = []): static
    {
        $heading = $category?->name ?? setting('qa.title', 'Questions & Answers');
        $description = $category?->description ?: setting('qa.description', setting('seo.default_description'));
        $canonical = $category ? $category->url() : route('qa.index');
        $title = filled($search)
            ? 'Search: '.$search.' '.setting('seo.title_suffix')
            : $heading.' '.setting('seo.title_suffix');

        $seo = new static($title, $description, $canonical);
        $seo->ogType = 'website';

        $collection = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $heading,
            'description' => $description,
            'url' => $canonical,
            'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
        ];

        $items = collect($questions)->values()->map(fn (\App\Models\Question $question, int $index) => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'url' => $question->url(),
            'name' => $question->question,
        ])->all();

        if ($items !== []) {
            $collection['mainEntity'] = [
                '@type' => 'ItemList',
                'numberOfItems' => count($items),
                'itemListElement' => $items,
            ];
        }

        $crumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => setting('qa.title', 'Questions & Answers'), 'url' => route('qa.index')],
        ];

        if ($category) {
            $crumbs[] = ['name' => $category->name, 'url' => $category->url()];
        }

        $seo->schema = [
            $collection,
            $seo->breadcrumb($crumbs),
        ];

        return $seo;
    }

    public static function forQuestion(\App\Models\Question $question): static
    {
        $url = $question->url();
        $organization = [
            '@type' => 'Organization',
            'name' => setting('site.name'),
            'url' => route('home'),
        ];

        $seo = new static(
            $question->meta_title ?: $question->question.' '.setting('seo.title_suffix'),
            $question->meta_description ?: $question->excerptText(),
            $url
        );

        $seo->ogTitle = $question->meta_title ?: $question->question;
        $seo->ogDescription = $question->meta_description ?: $question->excerptText();
        $seo->ogType = 'article';
        $seo->publishedAt = ($question->published_at ?? $question->created_at)?->toIso8601String();
        $seo->modifiedAt = $question->updated_at?->toIso8601String();

        $answer = [
            '@type' => 'Answer',
            '@id' => $url.'#answer',
            'text' => $question->answerText(),
            'url' => $url.'#answer',
            'dateCreated' => ($question->published_at ?? $question->created_at)?->toIso8601String(),
            'dateModified' => $question->updated_at?->toIso8601String(),
            'author' => $organization,
        ];

        $questionSchema = array_filter([
            '@type' => 'Question',
            '@id' => $url.'#question',
            'name' => $question->question,
            'text' => $question->question,
            'url' => $url,
            'dateCreated' => ($question->published_at ?? $question->created_at)?->toIso8601String(),
            'dateModified' => $question->updated_at?->toIso8601String(),
            'author' => $organization,
            'answerCount' => 1,
            'acceptedAnswer' => $answer,
            'keywords' => $question->category?->name,
        ], fn ($value) => $value !== null && $value !== [] && $value !== '');

        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'QAPage',
                '@id' => $url.'#qapage',
                'name' => $question->question,
                'description' => $seo->description,
                'url' => $url,
                'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
                'mainEntity' => $questionSchema,
            ],
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => setting('qa.title', 'Questions & Answers'), 'url' => route('qa.index')],
                ...($question->category ? [['name' => $question->category->name, 'url' => $question->category->url()]] : []),
                ['name' => $question->question, 'url' => $url],
            ]),
        ];

        return $seo;
    }

    public static function forArchive(string $title, ?string $description, ?string $canonical = null): static
    {
        $seo = new static($title, $description, $canonical ?: url()->current());
        $seo->ogType = 'website';
        $seo->schema = [
            [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => $title,
                'description' => $description,
                'url' => $seo->canonical,
                'isPartOf' => ['@type' => 'WebSite', 'name' => setting('site.name'), 'url' => route('home')],
            ],
            $seo->breadcrumb([
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Journal', 'url' => route('blog.index')],
                ['name' => $title, 'url' => $seo->canonical],
            ]),
        ];

        return $seo;
    }

    public function breadcrumb(array $items): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($items)->values()->map(fn ($item, $index) => [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ])->all(),
        ];
    }

    public function schemaJson(): string
    {
        $payload = count($this->schema) === 1 ? $this->schema[0] : [
            '@context' => 'https://schema.org',
            '@graph' => $this->schema,
        ];

        return json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
