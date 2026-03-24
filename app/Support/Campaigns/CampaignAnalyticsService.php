<?php

namespace App\Support\Campaigns;

use App\Models\Business;
use App\Models\Campaign;

class CampaignAnalyticsService
{
    public function forCampaign(Campaign $campaign): array
    {
        $sentCount = $campaign->messages()->whereNotNull('sent_at')->count();
        $clickedCount = $campaign->messages()->whereNotNull('clicked_at')->count();

        return [
            'eligible_recipients' => (int) ($campaign->config['send_summary']['eligible'] ?? $campaign->messages()->count()),
            'sent_count' => $sentCount,
            'failed_count' => $campaign->messages()->where('status', 'failed')->count(),
            'clicked_count' => $clickedCount,
            'click_rate' => $sentCount > 0 ? round(($clickedCount / $sentCount) * 100, 1) : 0.0,
            'positive_ratings' => $campaign->messages()->whereHas('ratingEvents', fn ($query) => $query->where('rating', '>=', 4))->count(),
            'negative_feedback' => $campaign->messages()->whereHas('feedbackSubmissions')->count(),
            'skipped' => $campaign->config['send_summary']['skipped'] ?? [],
        ];
    }

    public function forBusiness(Business $business): array
    {
        return [
            'campaigns_sent' => $business->campaigns()->whereNotNull('sent_at')->count(),
            'emails_sent' => $business->campaignMessages()->whereNotNull('sent_at')->count(),
            'campaign_clicks' => $business->campaignMessages()->whereNotNull('clicked_at')->count(),
            'recent_campaigns' => $business->campaigns()->latest()->take(5)->get(),
            'win_back_campaigns_sent' => $business->campaigns()->where('type', 'win_back')->whereNotNull('sent_at')->count(),
            'win_back_emails_sent' => $business->campaignMessages()->whereHas('campaign', fn ($query) => $query->where('type', 'win_back'))->whereNotNull('sent_at')->count(),
            'win_back_clicks' => $business->campaignMessages()->whereHas('campaign', fn ($query) => $query->where('type', 'win_back'))->whereNotNull('clicked_at')->count(),
            'recent_win_back_campaigns' => $business->campaigns()->where('type', 'win_back')->latest()->take(5)->get(),
        ];
    }
}
