<?php

namespace App\Support\Campaigns;

use App\Models\Business;
use App\Models\CampaignMessage;
use App\Models\Customer;
use Illuminate\Support\Str;

class CampaignTemplateRenderer
{
    public function renderSubject(string $template, Business $business, ?Customer $customer = null): string
    {
        return Str::of($template)
            ->replace('{business_name}', $business->name)
            ->replace('{customer_name}', $customer?->fullName() ?? 'there')
            ->toString();
    }

    public function renderBody(string $template, Business $business, CampaignMessage $message): string
    {
        return Str::of($template)
            ->replace('{business_name}', $business->name)
            ->replace('{customer_name}', $message->customer?->fullName() ?? 'there')
            ->replace('{review_link}', route('public.review.show', $message->token))
            ->replace('{comeback_link}', route('public.campaign.click', $message->token))
            ->replace('{offer_text}', $message->campaign->offerText() ?: 'We have a spot ready for your next visit.')
            ->toString();
    }
}
