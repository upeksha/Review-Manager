<?php

namespace App\Actions\PublicReviews;

use App\Models\CampaignMessage;

class MarkCampaignMessageClickedAction
{
    public function handle(CampaignMessage $message): CampaignMessage
    {
        if (! $message->clicked_at) {
            $message->update([
                'status' => 'clicked',
                'clicked_at' => now(),
            ]);
        }

        return $message->refresh();
    }
}
