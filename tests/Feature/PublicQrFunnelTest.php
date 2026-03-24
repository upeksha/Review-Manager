<?php

namespace Tests\Feature;

use App\Mail\NegativeFeedbackSubmitted;
use App\Models\Business;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicQrFunnelTest extends TestCase
{
    use RefreshDatabase;

    public function test_opening_public_qr_link_records_a_scan(): void
    {
        $qrCode = $this->activeQrCode();

        $response = $this->get(route('public.qr.show', $qrCode->token));

        $response->assertOk();
        $this->assertDatabaseCount('qr_scans', 1);
        $this->assertDatabaseHas('qr_scans', [
            'business_id' => $qrCode->business_id,
            'qr_code_id' => $qrCode->id,
        ]);
    }

    public function test_valid_qr_public_page_loads_branded_business_context(): void
    {
        $qrCode = $this->activeQrCode();

        $response = $this->get(route('public.qr.show', $qrCode->token));

        $response->assertOk();
        $response->assertSee($qrCode->business->name);
        $response->assertSee('How was your experience?');
    }

    public function test_positive_rating_stores_event_and_redirects_to_google_review_url(): void
    {
        $qrCode = $this->activeQrCode();

        $response = $this->post(route('public.qr.rating', $qrCode->token), [
            'rating' => 5,
        ]);

        $response->assertRedirect($qrCode->business->google_review_url);
        $this->assertDatabaseHas('rating_events', [
            'business_id' => $qrCode->business_id,
            'qr_code_id' => $qrCode->id,
            'rating' => 5,
            'redirected_to_google' => true,
        ]);
    }

    public function test_negative_rating_stores_event_and_shows_feedback_form(): void
    {
        $qrCode = $this->activeQrCode();

        $response = $this->post(route('public.qr.rating', $qrCode->token), [
            'rating' => 2,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('rating_events', [
            'business_id' => $qrCode->business_id,
            'rating' => 2,
            'redirected_to_google' => false,
        ]);

        $followUp = $this->get($response->headers->get('Location'));
        $followUp->assertOk();
        $followUp->assertSee('Private feedback');
    }

    public function test_submitting_negative_feedback_stores_feedback_submission(): void
    {
        Mail::fake();

        $qrCode = $this->activeQrCode();

        $this->post(route('public.qr.rating', $qrCode->token), ['rating' => 1]);
        $ratingEventId = (int) \DB::table('rating_events')->value('id');

        $response = $this->post(route('public.qr.feedback.store', ['token' => $qrCode->token, 'ratingEvent' => $ratingEventId]), [
            'rating_event_id' => $ratingEventId,
            'message' => 'The waiting time felt too long.',
            'name' => 'Chris',
            'email' => 'chris@example.com',
            'phone' => '123-456',
        ]);

        $response->assertRedirect(route('public.qr.thank-you', $qrCode->token));
        $this->assertDatabaseHas('feedback_submissions', [
            'business_id' => $qrCode->business_id,
            'qr_code_id' => $qrCode->id,
            'rating' => 1,
            'message' => 'The waiting time felt too long.',
        ]);
    }

    public function test_negative_feedback_triggers_notification_email(): void
    {
        Mail::fake();

        $qrCode = $this->activeQrCode();

        $this->post(route('public.qr.rating', $qrCode->token), ['rating' => 3]);
        $ratingEventId = (int) \DB::table('rating_events')->value('id');

        $this->post(route('public.qr.feedback.store', ['token' => $qrCode->token, 'ratingEvent' => $ratingEventId]), [
            'rating_event_id' => $ratingEventId,
            'message' => 'Music was too loud for me.',
        ]);

        Mail::assertSent(NegativeFeedbackSubmitted::class);
    }

    public function test_invalid_token_shows_safe_error_page(): void
    {
        $response = $this->get('/r/not-a-real-token');

        $response->assertNotFound();
        $response->assertSee('This QR code is unavailable');
    }

    public function test_missing_google_review_url_on_positive_path_shows_graceful_fallback(): void
    {
        $qrCode = $this->activeQrCode();
        $qrCode->business->update([
            'google_review_url' => '',
        ]);

        $response = $this->post(route('public.qr.rating', $qrCode->token), [
            'rating' => 4,
        ]);

        $response->assertOk();
        $response->assertSee('has not finished connecting its Google review page');
        $this->assertDatabaseHas('rating_events', [
            'qr_code_id' => $qrCode->id,
            'rating' => 4,
            'redirected_to_google' => false,
        ]);
    }

    protected function activeQrCode(): QrCode
    {
        $user = User::factory()->create();
        $business = Business::factory()->for($user)->create();

        return QrCode::factory()->for($business)->create([
            'is_active' => true,
        ]);
    }
}
