<div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
    <form method="POST" action="{{ $action }}" class="rounded-[1.75rem] border border-stone-200 bg-white p-8">
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="first_name" value="First name" />
                <x-text-input id="first_name" name="first_name" type="text" class="mt-2 block w-full" :value="old('first_name', $customer?->first_name)" />
            </div>
            <div>
                <x-input-label for="last_name" value="Last name" />
                <x-text-input id="last_name" name="last_name" type="text" class="mt-2 block w-full" :value="old('last_name', $customer?->last_name)" />
            </div>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email', $customer?->email)" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>
            <div>
                <x-input-label for="phone" value="Phone" />
                <x-text-input id="phone" name="phone" type="text" class="mt-2 block w-full" :value="old('phone', $customer?->phone)" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>
        </div>

        <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="last_visit_at" value="Last visit date" />
                <x-text-input id="last_visit_at" name="last_visit_at" type="date" class="mt-2 block w-full" :value="old('last_visit_at', $customer?->last_visit_at?->format('Y-m-d'))" />
            </div>
            <div>
                <x-input-label for="tags" value="Tags" />
                <x-text-input id="tags" name="tags" type="text" class="mt-2 block w-full" :value="old('tags', $customer?->tags ? implode(', ', $customer->tags) : '')" placeholder="vip, regular" />
            </div>
        </div>

        <div class="mt-4">
            <x-input-label for="notes" value="Notes" />
            <textarea id="notes" name="notes" rows="4" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">{{ old('notes', $customer?->notes) }}</textarea>
        </div>

        <label class="mt-4 flex items-center gap-3 text-sm text-stone-700">
            <input type="checkbox" name="opted_out" value="1" @checked(old('opted_out', $customer?->opted_out_at !== null)) class="rounded border-stone-300 text-stone-900 shadow-sm focus:ring-stone-500" />
            Mark as opted out
        </label>

        <div class="mt-8 flex items-center justify-between">
            <a href="{{ route('customers.index') }}" class="text-sm font-medium text-stone-600 transition hover:text-stone-900">Back</a>
            <button type="submit" class="rounded-full bg-stone-950 px-6 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                Save customer
            </button>
        </div>
    </form>
</div>
