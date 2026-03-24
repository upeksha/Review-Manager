<div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
    @php
        $campaignType = old('type', $campaign?->type ?? $campaignType ?? 'review_request');
        $recipientMode = old('recipient_mode', $campaign?->config['recipient_mode'] ?? ($campaignType === 'win_back' ? 'inactive_60' : 'selected'));
        $selectedIds = collect(old('customer_ids', $campaign?->config['customer_ids'] ?? []))->map(fn ($id) => (int) $id)->all();
    @endphp

    <form method="POST" action="{{ $action }}" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <input type="hidden" name="type" value="{{ $campaignType }}" />

        <div class="grid gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="name" value="Campaign name" />
                <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $campaign?->name)" :placeholder="$campaignType === 'win_back' ? 'Spring comeback offer' : 'April review follow-up'" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="subject" value="Email subject" />
                <x-text-input id="subject" name="subject" type="text" class="mt-2 block w-full" :value="old('subject', $campaign?->subject ?? $defaultSubject)" />
                <x-input-error :messages="$errors->get('subject')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="body" value="Email body" />
            <textarea id="body" name="body" rows="8" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">{{ old('body', $campaign?->body ?? $defaultBody) }}</textarea>
            <p class="mt-2 text-sm text-stone-500">
                @if ($campaignType === 'win_back')
                    Use `{business_name}`, `{customer_name}`, `{offer_text}`, and `{comeback_link}`.
                @else
                    Use `{business_name}`, `{customer_name}`, and `{review_link}`.
                @endif
            </p>
            <x-input-error :messages="$errors->get('body')" class="mt-2" />
        </div>

        @if ($campaignType === 'win_back')
            <div class="mt-4 grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="offer_text" value="Offer or comeback message" />
                    <textarea id="offer_text" name="offer_text" rows="4" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">{{ old('offer_text', $campaign?->config['offer_text'] ?? 'Book your next visit and mention this email for a warm welcome back.') }}</textarea>
                    <x-input-error :messages="$errors->get('offer_text')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="destination_url" value="CTA destination URL" />
                    <x-text-input id="destination_url" name="destination_url" type="url" class="mt-2 block w-full" :value="old('destination_url', $campaign?->config['destination_url'] ?? '')" placeholder="https://yourbusiness.com/book" />
                    <p class="mt-2 text-sm text-stone-500">Leave blank to show a branded fallback page with your comeback message.</p>
                    <x-input-error :messages="$errors->get('destination_url')" class="mt-2" />
                </div>
            </div>
        @endif

        <div class="mt-8 rounded-[1.5rem] border border-stone-200 bg-stone-50 p-6">
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Recipients</p>

            @if ($campaignType === 'win_back')
                <div class="mt-4 space-y-4">
                    @foreach ([30, 60, 90] as $days)
                        <label class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4">
                            <input type="radio" name="recipient_mode" value="inactive_{{ $days }}" @checked($recipientMode === "inactive_{$days}") class="mt-1 border-stone-300 text-stone-900 focus:ring-stone-500" />
                            <span>
                                <span class="block font-medium text-stone-900">Inactive {{ $days }}+ days</span>
                                <span class="mt-1 block text-sm text-stone-600">Includes customers with a valid email, no opt-out, no archive, and a last visit older than {{ $days }} days.</span>
                            </span>
                        </label>
                    @endforeach
                </div>
            @else
                <div class="mt-4 space-y-4">
                    <label class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4">
                        <input type="radio" name="recipient_mode" value="selected" @checked($recipientMode === 'selected') class="mt-1 border-stone-300 text-stone-900 focus:ring-stone-500" />
                        <span>
                            <span class="block font-medium text-stone-900">Select individual customers</span>
                            <span class="mt-1 block text-sm text-stone-600">Choose exactly who should receive this request.</span>
                        </span>
                    </label>

                    <label class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4">
                        <input type="radio" name="recipient_mode" value="all_active" @checked($recipientMode === 'all_active') class="mt-1 border-stone-300 text-stone-900 focus:ring-stone-500" />
                        <span>
                            <span class="block font-medium text-stone-900">Send to all active customers</span>
                            <span class="mt-1 block text-sm text-stone-600">Includes non-archived, non-opted-out customers with a valid email address.</span>
                        </span>
                    </label>
                </div>

                <x-input-error :messages="$errors->get('customer_ids')" class="mt-3" />

                <div class="mt-6 grid gap-3 md:grid-cols-2">
                    @forelse ($activeCustomers as $customer)
                        <label class="flex items-start gap-3 rounded-2xl border border-stone-200 bg-white p-4">
                            <input type="checkbox" name="customer_ids[]" value="{{ $customer->id }}" @checked(in_array($customer->id, $selectedIds, true)) class="mt-1 rounded border-stone-300 text-stone-900 focus:ring-stone-500" />
                            <span>
                                <span class="block font-medium text-stone-900">{{ $customer->fullName() }}</span>
                                <span class="mt-1 block text-sm text-stone-600">{{ $customer->email }}</span>
                            </span>
                        </label>
                    @empty
                        <p class="text-sm text-stone-600">No eligible customers are available yet. Add customers with a valid email address first.</p>
                    @endforelse
                </div>
            @endif

            <x-input-error :messages="$errors->get('recipient_mode')" class="mt-3" />
        </div>

        <div class="mt-8 flex items-center justify-between">
            <a href="{{ route('dashboard.campaigns') }}" class="text-sm font-medium text-stone-600 transition hover:text-stone-900">Back</a>
            <button type="submit" class="rounded-full bg-stone-950 px-6 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                Save draft
            </button>
        </div>
    </form>
</div>
