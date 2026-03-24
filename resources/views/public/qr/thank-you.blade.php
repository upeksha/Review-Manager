<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Thank You</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 text-white">
        <div class="flex min-h-screen items-center justify-center px-5 py-10">
            <div class="w-full max-w-lg rounded-[2rem] bg-white p-8 text-center text-stone-900 shadow-2xl">
                <h1 class="text-3xl font-semibold">Thank you</h1>
                <p class="mt-4 text-sm leading-6 text-stone-600">Your feedback has been shared privately with {{ $business->name }}.</p>
            </div>
        </div>
    </body>
</html>
