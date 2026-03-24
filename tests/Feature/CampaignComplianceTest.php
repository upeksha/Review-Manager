<?php

namespace Tests\Feature;

use App\Jobs\SendCampaignMessageJob;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class CampaignComplianceTest extends TestCase
{
    use RefreshDatabase;

    public function test_unsubscribe_link_works_and_persists_customer_opt_out(): void
    {
        $message = $this->campaignMessage();

        $response = $this->get(URL::signedRoute('public.unsubscribe', [
            'customer' => $message->customer_id,
            'campaignMessage' => $message->id,
        ]));

        $response->assertOk();
        $response->assertSee('You’re unsubscribed.');
        $this->assertNotNull($message->customer->fresh()->opted_out_at);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $message->business_id,
            'event' => 'customer.unsubscribed',
        ]);
    }

    public function test_unsubscribed_customers_no_longer_receive_campaign_sends(): void
    {
        Queue::fake();

        [$user, $business] = $this->businessUser('growth');
        Customer::factory()->for($business)->create([
            'email' => 'opted@example.com',
            'email_normalized' => 'opted@example.com',
            'opted_out_at' => now(),
        ]);

        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'draft',
            'config' => [
                'recipient_mode' => 'all_active',
                'customer_ids' => [],
            ],
        ]);

        $this->actingAs($user)->post(route('campaigns.send', $campaign))
            ->assertRedirect(route('campaigns.show', $campaign));

        Queue::assertNothingPushed();
        $this->assertSame(0, $campaign->fresh()->messages()->count());
    }

    public function test_campaign_sending_dispatches_queued_jobs_and_logs_activity(): void
    {
        Queue::fake();

        [$user, $business] = $this->businessUser('growth');
        $customer = Customer::factory()->for($business)->create([
            'email' => 'eligible@example.com',
            'email_normalized' => 'eligible@example.com',
        ]);

        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'draft',
            'config' => [
                'recipient_mode' => 'selected',
                'customer_ids' => [$customer->id],
            ],
        ]);

        $this->actingAs($user)->post(route('campaigns.send', $campaign))
            ->assertRedirect(route('campaigns.show', $campaign));

        Queue::assertPushed(SendCampaignMessageJob::class, 1);
        $this->assertDatabaseHas('campaign_messages', [
            'campaign_id' => $campaign->id,
            'customer_id' => $customer->id,
            'status' => 'pending',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'event' => 'campaign.sent',
        ]);
    }

    protected function campaignMessage(): CampaignMessage
    {
        [, $business] = $this->businessUser('growth');
        $customer = Customer::factory()->for($business)->create([
            'email' => 'guest@example.com',
            'email_normalized' => 'guest@example.com',
        ]);
        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'completed',
            'sent_at' => now(),
        ]);

        return CampaignMessage::factory()->for($campaign)->create([
            'business_id' => $business->id,
            'customer_id' => $customer->id,
            'status' => 'sent',
            'sent_at' => now(),
        ]);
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
