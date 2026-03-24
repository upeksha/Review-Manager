<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Campaign;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CampaignAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_plan_user_cannot_access_campaign_creation_or_send_flows(): void
    {
        [$user] = $this->businessUser('free');

        $this->actingAs($user)
            ->get(route('campaigns.create'))
            ->assertRedirect(route('dashboard.billing'));

        $this->actingAs($user)
            ->get(route('dashboard.billing'))
            ->assertSee('Upgrade to Growth');
    }

    public function test_paid_plan_user_can_create_a_review_campaign(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $response = $this->actingAs($user)->post(route('campaigns.store'), [
            'type' => 'review_request',
            'name' => 'April review push',
            'subject' => 'Could you leave us a review?',
            'body' => "Hi {customer_name},\n{review_link}",
            'recipient_mode' => 'all_active',
        ]);

        $campaign = Campaign::query()->first();

        $response->assertRedirect(route('campaigns.show', $campaign));
        $this->assertDatabaseHas('campaigns', [
            'business_id' => $business->id,
            'name' => 'April review push',
            'status' => 'draft',
            'type' => 'review_request',
        ]);
    }

    public function test_business_user_cannot_view_or_manage_another_business_campaign(): void
    {
        [$owner, $ownerBusiness] = $this->businessUser('growth');
        [$intruder] = $this->businessUser('growth');

        $campaign = Campaign::factory()->for($ownerBusiness)->create();

        $this->actingAs($intruder)->get(route('campaigns.show', $campaign))->assertForbidden();
        $this->actingAs($intruder)->get(route('campaigns.edit', $campaign))->assertForbidden();
        $this->actingAs($intruder)->post(route('campaigns.send', $campaign))->assertForbidden();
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
