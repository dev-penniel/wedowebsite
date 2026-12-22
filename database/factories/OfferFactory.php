<?php

namespace Database\Factories;

use App\Models\Offer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Offer>
 */
class OfferFactory extends Factory
{
    protected $model = Offer::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'offer_category_id' => null,
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(5)),
            'short_description' => fake()->sentence(16),
            'body' => '<h2>What this offer includes</h2><p>'.fake()->paragraph(4).'</p><h3>Who it is for</h3><p>'.fake()->paragraph(3).'</p>',
            'terms_conditions' => '<p>'.fake()->sentence(18).'</p>',
            'featured_image' => null,
            'featured_image_alt' => null,
            'banner_image' => null,
            'banner_image_alt' => null,
            'supporting_image' => null,
            'supporting_image_alt' => null,
            'promo_banner_enabled' => false,
            'promo_banner_desktop' => null,
            'promo_banner_desktop_alt' => null,
            'promo_banner_mobile' => null,
            'promo_banner_mobile_alt' => null,
            'is_published' => true,
            'published_at' => now()->subDay(),
            'starts_at' => now()->subDay(),
            'expires_at' => now()->addMonth(),
            'meta_title' => null,
            'meta_description' => null,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => null,
        ]);
    }

    public function unpublished(): static
    {
        return $this->state(fn () => [
            'is_published' => false,
            'published_at' => now()->subWeek(),
        ]);
    }

    public function scheduled(?string $startsAt = null): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->subDay(),
            'starts_at' => $startsAt ? \Illuminate\Support\Carbon::parse($startsAt) : now()->addWeek(),
            'expires_at' => now()->addMonth(),
        ]);
    }

    public function expired(?string $expiresAt = null): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->subMonths(2),
            'starts_at' => now()->subMonths(2),
            'expires_at' => $expiresAt ? \Illuminate\Support\Carbon::parse($expiresAt) : now()->subDay(),
        ]);
    }

    public function withoutDates(): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->subDay(),
            'starts_at' => null,
            'expires_at' => null,
        ]);
    }
}
