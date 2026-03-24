<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\QrCode;
use App\Models\QrScan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<QrScan>
 */
class QrScanFactory extends Factory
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
            'scanned_at' => now(),
            'user_agent' => fake()->userAgent(),
            'ip_hash' => hash('sha256', fake()->ipv4()),
        ];
    }
}
