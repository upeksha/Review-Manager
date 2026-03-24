<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerSearchFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_search_by_name_works(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'first_name' => 'Aria',
            'last_name' => 'Ngata',
            'email' => 'aria@example.com',
            'email_normalized' => 'aria@example.com',
        ]);
        Customer::factory()->for($business)->create([
            'first_name' => 'Luca',
            'last_name' => 'James',
            'email' => 'luca@example.com',
            'email_normalized' => 'luca@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('customers.index', [
            'search' => 'Aria Ngata',
        ]));

        $response->assertOk();
        $response->assertSee('Aria Ngata');
        $response->assertDontSee('Luca James');
    }

    public function test_customer_search_by_split_full_name_tokens_works_without_raw_concat_sql(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'first_name' => 'Aria',
            'last_name' => 'Ngata',
            'email' => 'aria@example.com',
            'email_normalized' => 'aria@example.com',
        ]);
        Customer::factory()->for($business)->create([
            'first_name' => 'Aria',
            'last_name' => 'James',
            'email' => 'other@example.com',
            'email_normalized' => 'other@example.com',
        ]);

        $response = $this->actingAs($user)->get(route('customers.index', [
            'search' => 'Aria Ngata',
        ]));

        $response->assertOk();
        $response->assertSee('Aria Ngata');
        $response->assertDontSee('Aria James');
    }

    public function test_customer_search_by_email_or_phone_works(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'first_name' => 'Email',
            'last_name' => 'Match',
            'email' => 'findme@example.com',
            'email_normalized' => 'findme@example.com',
            'phone' => '021000111',
            'phone_normalized' => '021000111',
        ]);
        Customer::factory()->for($business)->create([
            'first_name' => 'Phone',
            'last_name' => 'Match',
            'email' => 'other@example.com',
            'email_normalized' => 'other@example.com',
            'phone' => '021999888',
            'phone_normalized' => '021999888',
        ]);

        $emailResponse = $this->actingAs($user)->get(route('customers.index', [
            'search' => 'findme@example.com',
        ]));

        $emailResponse->assertSee('Email Match');
        $emailResponse->assertDontSee('Phone Match');

        $phoneResponse = $this->actingAs($user)->get(route('customers.index', [
            'search' => '021999888',
        ]));

        $phoneResponse->assertSee('Phone Match');
        $phoneResponse->assertDontSee('Email Match');
    }

    public function test_opted_out_filter_works(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'first_name' => 'Opted',
            'last_name' => 'Out',
            'opted_out_at' => now()->subDay(),
        ]);
        Customer::factory()->for($business)->create([
            'first_name' => 'Still',
            'last_name' => 'Active',
            'opted_out_at' => null,
        ]);

        $response = $this->actingAs($user)->get(route('customers.index', [
            'filter' => 'opted-out',
        ]));

        $response->assertOk();
        $response->assertSee('Opted Out');
        $response->assertDontSee('Still Active');
    }

    public function test_inactive_filter_works(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'first_name' => 'Inactive',
            'last_name' => 'Customer',
            'last_visit_at' => now()->subDays(config('customers.inactive_days') + 5),
        ]);
        Customer::factory()->for($business)->create([
            'first_name' => 'Recent',
            'last_name' => 'Customer',
            'last_visit_at' => now()->subDays(5),
        ]);

        $response = $this->actingAs($user)->get(route('customers.index', [
            'filter' => 'inactive',
        ]));

        $response->assertOk();
        $response->assertSee('Inactive Customer');
        $response->assertDontSee('Recent Customer');
    }

    /**
     * @return array{0: User, 1: Business}
     */
    protected function businessUser(string $plan = 'free'): array
    {
        $user = User::factory()->create();
        $business = Business::factory()->for($user)->create([
            'plan' => $plan,
        ]);

        return [$user, $business];
    }
}
