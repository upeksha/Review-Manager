<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BillingHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_paid_feature_access_is_blocked_when_subscription_status_is_invalid(): void
    {
        config()->set('billing.enforce_paid_features', true);

        [$user] = $this->businessUser('growth');
        $user->subscriptions()->create([
            'type' => config('billing.subscription_name'),
            'stripe_id' => 'sub_past_due',
            'stripe_status' => 'past_due',
            'stripe_price' => 'price_growth',
        ]);

        $this->actingAs($user)
            ->get(route('campaigns.create'))
            ->assertRedirect(route('dashboard.billing'));
    }

    public function test_plan_gating_still_allows_paid_features_with_an_active_subscription(): void
    {
        config()->set('billing.enforce_paid_features', true);

        [$user] = $this->businessUser('growth');
        $user->subscriptions()->create([
            'type' => config('billing.subscription_name'),
            'stripe_id' => 'sub_active',
            'stripe_status' => 'active',
            'stripe_price' => 'price_growth',
        ]);

        $this->actingAs($user)
            ->get(route('campaigns.create'))
            ->assertOk();
    }

    public function test_billing_portal_route_is_protected(): void
    {
        $this->post(route('dashboard.billing.portal'))
            ->assertRedirect(route('login'));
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
