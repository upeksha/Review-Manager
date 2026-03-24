<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\FeedbackSubmission;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackInboxTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_user_can_view_feedback_inbox_and_details(): void
    {
        [$user, $business] = $this->businessUser();
        $qrCode = QrCode::factory()->for($business)->create(['name' => 'Front Desk']);
        $feedback = FeedbackSubmission::factory()->for($business)->create([
            'qr_code_id' => $qrCode->id,
            'rating' => 2,
            'name' => 'Taylor',
            'message' => 'The wait time was too long.',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard.feedback'))
            ->assertOk()
            ->assertSee('Private feedback inbox')
            ->assertSee('Taylor')
            ->assertSee('Front Desk');

        $this->actingAs($user)
            ->get(route('feedback.show', $feedback))
            ->assertOk()
            ->assertSee('The wait time was too long.');
    }

    public function test_business_user_cannot_view_another_business_feedback(): void
    {
        [$owner, $business] = $this->businessUser();
        [$intruder] = $this->businessUser();
        $feedback = FeedbackSubmission::factory()->for($business)->create();

        $this->actingAs($intruder)
            ->get(route('feedback.show', $feedback))
            ->assertForbidden();
    }

    public function test_business_user_can_resolve_and_reopen_feedback(): void
    {
        [$user, $business] = $this->businessUser();
        $feedback = FeedbackSubmission::factory()->for($business)->create([
            'resolved_at' => null,
        ]);

        $this->actingAs($user)
            ->put(route('feedback.update', $feedback), ['resolved' => 1])
            ->assertRedirect(route('feedback.show', $feedback));

        $this->assertNotNull($feedback->fresh()->resolved_at);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'event' => 'feedback.resolved',
        ]);

        $this->actingAs($user)
            ->put(route('feedback.update', $feedback), ['resolved' => 0])
            ->assertRedirect(route('feedback.show', $feedback));

        $this->assertNull($feedback->fresh()->resolved_at);
        $this->assertDatabaseHas('activity_logs', [
            'business_id' => $business->id,
            'event' => 'feedback.reopened',
        ]);
    }

    /**
     * @return array{0: User, 1: Business}
     */
    protected function businessUser(): array
    {
        $user = User::factory()->create();
        $business = Business::factory()->for($user)->create();

        return [$user, $business];
    }
}
