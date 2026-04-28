<nav x-data="{ open: false }" class="bg-coffee-900 border-b border-coffee-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <svg class="block h-9 w-auto fill-current text-cream-100" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                            <path d="M4 11H2a2 2 0 0 1-2-2V5c0-1.1.9-2 2-2h2V1h12v2h2a2 2 0 0 1 2 2v4a2 2 0 0 1-2 2h-2v2h-4v5h2v2H6v-2h2v-5H4v-2zM4 5v4h12V5H4z"/>
                        </svg>
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    @php
                        $userRole = auth()->user()->role;
                    @endphp

                    @if ($userRole == 'admin' || $userRole == 'kasir')
                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Daftar Pesanan') }}
                        </x-nav-link>
                    @endif

                    @if ($userRole == 'admin' || $userRole == 'dapur')
                        <x-nav-link :href="route('admin.kitchen')" :active="request()->routeIs('admin.kitchen')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Dapur') }}
                        </x-nav-link>
                    @endif

                    @if ($userRole == 'admin')
                        <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Manajemen Menu') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.discounts.index')" :active="request()->routeIs('admin.discounts.*')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Diskon') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.promotions.index')" :active="request()->routeIs('admin.promotions.*')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Promo') }}
                        </x-nav-link>

                        <x-nav-link :href="route('admin.tables.index')" :active="request()->routeIs('admin.tables.*')" class="text-cream-100 hover:text-terracotta-500 active:text-terracotta-500">
                            {{ __('Manajemen Meja') }}
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-cream-100 bg-coffee-900 hover:text-terracotta-500 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-white border border-cream-200">
                            <x-dropdown-link :href="route('profile.edit')" class="hover:bg-cream-200 hover:text-coffee-900">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();"
                                        class="hover:bg-cream-200 hover:text-coffee-900">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-cream-200 hover:text-white hover:bg-coffee-700 focus:outline-none transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{ 'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{ 'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{ 'block': open, 'hidden': !open }" class="hidden sm:hidden bg-coffee-800 border-t border-coffee-700">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-cream-100 hover:bg-coffee-700 hover:text-terracotta-500 focus:text-terracotta-500 focus:bg-coffee-700 focus:border-terracotta-500">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            </div>

        <div class="pt-4 pb-1 border-t border-coffee-700">
            <div class="px-4">
                <div class="font-medium text-base text-cream-100">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-cream-200">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-cream-100 hover:bg-coffee-700 hover:text-terracotta-500">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();"
                            class="text-cream-100 hover:bg-coffee-700 hover:text-terracotta-500">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>