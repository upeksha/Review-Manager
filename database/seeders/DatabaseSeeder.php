<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\Campaign;
use App\Models\Customer;
use App\Models\QrCode;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $user = User::query()->updateOrCreate(
            ['email' => 'demo@reviewpilotqr.local'],
            [
                'name' => 'Demo Business Owner',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        );

        $business = Business::query()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Demo Dental Studio',
                'slug' => 'demo-dental-studio',
                'google_review_url' => 'https://search.google.com/local/writereview?placeid=demo-place-id',
                'timezone' => config('app.timezone', 'UTC'),
                'brand_color' => '#1f2937',
                'plan' => 'growth',
            ],
        );

        QrCode::query()->updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Front Desk'],
            ['is_active' => true],
        );

        Customer::query()->updateOrCreate(
            ['business_id' => $business->id, 'email_normalized' => 'alex@example.com'],
            [
                'first_name' => 'Alex',
                'last_name' => 'Morgan',
                'email' => 'alex@example.com',
                'phone' => '021555010',
                'phone_normalized' => '021555010',
                'last_visit_at' => now()->subDays(14),
                'tags' => ['regular'],
            ],
        );

        Customer::query()->updateOrCreate(
            ['business_id' => $business->id, 'email_normalized' => 'jamie@example.com'],
            [
                'first_name' => 'Jamie',
                'last_name' => 'Lee',
                'email' => 'jamie@example.com',
                'phone' => '021555011',
                'phone_normalized' => '021555011',
                'last_visit_at' => now()->subDays(96),
                'tags' => ['win-back'],
            ],
        );

        Campaign::query()->updateOrCreate(
            ['business_id' => $business->id, 'name' => 'Demo review request'],
            [
                'type' => 'review_request',
                'status' => 'draft',
                'subject' => config('campaigns.review_request.default_subject'),
                'body' => config('campaigns.review_request.default_body'),
                'config' => [
                    'recipient_mode' => 'all_active',
                    'customer_ids' => [],
                ],
            ],
        );
    }
}
