<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title ?? 'QR Unavailable' }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-100 text-stone-900">
        <div class="flex min-h-screen items-center justify-center px-5 py-10">
            <div class="w-full max-w-lg rounded-[2rem] border border-stone-200 bg-white p-8 text-center shadow-lg">
                <h1 class="text-3xl font-semibold">{{ $title ?? 'This QR code is unavailable' }}</h1>
                <p class="mt-4 text-sm leading-6 text-stone-600">{{ $message ?? 'The link may be inactive, expired, or entered incorrectly.' }}</p>
            </div>
        </div>
    </body>
</html>
