<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Settings</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Business settings</h2>
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        @if (session('status'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                Business settings updated successfully.
            </div>
        @endif

        <form method="POST" action="{{ route('dashboard.settings.update') }}" enctype="multipart/form-data" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
            @csrf
            @method('PUT')

            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <x-input-label for="name" value="Business name" />
                    <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name', $business->name)" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
                <div>
                    <x-input-label for="timezone" value="Timezone" />
                    <select id="timezone" name="timezone" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">
                        @foreach ($timezones as $timezone)
                            <option value="{{ $timezone }}" @selected(old('timezone', $business->timezone) === $timezone)>{{ $timezone }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('timezone')" class="mt-2" />
                </div>
            </div>

            <div class="mt-4">
                <x-input-label for="google_review_url" value="Google review URL" />
                <x-text-input id="google_review_url" name="google_review_url" type="url" class="mt-2 block w-full" :value="old('google_review_url', $business->google_review_url)" />
                <x-input-error :messages="$errors->get('google_review_url')" class="mt-2" />
            </div>

            <div class="mt-4 grid gap-4 md:grid-cols-[0.6fr_0.4fr]">
                <div>
                    <x-input-label for="brand_color" value="Brand color" />
                    <div class="mt-2 flex items-center gap-3">
                        <input type="color" value="{{ old('brand_color', $business->brand_color ?: '#111827') }}" class="h-12 w-16 rounded-xl border border-stone-300 bg-white p-1" oninput="document.getElementById('brand_color').value = this.value" />
                        <x-text-input id="brand_color" name="brand_color" type="text" class="block w-full" :value="old('brand_color', $business->brand_color)" placeholder="#111827" />
                    </div>
                    <x-input-error :messages="$errors->get('brand_color')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="logo" value="Logo" />
                    <input id="logo" name="logo" type="file" class="mt-2 block w-full rounded-2xl border border-stone-300 bg-white px-4 py-3 text-sm" accept="image/*" />
                    <x-input-error :messages="$errors->get('logo')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 rounded-[1.5rem] border border-stone-200 bg-stone-50 p-6">
                <p class="text-sm font-medium text-stone-900">Current branding preview</p>
                <div class="mt-4 flex items-center gap-4">
                    @if ($business->logo_url)
                        <img src="{{ $business->logo_url }}" alt="{{ $business->name }} logo" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-stone-200" />
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl text-xl font-semibold text-white" style="background-color: {{ $business->brand_color ?: '#111827' }}">
                            {{ \Illuminate\Support\Str::of($business->name)->explode(' ')->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}
                        </div>
                    @endif

                    <div>
                        <p class="font-medium text-stone-900">{{ $business->name }}</p>
                        <p class="mt-1 text-sm text-stone-600">{{ $business->timezone }}</p>
                        @if ($business->logo_path)
                            <label class="mt-2 inline-flex items-center gap-2 text-sm text-stone-600">
                                <input type="checkbox" name="remove_logo" value="1" class="rounded border-stone-300 text-stone-900 focus:ring-stone-500" />
                                Remove current logo
                            </label>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end">
                <button type="submit" class="rounded-full bg-stone-950 px-6 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                    Save settings
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
