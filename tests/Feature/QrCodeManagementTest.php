<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QrCodeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_user_can_create_a_qr_code(): void
    {
        [$user, $business] = $this->businessUser();

        $response = $this->actingAs($user)->post(route('qr-codes.store'), [
            'name' => 'Front Desk',
        ]);

        $response->assertRedirect(route('dashboard.qr-codes'));
        $this->assertDatabaseHas('qr_codes', [
            'business_id' => $business->id,
            'name' => 'Front Desk',
        ]);
    }

    public function test_free_plan_user_cannot_create_more_than_one_qr_code(): void
    {
        [$user, $business] = $this->businessUser();

        QrCode::factory()->for($business)->create();

        $response = $this->actingAs($user)->from(route('qr-codes.create'))->post(route('qr-codes.store'), [
            'name' => 'Window',
        ]);

        $response->assertRedirect(route('qr-codes.create'));
        $response->assertSessionHasErrors('name');
        $this->assertSame(1, $business->fresh()->qrCodes()->count());
    }

    public function test_another_business_user_cannot_manage_someone_elses_qr_code(): void
    {
        [$owner, $ownerBusiness] = $this->businessUser();
        [$intruder] = $this->businessUser('growth');

        $qrCode = QrCode::factory()->for($ownerBusiness)->create();

        $response = $this->actingAs($intruder)->get(route('qr-codes.edit', $qrCode));

        $response->assertForbidden();
    }

    public function test_inactive_qr_code_is_not_publicly_usable(): void
    {
        [, $business] = $this->businessUser();

        $qrCode = QrCode::factory()->for($business)->create([
            'is_active' => false,
        ]);

        $response = $this->get(route('public.qr.show', $qrCode->token));

        $response->assertNotFound();
        $response->assertSee('This QR code is unavailable');
    }

    public function test_qr_download_endpoint_works_for_the_owner(): void
    {
        [$user, $business] = $this->businessUser('growth');

        $qrCode = QrCode::factory()->for($business)->create();

        $response = $this->actingAs($user)->get(route('qr-codes.download.svg', $qrCode));

        $response->assertOk();
        $response->assertHeader('content-type', 'image/svg+xml');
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
