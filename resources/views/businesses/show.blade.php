<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Business</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">{{ $business->name }}</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if ($business->logo_url)
                        <img src="{{ $business->logo_url }}" alt="{{ $business->name }} logo" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-stone-200" />
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl text-xl font-semibold text-white" style="background-color: {{ $business->brand_color ?: '#111827' }}">
                            {{ \Illuminate\Support\Str::of($business->name)->explode(' ')->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}
                        </div>
                    @endif
                    <div>
                        <p class="text-sm text-stone-500">Business profile</p>
                        <p class="mt-1 text-lg font-medium text-stone-900">{{ $business->name }}</p>
                    </div>
                </div>

                <a href="{{ route('dashboard.settings') }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Edit settings</a>
            </div>

            <dl class="mt-8 grid gap-6">
                <div>
                    <dt class="text-sm text-stone-500">Plan</dt>
                    <dd class="mt-2 text-lg font-medium text-stone-900">{{ $business->planDefinition()->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-500">Google review URL</dt>
                    <dd class="mt-2 break-all text-sm text-stone-900">{{ $business->google_review_url }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-500">QR code limit</dt>
                    <dd class="mt-2 text-sm text-stone-900">{{ $business->limit('max_qr_codes') }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-500">Timezone</dt>
                    <dd class="mt-2 text-sm text-stone-900">{{ $business->timezone }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-stone-500">Brand color</dt>
                    <dd class="mt-2 text-sm text-stone-900">{{ $business->brand_color ?: 'Not set' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-app-layout>
