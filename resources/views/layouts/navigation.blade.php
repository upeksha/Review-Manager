<nav x-data="{ open: false }" class="relative z-50 border-b border-stone-200 bg-white/90 backdrop-blur">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-18 justify-between gap-6">
            <div class="flex min-w-0 flex-1 items-center">
                <div class="flex shrink-0 items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <x-application-logo class="h-10 w-auto" />
                    </a>
                </div>

                <div class="hidden sm:ms-10 sm:flex sm:flex-wrap sm:items-center sm:gap-2">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Overview
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.qr-codes')" :active="request()->routeIs('dashboard.qr-codes')">
                        QR Codes
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.customers')" :active="request()->routeIs('dashboard.customers')">
                        Customers
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.campaigns')" :active="request()->routeIs('dashboard.campaigns', 'campaigns.*')">
                        Campaigns
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.feedback')" :active="request()->routeIs('dashboard.feedback')">
                        Feedback
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.settings')" :active="request()->routeIs('dashboard.settings')">
                        Settings
                    </x-nav-link>
                    <x-nav-link :href="route('dashboard.billing')" :active="request()->routeIs('dashboard.billing')">
                        Billing
                    </x-nav-link>
                </div>
            </div>

            <div class="relative z-50 hidden sm:ms-6 sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center rounded-full border border-stone-200 bg-stone-50 px-3 py-2 text-sm font-medium leading-4 text-stone-600 transition hover:text-stone-900 focus:outline-none">
                            <div class="text-left">
                                <div>{{ Auth::user()->name }}</div>
                                @if (Auth::user()->business)
                                    <div class="mt-1 text-xs text-stone-400">{{ Auth::user()->business->name }}</div>
                                @endif
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        @if (Auth::user()->business)
                            <x-dropdown-link :href="route('businesses.show', Auth::user()->business)">
                                Business
                            </x-dropdown-link>
                        @endif

                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center rounded-md p-2 text-stone-400 transition hover:bg-stone-100 hover:text-stone-500 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="space-y-1 border-t border-stone-200 px-4 py-3">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Overview
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.qr-codes')" :active="request()->routeIs('dashboard.qr-codes')">
                QR Codes
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.customers')" :active="request()->routeIs('dashboard.customers')">
                Customers
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.campaigns')" :active="request()->routeIs('dashboard.campaigns', 'campaigns.*')">
                Campaigns
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.feedback')" :active="request()->routeIs('dashboard.feedback')">
                Feedback
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.settings')" :active="request()->routeIs('dashboard.settings')">
                Settings
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('dashboard.billing')" :active="request()->routeIs('dashboard.billing')">
                Billing
            </x-responsive-nav-link>
        </div>

        <div class="border-t border-stone-200 pt-4 pb-1">
            <div class="px-4">
                <div class="text-base font-medium text-stone-800">{{ Auth::user()->name }}</div>
                <div class="text-sm font-medium text-stone-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                @if (Auth::user()->business)
                    <x-responsive-nav-link :href="route('businesses.show', Auth::user()->business)">
                        Business
                    </x-responsive-nav-link>
                @endif

                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
