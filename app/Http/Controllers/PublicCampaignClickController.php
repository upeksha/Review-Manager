<?php

namespace App\Http\Controllers;

use App\Actions\PublicReviews\MarkCampaignMessageClickedAction;
use App\Models\CampaignMessage;

class PublicCampaignClickController extends Controller
{
    public function show(string $token, MarkCampaignMessageClickedAction $markClicked)
    {
        $message = CampaignMessage::query()
            ->with(['campaign.business', 'customer'])
            ->where('token', $token)
            ->whereHas('campaign', function ($query): void {
                $query->where('type', 'win_back')
                    ->whereIn('status', ['sent', 'completed']);
            })
            ->first();

        if (! $message) {
            return response()->view('public.campaigns.invalid', [], 404);
        }

        $message = $markClicked->handle($message);
        $destinationUrl = $message->campaign->destinationUrl();

        if ($destinationUrl) {
            return redirect()->away($destinationUrl);
        }

        return view('public.campaigns.fallback', [
            'business' => $message->business,
            'campaign' => $message->campaign,
            'message' => $message,
        ]);
    }
}
