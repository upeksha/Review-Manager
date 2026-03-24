<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Customers</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Import customers from CSV</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            <p class="text-sm text-stone-600">Supported headers: <code>first_name,last_name,email,phone,last_visit_at,tags,notes</code></p>
            <p class="mt-2 text-sm text-stone-600">Optional columns may be omitted. At least one of `email` or `phone` must be present in the file.</p>
        </div>

        <form method="POST" action="{{ route('customers.import') }}" enctype="multipart/form-data" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            @csrf
            <div>
                <x-input-label for="csv" value="CSV file" />
                <input id="csv" name="csv" type="file" class="mt-2 block w-full rounded-2xl border border-stone-300 bg-white px-4 py-3 text-sm" accept=".csv,text/csv,.txt" required />
                <x-input-error :messages="$errors->get('csv')" class="mt-2" />
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="rounded-full bg-stone-950 px-6 py-3 text-sm font-medium text-white transition hover:bg-stone-800">Import customers</button>
            </div>
        </form>

        @if ($summary)
            <div class="rounded-[1.75rem] border {{ $summary['rejected'] ? 'border-amber-200 bg-amber-50' : 'border-emerald-200 bg-emerald-50' }} p-8">
                <h3 class="text-lg font-semibold text-stone-900">Import summary</h3>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <div>
                        <p class="text-sm text-stone-500">Rows processed</p>
                        <p class="mt-1 text-2xl font-semibold text-stone-900">{{ $summary['rows_processed'] }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-stone-500">Rows imported</p>
                        <p class="mt-1 text-2xl font-semibold text-stone-900">{{ $summary['rows_imported'] }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-stone-500">Rows skipped</p>
                        <p class="mt-1 text-2xl font-semibold text-stone-900">{{ $summary['rows_skipped'] }}</p>
                    </div>
                </div>

                @if (! empty($summary['errors']))
                    <div class="mt-6 rounded-2xl bg-white/70 p-5">
                        <p class="text-sm font-medium text-stone-900">Details</p>
                        <ul class="mt-3 space-y-2 text-sm text-stone-700">
                            @foreach ($summary['errors'] as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        @endif
    </div>
</x-app-layout>
