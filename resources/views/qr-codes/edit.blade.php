<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">QR Codes</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Edit {{ $qrCode->name }}</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('qr-codes.update', $qrCode) }}" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            @csrf
            @method('PUT')
            <div>
                <x-input-label for="name" value="QR code name" />
                <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $qrCode->name)" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-6 rounded-2xl bg-stone-50 p-5 text-sm text-stone-600">
                <p>Public URL</p>
                <p class="mt-2 break-all font-medium text-stone-900">{{ $qrCode->publicUrl() }}</p>
            </div>

            <div class="mt-8 flex items-center justify-between">
                <a href="{{ route('dashboard.qr-codes') }}" class="text-sm font-medium text-stone-600 transition hover:text-stone-900">Back</a>
                <x-primary-button class="rounded-full px-6 py-3">Save changes</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
