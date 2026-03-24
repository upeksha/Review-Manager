<?php

namespace Database\Factories;

use App\Models\Campaign;
use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Campaign>
 */
class CampaignFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'business_id' => Business::factory(),
            'type' => 'review_request',
            'name' => fake()->sentence(3),
            'status' => 'draft',
            'subject' => 'Could you share a quick review for {business_name}?',
            'body' => "Hi {customer_name},\n\nThanks for visiting {business_name}. We'd love your feedback.\n\n{review_link}",
            'config' => [
                'recipient_mode' => 'selected',
                'customer_ids' => [],
            ],
            'sent_at' => null,
        ];
    }

    public function winBack(): static
    {
        return $this->state(fn () => [
            'type' => 'win_back',
            'subject' => 'We would love to welcome you back to {business_name}',
            'body' => "Hi {customer_name},\n\n{offer_text}\n\n{comeback_link}",
            'config' => [
                'recipient_mode' => 'inactive_60',
                'offer_text' => 'Book your next visit and enjoy a warm welcome back.',
                'destination_url' => 'https://example.com/book',
            ],
        ]);
    }
}
