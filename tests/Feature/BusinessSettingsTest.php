<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_settings_update_persists_timezone_brand_color_and_logo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $business = Business::factory()->for($user)->create([
            'timezone' => 'UTC',
            'brand_color' => null,
            'logo_path' => null,
        ]);

        $response = $this->actingAs($user)->put(route('dashboard.settings.update'), [
            'name' => 'Harbour Cuts',
            'google_review_url' => 'https://search.google.com/local/writereview?placeid=updated-place-id',
            'timezone' => 'Pacific/Auckland',
            'brand_color' => '#1F7A8C',
            'logo' => UploadedFile::fake()->image('logo.png', 200, 200),
        ]);

        $response->assertRedirect(route('dashboard.settings'));

        $business->refresh();

        $this->assertSame('Harbour Cuts', $business->name);
        $this->assertSame('Pacific/Auckland', $business->timezone);
        $this->assertSame('#1F7A8C', $business->brand_color);
        $this->assertNotNull($business->logo_path);
        Storage::disk('public')->assertExists($business->logo_path);
    }
}
