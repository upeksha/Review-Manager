<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">QR Codes</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Create a QR code</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('qr-codes.store') }}" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            @csrf
            <div>
                <x-input-label for="name" value="QR code name" />
                <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name')" placeholder="Front Desk" required autofocus />
                <p class="mt-2 text-sm text-stone-500">Use a clear placement name like Front Desk, Mirror, or Window.</p>
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('dashboard.qr-codes') }}" class="text-sm font-medium text-stone-600 transition hover:text-stone-900">Back</a>
                <x-primary-button class="rounded-full px-6 py-3">Create QR code</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
