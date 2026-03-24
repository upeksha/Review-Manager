<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Campaigns</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Create {{ $campaignType === 'win_back' ? 'win-back' : 'review request' }} campaign</h2>
        </div>
    </x-slot>

    @include('campaigns.partials.form', ['action' => route('campaigns.store'), 'method' => 'POST'])
</x-app-layout>
