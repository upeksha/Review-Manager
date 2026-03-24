<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $business->name }} Review</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 text-white">
        <div class="flex min-h-screen items-center justify-center bg-[radial-gradient(circle_at_top,_rgba(255,255,255,0.14),_transparent_22%),linear-gradient(180deg,_#111827,_#0f172a)] px-5 py-10">
            <div class="w-full max-w-lg rounded-[2rem] bg-white p-8 text-center text-stone-900 shadow-2xl">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full text-2xl font-semibold text-white" style="background-color: {{ $business->brand_color ?: '#111827' }}">
                    {{ \Illuminate\Support\Str::of($business->name)->explode(' ')->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}
                </div>
                <h1 class="mt-6 text-3xl font-semibold">{{ $business->name }}</h1>
                <p class="mt-3 text-base text-stone-600">How was your experience?</p>

                <form method="POST" action="{{ $ratingAction }}" class="mt-8 grid grid-cols-5 gap-3">
                    @csrf
                    @for ($rating = 1; $rating <= 5; $rating++)
                        <button name="rating" value="{{ $rating }}" class="rounded-2xl border border-stone-200 bg-stone-50 px-3 py-4 text-lg font-semibold text-stone-900 transition hover:-translate-y-0.5 hover:border-amber-300 hover:bg-amber-50 hover:text-amber-700">
                            {{ $rating }}<span class="block text-sm">★</span>
                        </button>
                    @endfor
                </form>

                <p class="mt-6 text-sm text-stone-500">Your feedback helps {{ $business->name }} improve and serve customers better.</p>
            </div>
        </div>
    </body>
</html>
