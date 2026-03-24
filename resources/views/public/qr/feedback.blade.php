<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $business->name }} Private Feedback</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-100 text-stone-900">
        <div class="mx-auto flex min-h-screen max-w-2xl items-center px-5 py-10">
            <form method="POST" action="{{ $feedbackAction }}" class="w-full rounded-[2rem] border border-stone-200 bg-white p-8 shadow-lg">
                @csrf
                <input type="hidden" name="rating_event_id" value="{{ $ratingEvent->id }}">

                <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Private feedback</p>
                <h1 class="mt-3 text-3xl font-semibold text-stone-900">{{ $business->name }}</h1>
                <p class="mt-3 text-sm leading-6 text-stone-600">Thanks for telling us. Your {{ $ratingEvent->rating }} star response stays private and goes directly to the business owner.</p>

                <div class="mt-6 grid gap-4 sm:grid-cols-2">
                    <div>
                        <x-input-label for="name" value="Name (optional)" />
                        <x-text-input id="name" name="name" type="text" class="mt-2 block w-full" :value="old('name')" />
                    </div>
                    <div>
                        <x-input-label for="email" value="Email (optional)" />
                        <x-text-input id="email" name="email" type="email" class="mt-2 block w-full" :value="old('email')" />
                    </div>
                </div>

                <div class="mt-4">
                    <x-input-label for="phone" value="Phone (optional)" />
                    <x-text-input id="phone" name="phone" type="text" class="mt-2 block w-full" :value="old('phone')" />
                </div>

                <div class="mt-4">
                    <x-input-label for="message" value="What happened?" />
                    <textarea id="message" name="message" rows="5" class="mt-2 block w-full rounded-2xl border-stone-300 bg-white shadow-sm focus:border-stone-500 focus:ring-stone-500">{{ old('message') }}</textarea>
                    <x-input-error :messages="$errors->get('message')" class="mt-2" />
                </div>

                <div class="mt-8 flex justify-end">
                    <button type="submit" class="rounded-full bg-stone-950 px-6 py-3 text-sm font-medium text-white transition hover:bg-stone-800">
                        Send private feedback
                    </button>
                </div>
            </form>
        </div>
    </body>
</html>
