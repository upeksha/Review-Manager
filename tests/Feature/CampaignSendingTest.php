<?php

namespace Tests\Feature;

use App\Mail\ReviewRequestCampaignMail;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CampaignSendingTest extends TestCase
{
    use RefreshDatabase;

    public function test_sending_a_campaign_creates_messages_for_eligible_customers_and_skips_ineligible_ones(): void
    {
        Mail::fake();

        [$user, $business] = $this->businessUser('growth');

        $eligible = Customer::factory()->for($business)->create([
            'email' => 'eligible@example.com',
            'email_normalized' => 'eligible@example.com',
            'opted_out_at' => null,
        ]);

        Customer::factory()->for($business)->create([
            'email' => 'opted@example.com',
            'email_normalized' => 'opted@example.com',
            'opted_out_at' => now(),
        ]);

        Customer::factory()->for($business)->create([
            'email' => null,
            'email_normalized' => null,
            'phone' => '021555000',
            'phone_normalized' => '021555000',
        ]);

        $archived = Customer::factory()->for($business)->create([
            'email' => 'archived@example.com',
            'email_normalized' => 'archived@example.com',
        ]);
        $archived->delete();

        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'draft',
            'config' => [
                'recipient_mode' => 'all_active',
                'customer_ids' => [],
            ],
        ]);

        $response = $this->actingAs($user)->post(route('campaigns.send', $campaign));

        $response->assertRedirect(route('campaigns.show', $campaign));
        $campaign->refresh();

        $this->assertSame('completed', $campaign->status);
        $this->assertNotNull($campaign->sent_at);
        $this->assertSame(1, $campaign->messages()->count());
        $this->assertDatabaseHas('campaign_messages', [
            'campaign_id' => $campaign->id,
            'customer_id' => $eligible->id,
            'status' => 'sent',
        ]);

        Mail::assertSent(ReviewRequestCampaignMail::class, 1);
        Mail::assertSent(ReviewRequestCampaignMail::class, function (ReviewRequestCampaignMail $mail) use ($eligible): bool {
            return $mail->message->customer_id === $eligible->id;
        });
    }

    public function test_campaign_detail_page_shows_delivery_counts(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'completed',
            'sent_at' => now(),
            'config' => [
                'send_summary' => [
                    'eligible' => 3,
                    'skipped' => ['archived' => 1, 'opted_out' => 1, 'missing_email' => 0],
                ],
            ],
        ]);

        $sent = Customer::factory()->for($business)->create(['email' => 'sent@example.com', 'email_normalized' => 'sent@example.com']);
        $clicked = Customer::factory()->for($business)->create(['email' => 'clicked@example.com', 'email_normalized' => 'clicked@example.com']);
        $failed = Customer::factory()->for($business)->create(['email' => 'failed@example.com', 'email_normalized' => 'failed@example.com']);

        $campaign->messages()->createMany([
            ['business_id' => $business->id, 'customer_id' => $sent->id, 'status' => 'sent', 'sent_at' => now()],
            ['business_id' => $business->id, 'customer_id' => $clicked->id, 'status' => 'clicked', 'sent_at' => now(), 'clicked_at' => now()],
            ['business_id' => $business->id, 'customer_id' => $failed->id, 'status' => 'failed', 'failure_reason' => 'Mailbox error'],
        ]);

        $response = $this->actingAs($user)->get(route('campaigns.show', $campaign));

        $response->assertOk();
        $response->assertSee('Eligible recipients');
        $response->assertSee('3');
        $response->assertSee('Clicked');
        $response->assertSee('1');
    }

    public function test_dashboard_campaign_stats_are_wired_with_real_values(): void
    {
        [$user, $business] = $this->businessUser('growth');
        $campaign = Campaign::factory()->for($business)->create([
            'status' => 'completed',
            'sent_at' => now(),
        ]);
        $customer = Customer::factory()->for($business)->create([
            'email' => 'stats@example.com',
            'email_normalized' => 'stats@example.com',
        ]);

        $campaign->messages()->create([
            'business_id' => $business->id,
            'customer_id' => $customer->id,
            'status' => 'clicked',
            'sent_at' => now(),
            'clicked_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Review campaigns sent');
        $response->assertSee('1 email(s) sent with 1 click(s).');
        $response->assertSee($campaign->name);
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
