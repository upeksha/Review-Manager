<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_user_can_create_a_customer_manually(): void
    {
        [$user, $business] = $this->businessUser();

        $response = $this->actingAs($user)->post(route('customers.store'), [
            'first_name' => 'Mia',
            'last_name' => 'Lopez',
            'email' => 'MIA@example.com',
            'phone' => '021 555 111',
            'tags' => 'vip, regular',
            'last_visit_at' => now()->toDateString(),
        ]);

        $response->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'business_id' => $business->id,
            'first_name' => 'Mia',
            'last_name' => 'Lopez',
            'email' => 'MIA@example.com',
            'email_normalized' => 'mia@example.com',
        ]);
    }

    public function test_business_user_can_edit_their_own_customer(): void
    {
        [$user, $business] = $this->businessUser();
        $customer = Customer::factory()->for($business)->create([
            'first_name' => 'Old',
            'email' => 'old@example.com',
            'email_normalized' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->put(route('customers.update', $customer), [
            'first_name' => 'Updated',
            'last_name' => 'Name',
            'email' => 'updated@example.com',
            'phone' => '',
            'tags' => 'returning',
            'notes' => 'Prefers afternoon appointments.',
            'opted_out' => '1',
        ]);

        $response->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', [
            'id' => $customer->id,
            'first_name' => 'Updated',
            'last_name' => 'Name',
            'email_normalized' => 'updated@example.com',
            'notes' => 'Prefers afternoon appointments.',
        ]);

        $this->assertNotNull($customer->fresh()->opted_out_at);
    }

    public function test_business_user_can_soft_delete_their_own_customer(): void
    {
        [$user, $business] = $this->businessUser();
        $customer = Customer::factory()->for($business)->create();

        $response = $this->actingAs($user)->delete(route('customers.destroy', $customer));

        $response->assertRedirect(route('customers.index'));
        $this->assertSoftDeleted('customers', [
            'id' => $customer->id,
        ]);
    }

    public function test_another_business_user_cannot_view_or_manage_someone_elses_customer(): void
    {
        [$owner, $ownerBusiness] = $this->businessUser();
        [$intruder] = $this->businessUser('growth');
        $customer = Customer::factory()->for($ownerBusiness)->create();

        $this->actingAs($intruder)
            ->get(route('customers.edit', $customer))
            ->assertForbidden();

        $this->actingAs($intruder)
            ->put(route('customers.update', $customer), [
                'email' => 'blocked@example.com',
            ])
            ->assertForbidden();

        $this->actingAs($intruder)
            ->delete(route('customers.destroy', $customer))
            ->assertForbidden();
    }

    public function test_free_plan_user_cannot_create_more_than_one_hundred_customers(): void
    {
        [$user, $business] = $this->businessUser('free');
        Customer::factory()->count(100)->for($business)->create();

        $response = $this->actingAs($user)
            ->from(route('customers.create'))
            ->post(route('customers.store'), [
                'first_name' => 'Limit',
                'email' => 'limit@example.com',
            ]);

        $response->assertRedirect(route('customers.create'));
        $response->assertSessionHasErrors('customer_limit');
        $this->assertSame(100, $business->fresh()->customers()->count());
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
