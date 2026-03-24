<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_invalid_token_pages_fail_safely(): void
    {
        $this->get(route('public.review.show', 'missing-token'))
            ->assertNotFound()
            ->assertSee('This review link is unavailable');
    }

    public function test_public_click_route_is_rate_limited(): void
    {
        for ($attempt = 1; $attempt <= 30; $attempt++) {
            $this->get(route('public.campaign.click', 'missing-token'))->assertStatus(404);
        }

        $this->get(route('public.campaign.click', 'missing-token'))
            ->assertStatus(429);
    }
}
