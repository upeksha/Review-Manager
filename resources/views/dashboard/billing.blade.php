<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Billing</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Billing and subscription</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @if ($errors->has('campaigns') || $errors->has('billing'))
            <div class="rounded-[1.75rem] border border-amber-200 bg-amber-50 p-6 text-sm text-amber-800">
                {{ $errors->first('campaigns') ?: $errors->first('billing') }}
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-[1.75rem] border border-emerald-200 bg-emerald-50 p-6 text-sm text-emerald-800">
                @switch(session('status'))
                    @case('billing-cancelled')
                        Your Growth plan will cancel at the end of the current billing period.
                        @break
                    @case('billing-resumed')
                        Your Growth plan has been resumed.
                        @break
                    @case('billing-already-active')
                        Your Growth plan is already active.
                        @break
                    @default
                        Billing updated successfully.
                @endswitch
            </div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm text-stone-500">Current plan</p>
                        <h3 class="mt-2 text-2xl font-semibold text-stone-900">{{ $currentPlan->name }}</h3>
                        <p class="mt-2 text-sm text-stone-600">Subscription status: <span class="font-medium text-stone-900">{{ str_replace('_', ' ', $billingStatus) }}</span></p>
                    </div>
                    <div class="rounded-full px-4 py-2 text-sm font-medium {{ $billingReady ? 'border border-emerald-200 bg-emerald-50 text-emerald-700' : 'border border-amber-200 bg-amber-50 text-amber-700' }}">
                        {{ $billingReady ? 'Stripe ready' : 'Stripe activation pending' }}
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap gap-3">
                    <form method="POST" action="{{ route('dashboard.billing.checkout') }}">
                        @csrf
                        <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Upgrade to Growth</button>
                    </form>

                    <form method="POST" action="{{ route('dashboard.billing.portal') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-stone-200 px-5 py-3 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Open billing portal</button>
                    </form>

                    <form method="POST" action="{{ route('dashboard.billing.cancel') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-rose-200 px-5 py-3 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:text-rose-800">Cancel Growth</button>
                    </form>

                    <form method="POST" action="{{ route('dashboard.billing.resume') }}">
                        @csrf
                        <button type="submit" class="rounded-full border border-emerald-200 px-5 py-3 text-sm font-medium text-emerald-700 transition hover:border-emerald-300 hover:text-emerald-800">Resume subscription</button>
                    </form>
                </div>

                <div class="mt-6 rounded-2xl bg-stone-50 p-5 text-sm text-stone-600">
                    <p>Paid campaign features stay available only while the Growth subscription is active or on grace period when paid feature enforcement is enabled.</p>
                </div>
            </div>

            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Stripe readiness</h3>
                <ul class="mt-5 space-y-3 text-sm text-stone-600">
                    <li>Cashier key present: {{ filled(config('cashier.key')) ? 'Yes' : 'No' }}</li>
                    <li>Cashier secret present: {{ filled(config('cashier.secret')) ? 'Yes' : 'No' }}</li>
                    <li>Growth price configured: {{ filled(config('billing.plans.growth.price_id')) ? 'Yes' : 'No' }}</li>
                    <li>Billing customer on file: {{ $subscription || request()->user()->hasStripeId() ? 'Yes' : 'No' }}</li>
                </ul>

                <div class="mt-6 rounded-2xl bg-stone-50 p-5 text-sm text-stone-600">
                    <p>Cashier handles Stripe webhooks at <span class="font-mono">/stripe/webhook</span>. Keep that endpoint live in your deployment and configure the webhook secret in <span class="font-mono">CASHIER_WEBHOOK_SECRET</span>.</p>
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            @foreach ($plans as $plan)
                <article class="rounded-[1.75rem] border {{ $plan->key === $currentPlan->key ? 'border-amber-300 bg-amber-50/60' : 'border-stone-200 bg-white' }} p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xl font-semibold text-stone-900">{{ $plan->name }}</h3>
                        @if ($plan->key === $currentPlan->key)
                            <span class="rounded-full bg-stone-950 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-white">Current</span>
                        @endif
                    </div>

                    <ul class="mt-5 space-y-3 text-sm text-stone-600">
                        <li>Customers: {{ $plan->limit('max_customers') }}</li>
                        <li>QR codes: {{ $plan->limit('max_qr_codes') }}</li>
                        <li>Email campaigns: {{ $plan->limit('allow_email_campaigns') ? 'Enabled' : 'Disabled' }}</li>
                        <li>Branding removal: {{ $plan->limit('remove_branding') ? 'Included' : 'Not included' }}</li>
                    </ul>
                </article>
            @endforeach
        </div>
    </div>
</x-app-layout>
