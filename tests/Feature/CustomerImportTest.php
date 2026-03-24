<?php

namespace Tests\Feature;

use App\Models\Business;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class CustomerImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_csv_imports_customers_successfully(): void
    {
        [$user, $business] = $this->businessUser();

        $response = $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first_name,last_name,email,phone,last_visit_at,tags
Mia,Lopez,mia@example.com,021555111,2026-03-01,"vip,regular"
Tama,Reed,,021555222,2026-03-10,walk-in
CSV),
        ]);

        $response->assertRedirect(route('customers.import.form'));
        $response = $this->actingAs($user)->get(route('customers.import.form'));

        $response->assertOk();
        $response->assertSee('Rows imported');
        $response->assertSee('2');

        $this->assertDatabaseHas('customers', [
            'business_id' => $business->id,
            'email_normalized' => 'mia@example.com',
        ]);
        $this->assertDatabaseHas('customers', [
            'business_id' => $business->id,
            'phone_normalized' => '021555222',
        ]);
    }

    public function test_invalid_csv_rows_are_skipped_and_reported(): void
    {
        [$user, $business] = $this->businessUser();

        $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first_name,last_name,email,phone,last_visit_at,tags
Bad,Email,not-an-email,021555111,2026-03-01,vip
Missing,Contact,,,,regular
Valid,Row,valid@example.com,,2026-03-05,
CSV),
        ])->assertRedirect(route('customers.import.form'));

        $response = $this->actingAs($user)->get(route('customers.import.form'));

        $response->assertSee('Rows processed');
        $response->assertSee('3');
        $response->assertSee('Rows imported');
        $response->assertSee('1');
        $response->assertSee('Rows skipped');
        $response->assertSee('2');
        $response->assertSee('Row 1: The email field must be a valid email address.');
        $response->assertSee('Row 2: At least one of email or phone is required.');

        $this->assertSame(1, $business->fresh()->customers()->count());
    }

    public function test_duplicate_rows_are_skipped_and_reported(): void
    {
        [$user, $business] = $this->businessUser();

        Customer::factory()->for($business)->create([
            'email' => 'existing@example.com',
            'email_normalized' => 'existing@example.com',
        ]);

        $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first_name,last_name,email,phone,last_visit_at,tags
Existing,Person,existing@example.com,,2026-03-01,vip
First,Unique,unique@example.com,,2026-03-02,regular
Again,Unique,unique@example.com,,2026-03-03,regular
CSV),
        ])->assertRedirect(route('customers.import.form'));

        $response = $this->actingAs($user)->get(route('customers.import.form'));

        $response->assertSee('duplicate customer skipped');

        $this->assertSame(2, $business->fresh()->customers()->count());
        $this->assertDatabaseHas('customers', [
            'business_id' => $business->id,
            'email_normalized' => 'unique@example.com',
        ]);
    }

    public function test_import_respects_business_isolation(): void
    {
        [$user, $business] = $this->businessUser();
        [, $otherBusiness] = $this->businessUser('growth');

        $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first_name,last_name,email
Only,ThisBusiness,tenant@example.com
CSV),
        ])->assertRedirect(route('customers.import.form'));

        $this->assertDatabaseHas('customers', [
            'business_id' => $business->id,
            'email_normalized' => 'tenant@example.com',
        ]);
        $this->assertDatabaseMissing('customers', [
            'business_id' => $otherBusiness->id,
            'email_normalized' => 'tenant@example.com',
        ]);
    }

    public function test_import_respects_free_plan_customer_limit_by_rejecting_the_full_import(): void
    {
        [$user, $business] = $this->businessUser('free');
        Customer::factory()->count(99)->for($business)->create();

        $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first_name,last_name,email
One,Customer,one@example.com
Two,Customer,two@example.com
CSV),
        ])->assertRedirect(route('customers.import.form'));

        $response = $this->actingAs($user)->get(route('customers.import.form'));

        $response->assertSee('Import rejected');
        $response->assertSee('Rows imported');
        $response->assertSee('0');

        $this->assertSame(99, $business->fresh()->customers()->count());
        $this->assertDatabaseMissing('customers', [
            'business_id' => $business->id,
            'email_normalized' => 'one@example.com',
        ]);
    }

    public function test_malformed_csv_fails_gracefully_with_a_useful_message(): void
    {
        [$user] = $this->businessUser();

        $this->actingAs($user)->post(route('customers.import'), [
            'csv' => $this->csvUpload(<<<CSV
first,last,mail
Taylor,Stone,taylor@example.com
CSV),
        ])->assertRedirect(route('customers.import.form'));

        $response = $this->actingAs($user)->get(route('customers.import.form'));

        $response->assertSee('Use the supported header format for customer imports.');
        $response->assertSee('0');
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

    protected function csvUpload(string $contents): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('customers.csv', $contents);
    }
}
