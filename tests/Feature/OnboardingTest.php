<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_user_can_create_a_business_during_onboarding(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('onboarding.store'), [
            'name' => 'North Shore Dental',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=test-place-id',
            'timezone' => 'Pacific/Auckland',
        ]);

        $response->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas(Business::class, [
            'user_id' => $user->id,
            'name' => 'North Shore Dental',
            'plan' => 'free',
            'timezone' => 'Pacific/Auckland',
        ]);
    }

    public function test_google_review_url_validation_rejects_non_google_hosts(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->from(route('onboarding.show'))->post(route('onboarding.store'), [
            'name' => 'North Shore Dental',
            'google_review_url' => 'https://example.com/review',
            'timezone' => 'Pacific/Auckland',
        ]);

        $response->assertRedirect(route('onboarding.show'));
        $response->assertSessionHasErrors('google_review_url');
        $this->assertDatabaseCount(Business::class, 0);
    }

    public function test_unverified_users_cannot_complete_onboarding(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->post(route('onboarding.store'), [
            'name' => 'North Shore Dental',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=test-place-id',
            'timezone' => 'Pacific/Auckland',
        ]);

        $response->assertRedirect(route('verification.notice'));
        $this->assertDatabaseCount(Business::class, 0);
    }
}
