<?php

namespace App\Http\Controllers;

use App\Actions\ActivityLogs\LogActivityAction;
use App\Support\Billing\BillingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Cashier\Checkout;

class BillingController extends Controller
{
    public function checkout(Request $request, BillingService $billing, LogActivityAction $log): Checkout|RedirectResponse
    {
        $business = $request->user()->business;

        if (! $billing->configured()) {
            return redirect()->route('dashboard.billing')->withErrors([
                'billing' => 'Stripe is not configured yet. Add the live or test Stripe keys and Growth price ID first.',
            ]);
        }

        if ($business->plan === 'growth' && $billing->paidFeaturesEnabled($business)) {
            return redirect()->route('dashboard.billing')->with('status', 'billing-already-active');
        }

        $log->handle($business, 'billing.checkout_started', 'Started Growth checkout.', null, $request->user()->id);

        return $request->user()
            ->newSubscription(config('billing.subscription_name', 'default'), $billing->growthPriceId())
            ->checkout([
                'success_url' => route('dashboard.billing').'?checkout=success',
                'cancel_url' => route('dashboard.billing').'?checkout=cancelled',
            ]);
    }

    public function portal(Request $request, BillingService $billing): RedirectResponse
    {
        if (! $request->user()) {
            abort(403);
        }

        if (! $billing->configured() || ! $request->user()->hasStripeId()) {
            return redirect()->route('dashboard.billing')->withErrors([
                'billing' => 'Billing portal is unavailable until Stripe is configured and a billing profile exists.',
            ]);
        }

        return $request->user()->redirectToBillingPortal(route('dashboard.billing'));
    }

    public function cancel(Request $request, BillingService $billing, LogActivityAction $log): RedirectResponse
    {
        $subscription = $billing->subscription($request->user());

        if (! $subscription || ! $subscription->active()) {
            return redirect()->route('dashboard.billing')->withErrors([
                'billing' => 'There is no active paid subscription to cancel.',
            ]);
        }

        $subscription->cancel();
        $log->handle($request->user()->business, 'billing.cancelled', 'Scheduled subscription cancellation at period end.', null, $request->user()->id);

        return redirect()->route('dashboard.billing')->with('status', 'billing-cancelled');
    }

    public function resume(Request $request, BillingService $billing, LogActivityAction $log): RedirectResponse
    {
        $subscription = $billing->subscription($request->user());

        if (! $subscription || ! $subscription->onGracePeriod()) {
            return redirect()->route('dashboard.billing')->withErrors([
                'billing' => 'There is no cancelled subscription to resume.',
            ]);
        }

        $subscription->resume();
        $log->handle($request->user()->business, 'billing.resumed', 'Resumed Growth subscription.', null, $request->user()->id);

        return redirect()->route('dashboard.billing')->with('status', 'billing-resumed');
    }
}
