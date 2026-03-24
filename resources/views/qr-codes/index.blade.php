<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">QR Codes</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">Manage your review QR codes</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <span class="rounded-full border border-stone-200 bg-white px-4 py-2 text-sm text-stone-600">
                    {{ $qrCodes->count() }} / {{ $business->limit('max_qr_codes') }} in use
                </span>
                <a href="{{ route('qr-codes.create') }}" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                    Create QR code
                </a>
            </div>
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        @if (! $canCreate)
            <div class="mb-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                You have reached the {{ $business->planDefinition()->name }} plan limit for QR codes. Upgrade to add more.
            </div>
        @endif

        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                QR code update saved successfully.
            </div>
        @endif

        @if ($errors->has('delete'))
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first('delete') }}
            </div>
        @endif

        @forelse ($qrCodes as $qrCode)
            <div class="mb-4 rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h3 class="text-xl font-semibold text-stone-900">{{ $qrCode->name }}</h3>
                            <span class="rounded-full px-3 py-1 text-xs font-medium uppercase tracking-[0.18em] {{ $qrCode->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-stone-200 text-stone-600' }}">
                                {{ $qrCode->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <p class="mt-2 text-sm text-stone-500">{{ $qrCode->publicUrl() }}</p>
                        <div class="mt-4 flex flex-wrap gap-4 text-sm text-stone-600">
                            <span>{{ $qrCode->scans_count }} scans</span>
                            <span>{{ $qrCode->rating_events_count }} ratings</span>
                            <span>{{ $qrCode->feedback_submissions_count }} private feedback submissions</span>
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('qr-codes.download.png', $qrCode) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">
                            PNG
                        </a>
                        <a href="{{ route('qr-codes.download.svg', $qrCode) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">
                            SVG
                        </a>
                        <a href="{{ route('qr-codes.edit', $qrCode) }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">
                            Edit
                        </a>
                        <form method="POST" action="{{ route('qr-codes.toggle', $qrCode) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">
                                {{ $qrCode->is_active ? 'Deactivate' : 'Activate' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('qr-codes.destroy', $qrCode) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-full border border-rose-200 px-4 py-2 text-sm font-medium text-rose-700 transition hover:border-rose-300 hover:text-rose-800">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="rounded-[1.75rem] border border-dashed border-stone-300 bg-white p-10 text-center">
                <p class="text-sm uppercase tracking-[0.2em] text-stone-400">No QR codes yet</p>
                <h3 class="mt-3 text-2xl font-semibold text-stone-900">Create your first in-store review QR code</h3>
                <p class="mx-auto mt-3 max-w-2xl text-sm leading-6 text-stone-600">
                    Start with a simple placement like Front Desk or Mirror. The public review page is generated automatically.
                </p>
                <a href="{{ route('qr-codes.create') }}" class="mt-8 inline-flex rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                    Create QR code
                </a>
            </div>
        @endforelse
    </div>
</x-app-layout>
