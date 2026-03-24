<?php

namespace App\Support\Campaigns;

use App\Models\Business;
use App\Support\Billing\BillingService;

class CampaignAccessService
{
    public function __construct(
        protected BillingService $billing,
    ) {
    }

    public function enabled(Business $business): bool
    {
        return $this->billing->paidFeaturesEnabled($business);
    }

    public function upgradeMessage(Business $business): string
    {
        return $this->billing->problemMessage($business);
    }
}
