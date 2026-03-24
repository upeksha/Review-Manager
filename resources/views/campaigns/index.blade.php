<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Campaigns</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">Email campaigns</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('campaigns.create', ['type' => 'review_request']) }}" class="rounded-full border border-stone-200 px-5 py-3 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">New review request</a>
                <a href="{{ route('campaigns.create', ['type' => 'win_back']) }}" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">New win-back campaign</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Campaign saved successfully.
            </div>
        @endif

        @if ($campaigns->count() === 0)
            <div class="rounded-[1.75rem] border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="text-sm uppercase tracking-[0.2em] text-stone-400">No campaigns yet</p>
                <h3 class="mt-3 text-2xl font-semibold text-stone-900">Start your first campaign</h3>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-stone-600">Send review requests or bring inactive customers back with a simple branded email campaign.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Campaign</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Recipients</th>
                            <th class="px-6 py-4 text-right text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($campaigns as $campaign)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-stone-900">{{ $campaign->name }}</p>
                                    <p class="mt-1 text-sm text-stone-500">{{ $campaign->typeLabel() }} • {{ $campaign->subject }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    <span class="rounded-full bg-stone-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-stone-700">{{ $campaign->status }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    {{ $campaign->messages_count }} message(s)
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('campaigns.show', $campaign) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $campaigns->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
