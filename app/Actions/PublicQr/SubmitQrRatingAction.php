<?php

namespace App\Actions\PublicQr;

use App\Models\Business;
use App\Models\CampaignMessage;
use App\Models\QrCode;
use App\Models\RatingEvent;

class SubmitQrRatingAction
{
    public function handle(Business $business, int $rating, string $source = 'qr', ?QrCode $qrCode = null, ?CampaignMessage $campaignMessage = null): RatingEvent
    {
        return $business->ratingEvents()->create([
            'business_id' => $business->id,
            'qr_code_id' => $qrCode?->id,
            'customer_id' => $campaignMessage?->customer_id,
            'campaign_message_id' => $campaignMessage?->id,
            'source' => $source,
            'rating' => $rating,
            'redirected_to_google' => $rating >= 4 && filled($business->google_review_url),
        ]);
    }
}
