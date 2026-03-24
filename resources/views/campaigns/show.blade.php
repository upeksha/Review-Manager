<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Campaigns</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">{{ $campaign->name }}</h2>
                <p class="mt-2 text-sm text-stone-500">{{ $campaign->typeLabel() }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                @if ($campaign->status === 'draft')
                    <a href="{{ route('campaigns.edit', $campaign) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Edit</a>
                    <form method="POST" action="{{ route('campaigns.send', $campaign) }}">
                        @csrf
                        <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Send campaign</button>
                    </form>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        @if ($errors->has('campaign'))
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                {{ $errors->first('campaign') }}
            </div>
        @endif

        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="rounded-[1.75rem] bg-stone-950 p-6 text-white">
                <p class="text-sm text-stone-400">Eligible recipients</p>
                <p class="mt-4 text-4xl font-semibold">{{ $stats['eligible_recipients'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Sent</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['sent_count'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Failed</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['failed_count'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Clicked</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['clicked_count'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Click rate</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['click_rate'] }}%</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Message</h3>
                <p class="mt-4 text-sm font-medium text-stone-900">{{ $campaign->subject }}</p>
                <div class="mt-4 whitespace-pre-line text-sm leading-7 text-stone-600">{{ $campaign->body }}</div>
                @if ($campaign->isWinBack())
                    <div class="mt-6 rounded-2xl bg-stone-50 p-4 text-sm text-stone-600">
                        <p><span class="font-medium text-stone-900">Segment:</span> Inactive {{ $campaign->inactivityDays() }}+ days</p>
                        <p class="mt-2"><span class="font-medium text-stone-900">Offer:</span> {{ $campaign->offerText() ?: 'No offer text configured.' }}</p>
                        <p class="mt-2"><span class="font-medium text-stone-900">CTA destination:</span> {{ $campaign->destinationUrl() ?: 'Fallback branded page' }}</p>
                    </div>
                @endif
            </div>

            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Delivery summary</h3>
                <div class="mt-5 space-y-3 text-sm text-stone-600">
                    <p>Status: <span class="font-medium text-stone-900">{{ $campaign->status }}</span></p>
                    <p>Sent at: <span class="font-medium text-stone-900">{{ $campaign->sent_at?->format('Y-m-d H:i') ?? 'Not sent yet' }}</span></p>
                    <p>Positive ratings: <span class="font-medium text-stone-900">{{ $stats['positive_ratings'] }}</span></p>
                    <p>Negative feedback: <span class="font-medium text-stone-900">{{ $stats['negative_feedback'] }}</span></p>
                </div>

                @if (! empty($stats['skipped']))
                    <div class="mt-6 rounded-2xl bg-stone-50 p-4">
                        <p class="text-sm font-medium text-stone-900">Skipped recipients</p>
                        <ul class="mt-3 space-y-2 text-sm text-stone-600">
                            <li>Archived: {{ $stats['skipped']['archived'] ?? 0 }}</li>
                            <li>Opted out: {{ $stats['skipped']['opted_out'] ?? 0 }}</li>
                            <li>Missing email: {{ $stats['skipped']['missing_email'] ?? 0 }}</li>
                            @if ($campaign->isWinBack())
                                <li>No last visit: {{ $stats['skipped']['no_last_visit'] ?? 0 }}</li>
                                <li>Outside segment: {{ $stats['skipped']['not_in_segment'] ?? 0 }}</li>
                            @endif
                        </ul>
                    </div>
                @endif
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-[1fr_0.9fr]">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-stone-900">Recipients</h3>
                    @if ($campaign->status === 'draft' && $recipientPreview)
                        <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-stone-700">{{ $recipientPreview->eligibleCount() }} eligible</span>
                    @endif
                </div>

                <div class="mt-5 space-y-3">
                    @forelse ($campaign->messages as $message)
                        <div class="rounded-2xl bg-stone-50 p-4">
                            <p class="text-sm font-medium text-stone-900">{{ $message->customer?->fullName() ?? 'Customer' }}</p>
                            <p class="mt-1 text-sm text-stone-600">{{ $message->customer?->email }}</p>
                            <p class="mt-2 text-xs uppercase tracking-[0.18em] text-stone-500">{{ $message->status }}</p>
                        </div>
                    @empty
                        @if ($recipientPreview)
                            @forelse ($recipientPreview->eligibleRecipients as $customer)
                                <div class="rounded-2xl bg-stone-50 p-4">
                                    <p class="text-sm font-medium text-stone-900">{{ $customer->fullName() }}</p>
                                    <p class="mt-1 text-sm text-stone-600">{{ $customer->email }}</p>
                                </div>
                            @empty
                                <p class="text-sm text-stone-600">No eligible recipients are available yet.</p>
                            @endforelse
                        @else
                            <p class="text-sm text-stone-600">Messages will appear here after the campaign is sent.</p>
                        @endif
                    @endforelse
                </div>
            </div>

            @if ($campaign->status === 'draft')
                <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                    <h3 class="text-lg font-semibold text-stone-900">Draft actions</h3>
                    <p class="mt-3 text-sm leading-6 text-stone-600">Review the recipients above, then send the campaign when you are ready.</p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <form method="POST" action="{{ route('campaigns.send', $campaign) }}">
                            @csrf
                            <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Send now</button>
                        </form>
                        <form method="POST" action="{{ route('campaigns.destroy', $campaign) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-rose-200 px-5 py-3 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:text-rose-800">Delete draft</button>
                        </form>
                    </div>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
