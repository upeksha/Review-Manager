<?php

namespace App\Support\Campaigns;

use App\Models\Campaign;
use App\Models\Customer;
use Illuminate\Support\Collection;

class CampaignRecipientResolver
{
    public function resolve(Campaign $campaign): CampaignRecipientSelection
    {
        $mode = $campaign->recipientMode();
        $configuredIds = collect($campaign->config['customer_ids'] ?? [])
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        $customers = Customer::withTrashed()
            ->where('business_id', $campaign->business_id)
            ->when($campaign->isReviewRequest() && $mode === 'selected', fn ($query) => $query->whereIn('id', $configuredIds))
            ->get()
            ->keyBy('id');

        $pool = match (true) {
            $campaign->isWinBack() => $customers->values(),
            $mode === 'all_active' => $customers->values(),
            default => $configuredIds->map(fn (int $id) => $customers->get($id))->filter(),
        };

        $eligible = new Collection;
        $skipped = [
            'archived' => 0,
            'opted_out' => 0,
            'missing_email' => 0,
        ];

        if ($campaign->isWinBack()) {
            $skipped['no_last_visit'] = 0;
            $skipped['not_in_segment'] = 0;
        }

        $inactiveThreshold = $campaign->isWinBack()
            ? now()->subDays($campaign->inactivityDays() ?? 90)
            : null;

        foreach ($pool as $customer) {
            if ($customer->trashed()) {
                $skipped['archived']++;
                continue;
            }

            if ($customer->opted_out_at) {
                $skipped['opted_out']++;
                continue;
            }

            if (! filled($customer->email) || ! filter_var($customer->email, FILTER_VALIDATE_EMAIL)) {
                $skipped['missing_email']++;
                continue;
            }

            if ($campaign->isWinBack()) {
                if (! $customer->last_visit_at) {
                    $skipped['no_last_visit']++;
                    continue;
                }

                if ($customer->last_visit_at->gt($inactiveThreshold)) {
                    $skipped['not_in_segment']++;
                    continue;
                }
            }

            $eligible->push($customer);
        }

        return new CampaignRecipientSelection(
            eligibleRecipients: $eligible->values(),
            skipped: $skipped,
            totalConsidered: $pool->count(),
        );
    }
}
