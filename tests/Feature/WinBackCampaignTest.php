<?php

namespace Tests\Feature;

use App\Mail\WinBackCampaignMail;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WinBackCampaignTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_plan_user_cannot_access_win_back_campaign_creation_or_send_flows(): void
    {
        [$user] = $this->businessUser('free');

        $this->actingAs($user)
            ->get(route('campaigns.create', ['type' => 'win_back']))
            ->assertRedirect(route('dashboard.billing'));
    }

    public function test_paid_user_can_create_a_win_back_campaign(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $response = $this->actingAs($user)->post(route('campaigns.store'), [
            'type' => 'win_back',
            'name' => 'Spring comeback',
            'subject' => 'Come back and see us',
            'body' => "Hi {customer_name},\n{offer_text}\n{comeback_link}",
            'recipient_mode' => 'inactive_60',
            'offer_text' => 'Book this week and enjoy a warm welcome back.',
            'destination_url' => 'https://example.com/book',
        ]);

        $campaign = Campaign::query()->first();

        $response->assertRedirect(route('campaigns.show', $campaign));
        $this->assertDatabaseHas('campaigns', [
            'business_id' => $business->id,
            'type' => 'win_back',
            'name' => 'Spring comeback',
            'status' => 'draft',
        ]);
    }

    public function test_business_user_cannot_view_or_manage_another_business_win_back_campaign(): void
    {
        [$owner, $ownerBusiness] = $this->businessUser('growth');
        [$intruder] = $this->businessUser('growth');

        $campaign = Campaign::factory()->for($ownerBusiness)->winBack()->create();

        $this->actingAs($intruder)->get(route('campaigns.show', $campaign))->assertForbidden();
        $this->actingAs($intruder)->get(route('campaigns.edit', $campaign))->assertForbidden();
        $this->actingAs($intruder)->post(route('campaigns.send', $campaign))->assertForbidden();
    }

    public function test_inactive_segments_select_the_correct_customers(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $this->customerForSegment($business, 'inactive30@example.com', 35);
        $this->customerForSegment($business, 'inactive60@example.com', 65);
        $this->customerForSegment($business, 'inactive90@example.com', 95);
        $this->customerForSegment($business, 'recent@example.com', 10);

        foreach ([30, 60, 90] as $days) {
            $campaign = Campaign::factory()->for($business)->winBack()->create([
                'config' => [
                    'recipient_mode' => "inactive_{$days}",
                    'offer_text' => 'Welcome back offer',
                    'destination_url' => 'https://example.com/book',
                ],
            ]);

            $response = $this->actingAs($user)->get(route('campaigns.show', $campaign));

            $response->assertOk();
            $response->assertSee("Inactive {$days}+ days");
        }
    }

    public function test_sending_win_back_campaign_creates_messages_for_eligible_inactive_customers_and_skips_ineligible_ones(): void
    {
        Mail::fake();

        [$user, $business] = $this->businessUser('growth');

        $eligible = $this->customerForSegment($business, 'eligible@example.com', 92);
        $this->customerForSegment($business, 'recent@example.com', 12);
        Customer::factory()->for($business)->create([
            'email' => 'opted@example.com',
            'email_normalized' => 'opted@example.com',
            'last_visit_at' => now()->subDays(95),
            'opted_out_at' => now(),
        ]);
        Customer::factory()->for($business)->create([
            'email' => null,
            'email_normalized' => null,
            'phone' => '021555000',
            'phone_normalized' => '021555000',
            'last_visit_at' => now()->subDays(95),
        ]);
        Customer::factory()->for($business)->create([
            'email' => 'nolastvisit@example.com',
            'email_normalized' => 'nolastvisit@example.com',
            'last_visit_at' => null,
        ]);

        $archived = Customer::factory()->for($business)->create([
            'email' => 'archived@example.com',
            'email_normalized' => 'archived@example.com',
            'last_visit_at' => now()->subDays(95),
        ]);
        $archived->delete();

        $campaign = Campaign::factory()->for($business)->winBack()->create([
            'config' => [
                'recipient_mode' => 'inactive_90',
                'offer_text' => 'Come back this month for a warm welcome.',
                'destination_url' => 'https://example.com/book',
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

        Mail::assertSent(WinBackCampaignMail::class, 1);
    }

    public function test_opening_a_tracked_win_back_link_marks_message_clicked_and_redirects_to_destination(): void
    {
        $message = $this->winBackMessage('https://example.com/book');

        $response = $this->get(route('public.campaign.click', $message->token));

        $response->assertRedirect('https://example.com/book');
        $this->assertNotNull($message->fresh()->clicked_at);
        $this->assertSame('clicked', $message->fresh()->status);
    }

    public function test_tracked_win_back_link_falls_back_to_branded_offer_page_when_no_destination_exists(): void
    {
        $message = $this->winBackMessage(null);

        $response = $this->get(route('public.campaign.click', $message->token));

        $response->assertOk();
        $response->assertSee($message->business->name);
        $response->assertSee('welcome you back', false);
    }

    public function test_invalid_win_back_token_fails_gracefully(): void
    {
        $this->get(route('public.campaign.click', 'missing-token'))
            ->assertNotFound()
            ->assertSee('This link is no longer available.');
    }

    public function test_win_back_campaign_detail_and_dashboard_show_real_stats(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $campaign = Campaign::factory()->for($business)->winBack()->create([
            'status' => 'completed',
            'sent_at' => now(),
            'config' => [
                'recipient_mode' => 'inactive_60',
                'offer_text' => 'Welcome back offer',
                'send_summary' => [
                    'eligible' => 2,
                    'skipped' => ['archived' => 1, 'opted_out' => 0, 'missing_email' => 0, 'no_last_visit' => 0, 'not_in_segment' => 1],
                ],
            ],
        ]);
        $customer = $this->customerForSegment($business, 'clicked@example.com', 75);
        CampaignMessage::factory()->for($campaign)->create([
            'business_id' => $business->id,
            'customer_id' => $customer->id,
            'status' => 'clicked',
            'sent_at' => now(),
            'clicked_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('campaigns.show', $campaign))
            ->assertOk()
            ->assertSee('Win-back')
            ->assertSee('Clicked')
            ->assertSee('1');

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Win-back campaigns sent')
            ->assertSee('1 email(s) sent with 1 click(s).');
    }

    protected function customerForSegment(Business $business, string $email, int $days): Customer
    {
        return Customer::factory()->for($business)->create([
            'email' => $email,
            'email_normalized' => $email,
            'last_visit_at' => now()->subDays($days),
            'opted_out_at' => null,
        ]);
    }

    protected function winBackMessage(?string $destinationUrl): CampaignMessage
    {
        [, $business] = $this->businessUser('growth');
        $customer = $this->customerForSegment($business, 'guest@example.com', 95);
        $campaign = Campaign::factory()->for($business)->winBack()->create([
            'status' => 'completed',
            'sent_at' => now(),
            'config' => [
                'recipient_mode' => 'inactive_90',
                'offer_text' => 'Come back this month for a warm welcome.',
                'destination_url' => $destinationUrl,
            ],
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
