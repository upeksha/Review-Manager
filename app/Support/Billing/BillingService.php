<?php

namespace App\Support\Billing;

use App\Models\Business;
use App\Models\User;
use Laravel\Cashier\Subscription;

class BillingService
{
    public function configured(): bool
    {
        return filled(config('cashier.key'))
            && filled(config('cashier.secret'))
            && filled(config('billing.plans.growth.price_id'));
    }

    public function subscription(User $user): ?Subscription
    {
        return $user->subscription(config('billing.subscription_name', 'default'));
    }

    public function status(User $user): string
    {
        $subscription = $this->subscription($user);

        if (! $subscription) {
            return 'free';
        }

        return match (true) {
            $subscription->active() => 'active',
            $subscription->onGracePeriod() => 'grace_period',
            $subscription->pastDue() => 'past_due',
            method_exists($subscription, 'incomplete') && $subscription->incomplete() => 'incomplete',
            method_exists($subscription, 'unpaid') && $subscription->unpaid() => 'unpaid',
            default => $subscription->stripe_status ?: 'inactive',
        };
    }

    public function paidFeaturesEnabled(Business $business): bool
    {
        $this->syncBusinessPlan($business);

        if (! $business->limit('allow_email_campaigns', false)) {
            return false;
        }

        if (! config('billing.enforce_paid_features', false)) {
            return true;
        }

        $subscription = $this->subscription($business->user);

        if (! $subscription) {
            return false;
        }

        return $subscription->active() || $subscription->onGracePeriod();
    }

    public function problemMessage(Business $business): string
    {
        $status = $this->status($business->user);

        return match ($status) {
            'past_due' => 'Your Growth subscription is past due. Update billing to keep email campaigns enabled.',
            'incomplete' => 'Your latest billing attempt is incomplete. Finish checkout to unlock paid features.',
            'unpaid' => 'Your subscription is unpaid. Resolve billing to continue using paid features.',
            default => "Email campaigns are not available on the {$business->planDefinition()->name} plan yet. Upgrade to Growth to create and send campaigns.",
        };
    }

    public function growthPriceId(): ?string
    {
        return config('billing.plans.growth.price_id');
    }

    public function syncBusinessPlan(Business $business): void
    {
        if (! $this->configured()) {
            return;
        }

        $status = $this->status($business->user);

        if (in_array($status, ['active', 'grace_period'], true) && $business->plan !== 'growth') {
            $business->update(['plan' => 'growth']);
            return;
        }

        if ($status === 'free' && $business->plan !== config('plans.default', 'free')) {
            $business->update(['plan' => config('plans.default', 'free')]);
        }
    }
}
