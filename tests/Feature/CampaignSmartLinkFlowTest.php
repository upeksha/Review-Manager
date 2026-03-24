<?php

namespace Tests\Feature;

use App\Mail\NegativeFeedbackSubmitted;
use App\Models\Business;
use App\Models\Campaign;
use App\Models\CampaignMessage;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CampaignSmartLinkFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_a_smart_review_link_marks_the_campaign_message_as_clicked(): void
    {
        $message = $this->campaignMessage();

        $response = $this->get(route('public.review.show', $message->token));

        $response->assertOk();
        $this->assertNotNull($message->fresh()->clicked_at);
        $this->assertSame('clicked', $message->fresh()->status);
    }

    public function test_email_link_enters_the_branded_review_flow_for_the_correct_business(): void
    {
        $message = $this->campaignMessage();

        $response = $this->get(route('public.review.show', $message->token));

        $response->assertOk();
        $response->assertSee($message->business->name);
        $response->assertSee('How was your experience?');
    }

    public function test_positive_email_flow_stores_rating_event_with_email_source_and_redirects_to_google(): void
    {
        $message = $this->campaignMessage();

        $response = $this->post(route('public.review.rating', $message->token), [
            'rating' => 5,
        ]);

        $response->assertRedirect($message->business->google_review_url);
        $this->assertDatabaseHas('rating_events', [
            'business_id' => $message->business_id,
            'campaign_message_id' => $message->id,
            'customer_id' => $message->customer_id,
            'source' => 'email',
            'rating' => 5,
            'redirected_to_google' => true,
        ]);
    }

    public function test_negative_email_flow_stores_rating_event_with_email_source_and_shows_feedback_form(): void
    {
        $message = $this->campaignMessage();

        $response = $this->post(route('public.review.rating', $message->token), [
            'rating' => 2,
        ]);

        $response->assertRedirect();
        $followUp = $this->get($response->headers->get('Location'));

        $followUp->assertOk();
        $followUp->assertSee('Private feedback');
        $this->assertDatabaseHas('rating_events', [
            'campaign_message_id' => $message->id,
            'source' => 'email',
            'rating' => 2,
            'redirected_to_google' => false,
        ]);
    }

    public function test_submitting_negative_feedback_from_email_stores_feedback_and_links_back_to_the_campaign(): void
    {
        Mail::fake();

        $message = $this->campaignMessage();

        $this->post(route('public.review.rating', $message->token), ['rating' => 1]);
        $ratingEventId = (int) DB::table('rating_events')->value('id');

        $response = $this->post(route('public.review.feedback.store', ['token' => $message->token, 'ratingEvent' => $ratingEventId]), [
            'rating_event_id' => $ratingEventId,
            'message' => 'The service felt rushed.',
            'name' => 'Casey',
            'email' => 'casey@example.com',
        ]);

        $response->assertRedirect(route('public.review.thank-you', $message->token));
        $this->assertDatabaseHas('feedback_submissions', [
            'business_id' => $message->business_id,
            'campaign_message_id' => $message->id,
            'customer_id' => $message->customer_id,
            'rating' => 1,
            'message' => 'The service felt rushed.',
        ]);

        Mail::assertSent(NegativeFeedbackSubmitted::class);
    }

    protected function campaignMessage(): CampaignMessage
    {
        $user = User::factory()->create();
        $business = Business::factory()->for($user)->create([
            'plan' => 'growth',
        ]);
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
}
