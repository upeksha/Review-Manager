<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <p class="text-sm font-medium uppercase tracking-[0.25em] text-amber-600">Onboarding</p>
            <h1 class="mt-3 text-3xl font-semibold text-stone-900">Set up your business</h1>
            <p class="mt-3 text-sm leading-6 text-stone-600">
                Add the essentials so ReviewPilot QR can generate the right dashboard, plan limits, and future billing setup for your account.
            </p>
        </div>

        <form method="POST" action="{{ route('onboarding.store') }}" class="space-y-6 rounded-[2rem] border border-stone-200 bg-white p-8 shadow-sm">
            @csrf

            <div>
                <x-input-label for="name" value="Business name" />
                <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name')" required autofocus />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="google_review_url" value="Google review URL" />
                <x-text-input
                    id="google_review_url"
                    name="google_review_url"
                    type="url"
                    class="mt-2 block w-full"
                    :value="old('google_review_url')"
                    required
                    placeholder="https://search.google.com/local/writereview?placeid=..."
                />
                <p class="mt-2 text-sm text-stone-500">Use your direct Google review link so future QR codes can send customers to the correct destination.</p>
                <x-input-error :messages="$errors->get('google_review_url')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="timezone" value="Timezone" />
                <select id="timezone" name="timezone" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500" required>
                    @foreach (timezone_identifiers_list() as $timezone)
                        <option value="{{ $timezone }}" @selected(old('timezone', config('app.timezone')) === $timezone)>{{ $timezone }}</option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-stone-500">Used for future reporting, scheduling, and customer-facing timing.</p>
                <x-input-error :messages="$errors->get('timezone')" class="mt-2" />
            </div>

            <div class="rounded-2xl border border-stone-200 bg-stone-50 p-5">
                <p class="text-sm font-medium text-stone-900">Starting plan</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-stone-200 bg-white p-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-stone-400">Free</p>
                        <ul class="mt-3 space-y-2 text-sm text-stone-600">
                            <li>100 customers</li>
                            <li>1 QR code</li>
                            <li>No email campaigns</li>
                            <li>ReviewPilot branding stays visible</li>
                        </ul>
                    </div>
                    <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-amber-700">Growth</p>
                        <ul class="mt-3 space-y-2 text-sm text-stone-700">
                            <li>1,000 customers</li>
                            <li>5 QR codes</li>
                            <li>Email campaigns enabled</li>
                            <li>Branding removal included</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-end">
                <x-primary-button class="rounded-full px-6 py-3">
                    Finish setup
                </x-primary-button>
            </div>
        </form>
    </div>
</x-guest-layout>
