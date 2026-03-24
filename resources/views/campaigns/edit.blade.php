<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Campaigns</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Edit {{ $campaign->typeLabel() }} draft</h2>
        </div>
    </x-slot>

    @include('campaigns.partials.form', ['action' => route('campaigns.update', $campaign), 'method' => 'PUT'])
</x-app-layout>
