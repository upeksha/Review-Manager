<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Overview</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">{{ $business->name }}</h2>
            </div>
            <div class="rounded-full border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-medium text-amber-700">
                {{ $plan->name }} plan
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-[1.75rem] bg-stone-950 p-6 text-white">
                <p class="text-sm text-stone-400">Customers</p>
                <p class="mt-4 text-4xl font-semibold">{{ $stats['customers'] }}</p>
                <p class="mt-2 text-sm text-stone-300">{{ $stats['customers'] }} / {{ $stats['customer_limit'] }} used on this plan.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-400">QR scans</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['scans'] }}</p>
                <p class="mt-2 text-sm text-stone-500">Public funnel visits recorded from live QR links.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">QR codes</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['qr_codes'] }}</p>
                <p class="mt-2 text-sm text-stone-500">Limit: {{ $plan->limit('max_qr_codes') }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Ratings captured</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['ratings'] }}</p>
                <p class="mt-2 text-sm text-stone-500">{{ $stats['positive_ratings'] }} positive rating(s) so far.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Private feedback</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['feedback'] }}</p>
                <p class="mt-2 text-sm text-stone-500">Negative submissions delivered privately to the owner.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Review campaigns sent</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['campaigns_sent'] }}</p>
                <p class="mt-2 text-sm text-stone-500">{{ $stats['emails_sent'] }} email(s) sent with {{ $stats['campaign_clicks'] }} click(s).</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Win-back campaigns sent</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['win_back_campaigns_sent'] }}</p>
                <p class="mt-2 text-sm text-stone-500">{{ $stats['win_back_emails_sent'] }} email(s) sent with {{ $stats['win_back_clicks'] }} click(s).</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-stone-900">Business setup</h3>
                        <p class="mt-1 text-sm text-stone-500">Core business details configured during onboarding.</p>
                    </div>
                    <a href="{{ route('businesses.show', $business) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">
                        View record
                    </a>
                </div>

                <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl bg-stone-50 p-4">
                        <dt class="text-sm text-stone-500">Google review URL</dt>
                        <dd class="mt-2 break-all text-sm font-medium text-stone-900">{{ $business->google_review_url }}</dd>
                    </div>
                    <div class="rounded-2xl bg-stone-50 p-4">
                        <dt class="text-sm text-stone-500">Branding removal</dt>
                        <dd class="mt-2 text-sm font-medium text-stone-900">{{ $plan->limit('remove_branding') ? 'Included' : 'Not included' }}</dd>
                    </div>
                </dl>
            </div>

            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Recent QR activity</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentRatings as $rating)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $rating->rating }} star rating</p>
                            <p class="mt-1 text-sm text-stone-600">{{ $rating->qrCode?->name ?? 'QR code' }} • {{ $rating->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Recent ratings and feedback will appear here after your first live scans.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Recent customers</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentCustomers as $customer)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $customer->fullName() }}</p>
                            <p class="mt-1 text-sm text-stone-600">{{ $customer->email ?: $customer->phone ?: 'No contact saved' }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">New customers will show up here once you start adding or importing them.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Opted out</h3>
                <p class="mt-5 text-4xl font-semibold text-stone-900">{{ $stats['opted_out_customers'] }}</p>
                <p class="mt-2 text-sm text-stone-600">Customers marked to avoid future outreach.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Inactive customers</h3>
                <p class="mt-5 text-4xl font-semibold text-stone-900">{{ $stats['inactive_customers'] }}</p>
                <p class="mt-2 text-sm text-stone-600">No visit recorded in the last {{ config('customers.inactive_days') }} days.</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Recent campaigns</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentCampaigns as $campaign)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $campaign->name }}</p>
                            <p class="mt-1 text-sm text-stone-600">{{ $campaign->typeLabel() }} • {{ $campaign->status }} • {{ $campaign->updated_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Campaign activity will appear here after your first review request send.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Recent win-back campaigns</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentWinBackCampaigns as $campaign)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $campaign->name }}</p>
                            <p class="mt-1 text-sm text-stone-600">{{ $campaign->status }} • {{ $campaign->updated_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Win-back activity will appear here after your first comeback send.</p>
                    @endforelse
                </div>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Recent activity</h3>
                <div class="mt-5 space-y-3">
                    @forelse ($recentActivities as $activity)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $activity->description }}</p>
                            <p class="mt-1 text-sm text-stone-600">{{ str_replace('.', ' / ', $activity->event) }} • {{ $activity->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-stone-600">Important business activity will appear here as you create QR codes, import customers, and send campaigns.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
