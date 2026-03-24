<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CampaignMessage>
 */
class CampaignMessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'campaign_id' => Campaign::factory(),
            'business_id' => Business::factory(),
            'customer_id' => Customer::factory(),
            'token' => fake()->unique()->lexify(str_repeat('?', 32)),
            'status' => 'sent',
            'sent_at' => now(),
            'opened_at' => null,
            'clicked_at' => null,
            'reminder_sent_at' => null,
            'failure_reason' => null,
        ];
    }
}
