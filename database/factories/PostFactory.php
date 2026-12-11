<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(7);

        return [
            'author_id' => User::factory(),
            'category_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'excerpt' => fake()->sentence(18),
            'body' => "## Introduction\n\n".fake()->paragraph(5)."\n\n## What matters\n\n".fake()->paragraph(5)."\n\n- ".fake()->sentence(8)."\n- ".fake()->sentence(8)."\n\n## Next steps\n\n".fake()->paragraph(4),
            'featured_image' => null,
            'image_alt' => null,
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(fake()->numberBetween(1, 60)),
            'meta_title' => null,
            'meta_description' => null,
            'og_title' => null,
            'og_description' => null,
            'og_image' => null,
            'canonical_url' => null,
            'robots' => 'index,follow',
            'schema_type' => 'BlogPosting',
            'is_featured' => false,
            'show_in_sitemap' => true,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);
    }

    public function scheduled(?string $publishedAt = null): static
    {
        return $this->state(fn () => [
            'status' => Post::STATUS_SCHEDULED,
            'published_at' => $publishedAt ? now()->parse($publishedAt) : now()->addDays(3),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
