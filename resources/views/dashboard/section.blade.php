<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">{{ $title }}</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">{{ $title }}</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="rounded-[1.75rem] border border-dashed border-stone-300 bg-white p-10 text-center">
            <p class="text-sm uppercase tracking-[0.2em] text-stone-400">Phase 1 scaffold</p>
            <h3 class="mt-3 text-2xl font-semibold text-stone-900">{{ $title }} is ready for implementation</h3>
            <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                The navigation, layout, and route structure are in place so we can build {{ \Illuminate\Support\Str::lower($title) }} next without reworking the shell.
            </p>
            <div class="mt-8 rounded-2xl bg-stone-50 p-6 text-left">
                <p class="text-sm font-medium text-stone-900">Business context</p>
                <p class="mt-2 text-sm text-stone-600">Current business: {{ $business->name }}</p>
                <p class="mt-2 text-sm text-stone-600">Current plan: {{ $business->planDefinition()->name }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
