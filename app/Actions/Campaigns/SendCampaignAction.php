<?php

namespace App\Actions\Campaigns;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Jobs\SendCampaignMessageJob;
use App\Models\Campaign;
use App\Support\Campaigns\CampaignRecipientResolver;
use Illuminate\Validation\ValidationException;

class SendCampaignAction
{
    public function __construct(
        protected CampaignRecipientResolver $resolver,
        protected LogActivityAction $log,
    ) {
    }

    public function handle(Campaign $campaign): Campaign
    {
        if ($campaign->status !== 'draft') {
            throw ValidationException::withMessages([
                'campaign' => 'Only draft campaigns can be sent.',
            ]);
        }

        $selection = $this->resolver->resolve($campaign);

        if ($selection->eligibleCount() === 0) {
            $campaign->update([
                'status' => 'failed',
                'config' => array_merge($campaign->config ?? [], [
                    'send_summary' => [
                        'eligible' => 0,
                        'skipped' => $selection->skipped,
                    ],
                ]),
            ]);

            return $campaign->refresh();
        }

        $campaign->update([
            'status' => 'sending',
            'sent_at' => now(),
            'config' => array_merge($campaign->config ?? [], [
                'send_summary' => [
                    'eligible' => $selection->eligibleCount(),
                    'skipped' => $selection->skipped,
                ],
            ]),
        ]);

        foreach ($selection->eligibleRecipients as $customer) {
            $message = $campaign->messages()->create([
                'business_id' => $campaign->business_id,
                'customer_id' => $customer->id,
                'status' => 'pending',
            ]);

            SendCampaignMessageJob::dispatch($message->id);
        }

        $this->log->handle(
            $campaign->business,
            'campaign.sent',
            "Queued {$campaign->typeLabel()} campaign {$campaign->name} for delivery.",
            $campaign,
            $campaign->business->user_id,
            [
                'eligible' => $selection->eligibleCount(),
                'skipped' => $selection->skipped,
            ],
        );

        return $campaign->refresh();
    }
}
