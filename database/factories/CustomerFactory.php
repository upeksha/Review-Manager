<?php

namespace Database\Factories;

use App\Models\Business;
use App\Models\Customer;
use App\Support\Customers\CustomerNormalizer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        $email = fake()->unique()->safeEmail();
        $phone = fake()->phoneNumber();

        return [
            'business_id' => Business::factory(),
            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'email' => $email,
            'email_normalized' => CustomerNormalizer::email($email),
            'phone' => $phone,
            'phone_normalized' => CustomerNormalizer::phone($phone),
            'tags' => ['vip'],
            'notes' => fake()->sentence(),
            'last_visit_at' => now()->subDays(fake()->numberBetween(1, 30)),
            'opted_out_at' => null,
        ];
    }

    public function optedOut(): static
    {
        return $this->state(fn () => [
            'opted_out_at' => now(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'last_visit_at' => now()->subDays(config('customers.inactive_days') + 10),
        ]);
    }
}
