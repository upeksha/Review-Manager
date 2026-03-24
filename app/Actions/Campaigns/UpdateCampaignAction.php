<?php

namespace App\Actions\Campaigns;

use App\Models\Campaign;
use Illuminate\Validation\ValidationException;

class UpdateCampaignAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Campaign $campaign, array $data): Campaign
    {
        if ($campaign->status !== 'draft') {
            throw ValidationException::withMessages([
                'campaign' => 'Only draft campaigns can be edited.',
            ]);
        }

        $campaign->update([
            'type' => $data['type'],
            'name' => $data['name'],
            'subject' => $data['subject'],
            'body' => $data['body'],
            'config' => array_merge($campaign->config ?? [], [
                'recipient_mode' => $data['recipient_mode'],
                'customer_ids' => array_values(array_map('intval', $data['customer_ids'] ?? [])),
                'offer_text' => $data['offer_text'] ?? null,
                'destination_url' => $data['destination_url'] ?? null,
            ]),
        ]);

        return $campaign->refresh();
    }
}
