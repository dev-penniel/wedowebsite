<?php

namespace Database\Factories;

use App\Models\Page;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Page>
 */
class PageFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'subtitle' => fake()->sentence(12),
            'body' => "## Overview\n\n".fake()->paragraph(5)."\n\n## Details\n\n".fake()->paragraph(5),
            'template' => 'default',
            'meta_title' => $title.' — WeDo Collective',
            'meta_description' => fake()->sentence(16),
            'og_title' => null,
            'og_description' => null,
            'og_image' => null,
            'canonical_url' => null,
            'robots' => 'index,follow',
            'schema_type' => 'WebPage',
            'is_published' => true,
            'is_home' => false,
            'show_in_sitemap' => true,
            'sort_order' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => ['is_published' => false]);
    }
}
