<?php

namespace Tests\Feature;

use App\Support\Plans\PlanCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlanLimitsTest extends TestCase
{
    use RefreshDatabase;

    public function test_free_plan_limit_values_resolve_correctly(): void
    {
        $plan = app(PlanCatalog::class)->for('free');

        $this->assertSame(100, $plan->limit('max_customers'));
        $this->assertSame(1, $plan->limit('max_qr_codes'));
        $this->assertFalse($plan->limit('allow_email_campaigns'));
        $this->assertFalse($plan->limit('remove_branding'));
    }
}
