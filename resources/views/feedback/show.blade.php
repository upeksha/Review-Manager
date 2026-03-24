<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Feedback</p>
                <h2 class="mt-2 text-3xl font-semibold text-stone-900">Feedback details</h2>
            </div>
            <a href="{{ route('dashboard.feedback') }}" class="rounded-full border border-stone-200 px-4 py-2 text-sm font-medium text-stone-700 transition hover:border-stone-300 hover:text-stone-950">Back to inbox</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Feedback workflow updated.
            </div>
        @endif

        <section class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr]">
            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Customer message</h3>
                <div class="mt-5 rounded-2xl bg-stone-50 p-5">
                    <p class="whitespace-pre-line text-sm leading-7 text-stone-700">{{ $feedback->message }}</p>
                </div>

                <div class="mt-6 rounded-2xl bg-stone-50 p-5">
                    <h4 class="text-sm font-semibold uppercase tracking-[0.16em] text-stone-500">Internal notes</h4>
                    <p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-700">{{ $feedback->internal_notes ?: 'No internal notes added yet.' }}</p>
                </div>
            </div>

            <div class="rounded-[1.75rem] border border-stone-200 bg-white p-6">
                <h3 class="text-lg font-semibold text-stone-900">Details</h3>
                <div class="mt-5 space-y-3 text-sm text-stone-600">
                    <p><span class="font-medium text-stone-900">Customer:</span> {{ $feedback->name ?: $feedback->customer?->fullName() ?: 'Anonymous customer' }}</p>
                    <p><span class="font-medium text-stone-900">Email:</span> {{ $feedback->email ?: $feedback->customer?->email ?: 'Not provided' }}</p>
                    <p><span class="font-medium text-stone-900">Phone:</span> {{ $feedback->phone ?: $feedback->customer?->phone ?: 'Not provided' }}</p>
                    <p><span class="font-medium text-stone-900">Rating:</span> {{ $feedback->rating }} / 5</p>
                    <p><span class="font-medium text-stone-900">Submitted:</span> {{ $feedback->created_at->format('Y-m-d H:i') }}</p>
                    <p><span class="font-medium text-stone-900">Status:</span> {{ $feedback->statusLabel() }}</p>
                    <p><span class="font-medium text-stone-900">Follow-up status:</span> {{ $feedback->follow_up_status ? ($followUpOptions[$feedback->follow_up_status] ?? $feedback->follow_up_status) : 'Not set' }}</p>
                    <p><span class="font-medium text-stone-900">Follow-up due:</span> {{ $feedback->follow_up_due_at?->format('Y-m-d H:i') ?? 'Not set' }}</p>
                    <p><span class="font-medium text-stone-900">Last contacted:</span> {{ $feedback->last_contacted_at?->format('Y-m-d H:i') ?? 'Not set' }}</p>
                    <p><span class="font-medium text-stone-900">Source:</span>
                        @if ($feedback->qrCode)
                            QR • {{ $feedback->qrCode->name }}
                        @elseif ($feedback->campaignMessage)
                            Campaign • {{ $feedback->campaignMessage->campaign?->name ?? 'Email campaign' }}
                        @else
                            Direct
                        @endif
                    </p>
                </div>

                <form method="POST" action="{{ route('feedback.update', $feedback) }}" class="mt-6 space-y-4">
                    @csrf
                    @method('PUT')
                    <div>
                        <label for="status" class="text-sm font-medium text-stone-700">Workflow status</label>
                        <select id="status" name="status" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                            @foreach ($statusOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $feedback->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="follow_up_status" class="text-sm font-medium text-stone-700">Follow-up status</label>
                        <select id="follow_up_status" name="follow_up_status" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                            <option value="">Not set</option>
                            @foreach ($followUpOptions as $key => $label)
                                <option value="{{ $key }}" @selected(old('follow_up_status', $feedback->follow_up_status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="follow_up_due_at" class="text-sm font-medium text-stone-700">Follow-up due</label>
                        <input id="follow_up_due_at" name="follow_up_due_at" type="datetime-local" value="{{ old('follow_up_due_at', $feedback->follow_up_due_at?->format('Y-m-d\\TH:i')) }}" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500" />
                    </div>

                    <div>
                        <label for="last_contacted_at" class="text-sm font-medium text-stone-700">Last contacted</label>
                        <input id="last_contacted_at" name="last_contacted_at" type="datetime-local" value="{{ old('last_contacted_at', $feedback->last_contacted_at?->format('Y-m-d\\TH:i')) }}" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500" />
                    </div>

                    <div>
                        <label for="internal_notes" class="text-sm font-medium text-stone-700">Internal notes</label>
                        <textarea id="internal_notes" name="internal_notes" rows="6" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">{{ old('internal_notes', $feedback->internal_notes) }}</textarea>
                    </div>

                    <button type="submit" class="rounded-full bg-stone-950 px-5 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                        Save workflow details
                    </button>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
