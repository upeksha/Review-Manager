<?php

namespace App\Actions\Campaigns;

use App\Models\Campaign;
use Illuminate\Validation\ValidationException;

class DeleteDraftCampaignAction
{
    public function handle(Campaign $campaign): void
    {
        if ($campaign->status !== 'draft') {
            throw ValidationException::withMessages([
                'campaign' => 'Only draft campaigns can be deleted.',
            ]);
        }

        $campaign->delete();
    }
}
