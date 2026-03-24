<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_cannot_access_another_business_record_page(): void
    {
        $owner = User::factory()->create();
        $intruder = User::factory()->create();

        $business = Business::factory()->for($owner)->create();
        Business::factory()->for($intruder)->create();

        $response = $this->actingAs($intruder)->get(route('businesses.show', $business));

        $response->assertForbidden();
    }
}
