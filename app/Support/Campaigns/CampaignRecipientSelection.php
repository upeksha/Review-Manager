<?php

namespace App\Support\Campaigns;

use Illuminate\Support\Collection;

readonly class CampaignRecipientSelection
{
    /**
     * @param  Collection<int, \App\Models\Customer>  $eligibleRecipients
     * @param  array<string, int>  $skipped
     */
    public function __construct(
        public Collection $eligibleRecipients,
        public array $skipped,
        public int $totalConsidered,
    ) {
    }

    public function eligibleCount(): int
    {
        return $this->eligibleRecipients->count();
    }

    public function skippedCount(): int
    {
        return array_sum($this->skipped);
    }
}
