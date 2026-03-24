<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'ReviewPilot QR') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-stone-950 text-stone-100">
        <div class="relative overflow-hidden">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,_rgba(251,191,36,0.22),_transparent_34%),radial-gradient(circle_at_80%_20%,_rgba(14,165,233,0.16),_transparent_30%),linear-gradient(180deg,_#0c0a09,_#1c1917_55%,_#0c0a09)]"></div>

            <div class="relative mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-8 lg:px-10">
                <header class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <x-application-logo class="h-10 w-auto" />
                    </a>

                    <div class="flex items-center gap-3 text-sm">
                        @auth
                            <a href="{{ route('dashboard') }}" class="rounded-full border border-white/15 px-4 py-2 text-stone-100 transition hover:border-amber-300/50 hover:text-amber-200">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="rounded-full border border-white/15 px-4 py-2 text-stone-100 transition hover:border-amber-300/50 hover:text-amber-200">Sign in</a>
                            <a href="{{ route('register') }}" class="rounded-full bg-amber-400 px-4 py-2 font-medium text-stone-950 transition hover:bg-amber-300">Start free</a>
                        @endauth
                    </div>
                </header>

                <main class="grid flex-1 items-center gap-16 py-16 lg:grid-cols-[1.1fr_0.9fr] lg:py-24">
                    <section class="max-w-2xl">
                        <p class="mb-5 inline-flex rounded-full border border-amber-300/20 bg-white/5 px-4 py-2 text-sm text-amber-100">
                            Professional review growth for local businesses
                        </p>
                        <h1 class="max-w-3xl text-5xl font-semibold tracking-tight text-white sm:text-6xl">
                            Launch branded QR review funnels without the agency overhead.
                        </h1>
                        <p class="mt-6 max-w-xl text-lg leading-8 text-stone-300">
                            ReviewPilot QR helps service businesses collect more Google reviews, manage customers, and grow into campaigns from one clean dashboard.
                        </p>

                        <div class="mt-10 flex flex-wrap gap-4">
                            <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="rounded-full bg-amber-400 px-6 py-3 font-medium text-stone-950 transition hover:bg-amber-300">
                                {{ auth()->check() ? 'Open dashboard' : 'Create free account' }}
                            </a>
                            <a href="#plans" class="rounded-full border border-white/15 px-6 py-3 font-medium text-stone-100 transition hover:border-sky-300/50 hover:text-sky-200">
                                View plans
                            </a>
                        </div>
                    </section>

                    <section class="rounded-[2rem] border border-white/10 bg-white/6 p-6 shadow-2xl shadow-black/30 backdrop-blur">
                        <div class="rounded-[1.5rem] bg-stone-950/70 p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm uppercase tracking-[0.24em] text-stone-400">Overview</p>
                                    <h2 class="mt-2 text-2xl font-semibold text-white">ReviewPilot QR</h2>
                                </div>
                                <span class="rounded-full border border-emerald-400/25 bg-emerald-400/10 px-3 py-1 text-sm text-emerald-200">Free plan</span>
                            </div>

                            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                                <div class="rounded-2xl border border-white/8 bg-white/5 p-5">
                                    <p class="text-sm text-stone-400">Customers tracked</p>
                                    <p class="mt-3 text-3xl font-semibold text-white">100</p>
                                    <p class="mt-2 text-sm text-stone-300">Free plan limit ready from day one.</p>
                                </div>
                                <div class="rounded-2xl border border-white/8 bg-white/5 p-5">
                                    <p class="text-sm text-stone-400">QR funnels</p>
                                    <p class="mt-3 text-3xl font-semibold text-white">1</p>
                                    <p class="mt-2 text-sm text-stone-300">Simple starter setup for one location.</p>
                                </div>
                                <div class="rounded-2xl border border-white/8 bg-white/5 p-5">
                                    <p class="text-sm text-stone-400">Campaigns</p>
                                    <p class="mt-3 text-3xl font-semibold text-white">Upgrade</p>
                                    <p class="mt-2 text-sm text-stone-300">Email campaigns unlock on Growth.</p>
                                </div>
                                <div class="rounded-2xl border border-white/8 bg-white/5 p-5">
                                    <p class="text-sm text-stone-400">Branding control</p>
                                    <p class="mt-3 text-3xl font-semibold text-white">Growth</p>
                                    <p class="mt-2 text-sm text-stone-300">Remove ReviewPilot branding later.</p>
                                </div>
                            </div>
                        </div>
                    </section>
                </main>

                <section id="plans" class="grid gap-6 pb-12 lg:grid-cols-2">
                    <article class="rounded-[1.75rem] border border-white/10 bg-white/5 p-8">
                        <p class="text-sm uppercase tracking-[0.2em] text-stone-400">Free</p>
                        <h3 class="mt-3 text-2xl font-semibold text-white">For businesses getting started</h3>
                        <ul class="mt-6 space-y-3 text-stone-300">
                            <li>Up to 100 customers</li>
                            <li>1 QR code funnel</li>
                            <li>Email campaigns disabled</li>
                            <li>ReviewPilot branding visible</li>
                        </ul>
                    </article>

                    <article class="rounded-[1.75rem] border border-amber-300/20 bg-amber-300/10 p-8">
                        <p class="text-sm uppercase tracking-[0.2em] text-amber-100">Growth</p>
                        <h3 class="mt-3 text-2xl font-semibold text-white">For businesses ready to scale</h3>
                        <ul class="mt-6 space-y-3 text-stone-100">
                            <li>Up to 1,000 customers</li>
                            <li>5 QR code funnels</li>
                            <li>Email campaigns enabled</li>
                            <li>Branding removal included</li>
                        </ul>
                    </article>
                </section>
            </div>
        </div>
    </body>
</html>
