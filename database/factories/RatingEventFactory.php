<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\QrCode;
use App\Models\RatingEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<RatingEvent>
 */
class RatingEventFactory extends Factory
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
            'qr_code_id' => QrCode::factory(),
            'customer_id' => null,
            'campaign_message_id' => null,
            'source' => 'qr',
            'rating' => fake()->numberBetween(1, 5),
            'redirected_to_google' => false,
        ];
    }
}
