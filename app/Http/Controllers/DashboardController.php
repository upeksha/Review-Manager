<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Support\Billing\BillingService;
use App\Support\Campaigns\CampaignAnalyticsService;
use App\Support\Plans\PlanCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function overview(Request $request, CampaignAnalyticsService $campaignAnalytics): View
    {
        $business = $request->user()->business;
        $plan = $business->planDefinition();
        $campaignStats = $campaignAnalytics->forBusiness($business);
        $recentRatings = $business->ratingEvents()
            ->with('qrCode')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.overview', [
            'business' => $business,
            'plan' => $plan,
            'stats' => [
                'customers' => $business->customers()->count(),
                'customer_limit' => $business->limit('max_customers'),
                'opted_out_customers' => $business->customers()->whereNotNull('opted_out_at')->count(),
                'inactive_customers' => $business->customers()->whereRaw(
                    "coalesce(last_visit_at, created_at) < ?",
                    [now()->subDays(config('customers.inactive_days'))->toDateTimeString()]
                )->count(),
                'scans' => $business->qrScans()->count(),
                'qr_codes' => $business->qrCodes()->count(),
                'ratings' => $business->ratingEvents()->count(),
                'positive_ratings' => $business->ratingEvents()->where('rating', '>=', 4)->count(),
                'feedback' => $business->feedbackSubmissions()->count(),
                'campaigns_sent' => $campaignStats['campaigns_sent'],
                'emails_sent' => $campaignStats['emails_sent'],
                'campaign_clicks' => $campaignStats['campaign_clicks'],
                'win_back_campaigns_sent' => $campaignStats['win_back_campaigns_sent'],
                'win_back_emails_sent' => $campaignStats['win_back_emails_sent'],
                'win_back_clicks' => $campaignStats['win_back_clicks'],
            ],
            'recentRatings' => $recentRatings,
            'recentCustomers' => $business->customers()->latest()->take(5)->get(),
            'recentCampaigns' => $campaignStats['recent_campaigns'],
            'recentWinBackCampaigns' => $campaignStats['recent_win_back_campaigns'],
            'recentActivities' => $business->activityLogs()->take(6)->get(),
        ]);
    }

    public function section(Request $request, string $section): View
    {
        $labels = [
            'qr-codes' => 'QR Codes',
            'customers' => 'Customers',
            'campaigns' => 'Campaigns',
            'feedback' => 'Feedback',
            'billing' => 'Billing',
        ];

        abort_unless(array_key_exists($section, $labels), 404);

        return view('dashboard.section', [
            'business' => $request->user()->business,
            'section' => $section,
            'title' => $labels[$section],
        ]);
    }

    public function billing(Request $request, PlanCatalog $plans, BillingService $billing): View
    {
        $business = $request->user()->business;
        $billing->syncBusinessPlan($business);

        return view('dashboard.billing', [
            'business' => $business->fresh(),
            'currentPlan' => $business->fresh()->planDefinition(),
            'plans' => $plans->all(),
            'billingReady' => $billing->configured(),
            'billingStatus' => $billing->status($request->user()),
            'subscription' => $billing->subscription($request->user()),
        ]);
    }

    public function showBusiness(Request $request, Business $business): View
    {
        abort_unless($business->user_id === $request->user()->id, 403);

        return view('businesses.show', [
            'business' => $business,
        ]);
    }
}
