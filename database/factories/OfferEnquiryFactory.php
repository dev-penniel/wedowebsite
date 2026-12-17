<?php

namespace Database\Factories;

use App\Models\Offer;
use App\Models\OfferEnquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OfferEnquiry>
 */
class OfferEnquiryFactory extends Factory
{
    protected $model = OfferEnquiry::class;

    public function definition(): array
    {
        return [
            'offer_id' => Offer::factory(),
            'status' => OfferEnquiry::STATUS_NEW,
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => fake()->safeEmail(),
            'phone' => '082'.fake()->numerify('#######'),
            'message' => fake()->sentence(14),
            'admin_notes' => null,
            'source' => 'offer-enquiry',
            'page_url' => null,
            'ip_hash' => null,
            'user_agent' => null,
            'read_at' => null,
        ];
    }

    public function status(string $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }
}
