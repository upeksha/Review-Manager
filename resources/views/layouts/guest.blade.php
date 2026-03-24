<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'ReviewPilot QR') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-stone-100 font-sans text-stone-900 antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-[radial-gradient(circle_at_top,_rgba(251,191,36,0.18),_transparent_26%),linear-gradient(180deg,_#f5f5f4,_#fafaf9)] px-4 py-8">
            <div>
                <a href="/">
                    <x-application-logo class="h-12 w-auto" />
                </a>
            </div>

            <div class="mt-6 w-full overflow-hidden rounded-[2rem] border border-stone-200 bg-white px-6 py-6 shadow-lg shadow-stone-200/60 sm:max-w-xl">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
