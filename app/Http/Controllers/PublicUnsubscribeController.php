<?php

namespace App\Http\Controllers;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Models\CampaignMessage;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicUnsubscribeController extends Controller
{
    public function show(
        Request $request,
        Customer $customer,
        CampaignMessage $campaignMessage,
        LogActivityAction $log,
    ): View {
        if (! $request->hasValidSignature() || $campaignMessage->customer_id !== $customer->id) {
            return response()->view('public.unsubscribe.invalid', [], 403);
        }

        if (! $customer->opted_out_at) {
            $customer->update(['opted_out_at' => now()]);
            $log->handle(
                $customer->business,
                'customer.unsubscribed',
                "{$customer->fullName()} unsubscribed from campaign emails.",
                $customer,
                null,
                ['campaign_message_id' => $campaignMessage->id]
            );
        }

        return view('public.unsubscribe.confirmation', [
            'business' => $customer->business,
            'customer' => $customer,
        ]);
    }
}
