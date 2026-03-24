<?php

namespace App\Actions\Campaigns;

use App\Models\Business;
use App\Models\Campaign;

class CreateCampaignAction
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Business $business, array $data): Campaign
    {
        return $business->campaigns()->create([
            'type' => $data['type'],
            'name' => $data['name'],
            'status' => 'draft',
            'subject' => $data['subject'],
            'body' => $data['body'],
            'config' => [
                'recipient_mode' => $data['recipient_mode'],
                'customer_ids' => array_values(array_map('intval', $data['customer_ids'] ?? [])),
                'offer_text' => $data['offer_text'] ?? null,
                'destination_url' => $data['destination_url'] ?? null,
            ],
        ]);
    }
}
