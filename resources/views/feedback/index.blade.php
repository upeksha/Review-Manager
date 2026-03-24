<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Feedback</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">Private feedback inbox</h2>
            </div>
            <div class="flex flex-wrap gap-3 text-sm">
                <a href="{{ route('dashboard.feedback', ['filter' => 'open']) }}" class="rounded-full px-4 py-2 {{ $filter === 'open' ? 'bg-stone-950 text-white' : 'border border-stone-200 text-stone-700' }}">Open</a>
                <a href="{{ route('dashboard.feedback', ['filter' => 'resolved']) }}" class="rounded-full px-4 py-2 {{ $filter === 'resolved' ? 'bg-stone-950 text-white' : 'border border-stone-200 text-stone-700' }}">Resolved</a>
                <a href="{{ route('dashboard.feedback', ['filter' => 'all']) }}" class="rounded-full px-4 py-2 {{ $filter === 'all' ? 'bg-stone-950 text-white' : 'border border-stone-200 text-stone-700' }}">All</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('dashboard.feedback') }}" class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
            <div class="grid gap-4 lg:grid-cols-[1.4fr_0.8fr_0.8fr_auto]">
                <div>
                    <label for="search" class="text-sm font-medium text-stone-700">Search</label>
                    <input id="search" name="search" type="text" value="{{ $search }}" placeholder="Search customer, email, phone, message, or notes" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500" />
                </div>
                <div>
                    <label for="filter" class="text-sm font-medium text-stone-700">Status bucket</label>
                    <select id="filter" name="filter" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                        <option value="open" @selected($filter === 'open')>Open</option>
                        <option value="resolved" @selected($filter === 'resolved')>Resolved</option>
                        <option value="all" @selected($filter === 'all')>All</option>
                        @foreach ($statusOptions as $key => $label)
                            <option value="{{ $key }}" @selected($filter === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="source" class="text-sm font-medium text-stone-700">Source</label>
                    <select id="source" name="source" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                        <option value="all" @selected($source === 'all')>All sources</option>
                        <option value="qr" @selected($source === 'qr')>QR only</option>
                        <option value="campaign" @selected($source === 'campaign')>Campaigns only</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Apply</button>
                </div>
            </div>
        </form>

        <section class="grid gap-4 md:grid-cols-3">
            <div class="rounded-[1.75rem] bg-stone-950 p-6 text-white">
                <p class="text-sm text-stone-400">Total submissions</p>
                <p class="mt-4 text-4xl font-semibold">{{ $stats['total'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Open</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['open'] }}</p>
            </div>
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <p class="text-sm text-stone-500">Resolved</p>
                <p class="mt-4 text-4xl font-semibold text-stone-900">{{ $stats['resolved'] }}</p>
            </div>
        </section>

        @if ($feedback->count() === 0)
            <div class="rounded-[1.75rem] border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="text-sm uppercase tracking-[0.2em] text-stone-400">No feedback yet</p>
                <h3 class="mt-3 text-2xl font-semibold text-stone-900">Private feedback will show up here</h3>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-stone-600">When customers leave low ratings through a QR code or campaign, their private comments will appear in this inbox for follow-up.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Source</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Rating</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($feedback as $submission)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-stone-900">{{ $submission->name ?: $submission->customer?->fullName() ?: 'Anonymous customer' }}</p>
                                    <p class="mt-1 text-sm text-stone-500">{{ $submission->email ?: $submission->phone ?: $submission->customer?->email ?: 'No contact details provided' }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    @if ($submission->qrCode)
                                        QR • {{ $submission->qrCode->name }}
                                    @elseif ($submission->campaignMessage)
                                        Campaign • {{ $submission->campaignMessage->campaign?->name ?? 'Email campaign' }}
                                    @else
                                        Direct
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">{{ $submission->rating }} / 5</td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    <span class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] {{ in_array($submission->status, ['resolved', 'closed'], true) ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $submission->statusLabel() }}
                                    </span>
                                    @if ($submission->follow_up_due_at)
                                        <p class="mt-2 text-xs text-stone-500">Follow up due {{ $submission->follow_up_due_at->format('Y-m-d') }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <a href="{{ route('feedback.show', $submission) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                {{ $feedback->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
