<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Customers</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">Manage your customers</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm text-stone-600">{{ $usage }} / {{ $limit }} customers used</span>
                <a href="{{ route('customers.import.form') }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Import CSV</a>
                <a href="{{ route('customers.create') }}" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Add customer</a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Customer update saved successfully.
            </div>
        @endif

        @if ($errors->has('customer_limit'))
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                {{ $errors->first('customer_limit') }}
            </div>
        @endif

        <form method="GET" action="{{ route('customers.index') }}" class="mb-6 grid gap-4 rounded-[1.75rem] border border-stone-200 bg-white p-6 md:grid-cols-[1fr_auto_auto]">
            <div>
                <x-input-label for="search" value="Search" />
                <x-text-input id="search" name="search" type="text" class="mt-2 block w-full" :value="$search" placeholder="Name, email, or phone" />
            </div>
            <div>
                <x-input-label for="filter" value="Filter" />
                <select id="filter" name="filter" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                    <option value="all" @selected($filter === 'all')>All</option>
                    <option value="recent" @selected($filter === 'recent')>Recent</option>
                    <option value="inactive" @selected($filter === 'inactive')>Inactive</option>
                    <option value="opted-out" @selected($filter === 'opted-out')>Opted out</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Apply</button>
            </div>
        </form>

        @if ($customers->count() === 0)
            <div class="rounded-[1.75rem] border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="text-sm uppercase tracking-[0.2em] text-stone-400">No customers yet</p>
                <h3 class="mt-3 text-2xl font-semibold text-stone-900">Start your customer list</h3>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-stone-600">Add customers one by one or import a CSV using the supported header format.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-[1.75rem] border border-stone-200 bg-white">
                <table class="min-w-full divide-y divide-stone-200">
                    <thead class="bg-stone-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Customer</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Contact</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Last visit</th>
                            <th class="px-6 py-4 text-left text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Status</th>
                            <th class="px-6 py-4 text-right text-xs font-medium uppercase tracking-[0.2em] text-stone-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach ($customers as $customer)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-medium text-stone-900">{{ $customer->fullName() }}</p>
                                    @if ($customer->tags)
                                        <p class="mt-1 text-sm text-stone-500">{{ implode(', ', $customer->tags) }}</p>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    <div>{{ $customer->email ?: 'No email' }}</div>
                                    <div class="mt-1">{{ $customer->phone ?: 'No phone' }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    {{ $customer->last_visit_at?->format('Y-m-d') ?: 'Not set' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-stone-600">
                                    @if ($customer->opted_out_at)
                                        <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-rose-700">Opted out</span>
                                    @elseif ($customer->last_visit_at && $customer->last_visit_at->lt(now()->subDays(config('customers.inactive_days'))))
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-amber-700">Inactive</span>
                                    @else
                                        <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] text-emerald-700">Active</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-3">
                                        <a href="{{ route('customers.edit', $customer) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Edit</a>
                                        <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:text-rose-800">Archive</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $customers->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
