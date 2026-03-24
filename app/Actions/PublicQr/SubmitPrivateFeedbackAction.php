<?php

namespace App\Actions\PublicQr;

use App\Mail\NegativeFeedbackSubmitted;
use App\Models\Business;
use App\Models\CampaignMessage;
use App\Models\FeedbackSubmission;
use App\Models\QrCode;
use App\Models\RatingEvent;
use Illuminate\Support\Facades\Mail;

class SubmitPrivateFeedbackAction
{
    /**
     * @param  array{name: ?string, email: ?string, phone: ?string, message: string}  $data
     */
    public function handle(Business $business, RatingEvent $ratingEvent, array $data, ?QrCode $qrCode = null, ?CampaignMessage $campaignMessage = null): FeedbackSubmission
    {
        $submission = $business->feedbackSubmissions()->create([
            'business_id' => $business->id,
            'qr_code_id' => $qrCode?->id,
            'customer_id' => $campaignMessage?->customer_id,
            'campaign_message_id' => $campaignMessage?->id,
            'rating' => $ratingEvent->rating,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'message' => $data['message'],
        ]);

        Mail::to($business->user)->send(
            new NegativeFeedbackSubmitted($submission->load(['business.user', 'qrCode', 'campaignMessage.customer']))
        );

        return $submission;
    }
}
