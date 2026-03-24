<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\FeedbackSubmission;
use App\Models\QrCode;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FeedbackSubmission>
 */
class FeedbackSubmissionFactory extends Factory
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
            'rating' => fake()->numberBetween(1, 3),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'message' => fake()->paragraph(),
            'status' => 'new',
            'internal_notes' => null,
            'follow_up_status' => null,
            'follow_up_due_at' => null,
            'last_contacted_at' => null,
            'resolved_at' => null,
        ];
    }
}
