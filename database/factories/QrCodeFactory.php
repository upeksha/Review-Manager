<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\QrCode;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<QrCode>
 */
class QrCodeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(2, true);

        return [
            'business_id' => Business::factory(),
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'token' => Str::lower(fake()->bothify('????????????')),
            'is_active' => true,
        ];
    }
}
