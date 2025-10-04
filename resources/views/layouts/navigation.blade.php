
<nav x-data="{ open: false }" class="nav-eco transition-colors duration-300">
    <!-- Primary Navigation Menu -->
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6 xl:px-8">
            <div class="flex justify-between h-12 sm:h-14 md:h-16">
                <div class="flex items-center">
                    <!-- Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="{{ route('dashboard') }}">
                            <x-application-logo class="block h-8 sm:h-10 md:h-12 lg:h-14 xl:h-16 w-auto" />
                        </a>
                    </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-2 sm:space-x-4 lg:space-x-6 xl:space-x-8 sm:-my-px sm:ms-4 lg:ms-6 xl:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                    
                    @if(Auth::user()->isAdmin())
                        <!-- Admin Navigation -->
                        <x-nav-link :href="route('rewards.index')" :active="request()->routeIs('rewards.*')">
                            {{ __('Manage Rewards') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                            {{ __('Users') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.transactions')" :active="request()->routeIs('admin.transactions')">
                            {{ __('All Transactions') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.settings')" :active="request()->routeIs('admin.settings')">
                            {{ __('Settings') }}
                        </x-nav-link>
                    @else
                        <!-- User Navigation -->
                        <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.*')">
                            {{ __('My Transactions') }}
                        </x-nav-link>
                        <x-nav-link :href="route('rewards.index')" :active="request()->routeIs('rewards.*')">
                            {{ __('Rewards') }}
                        </x-nav-link>
                        <x-nav-link :href="route('redemptions.index')" :active="request()->routeIs('redemptions.*')">
                            {{ __('My Redemptions') }}
                        </x-nav-link>
                        <x-nav-link :href="route('arduino.connection')" :active="request()->routeIs('arduino.*')">
                            {{ __('Arduino') }}
                        </x-nav-link>
                        <x-nav-link :href="route('user.settings')" :active="request()->routeIs('user.settings')">
                            {{ __('Settings') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-4 lg:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-2 sm:px-3 py-2 border border-transparent text-xs sm:text-sm leading-4 font-medium rounded-lg text-eco-600 bg-white/80 hover:text-eco-700 hover:bg-eco-50 focus:outline-none transition ease-in-out duration-150">
                            <div class="hidden sm:block">{{ Auth::user()->full_name }}</div>
                            <div class="sm:hidden text-xs">{{ Str::limit(Auth::user()->full_name, 8) }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-lg text-eco-500 hover:text-eco-600 hover:bg-eco-50 focus:outline-none focus:bg-eco-50 focus:text-eco-600 transition duration-150 ease-in-out" aria-label="Toggle navigation menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

            <!-- Responsive Navigation Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white/95 backdrop-blur-sm border-t border-eco-100">
                <div class="pt-2 pb-3 space-y-1 px-responsive">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            
            @if(Auth::user()->isAdmin())
                <!-- Admin Responsive Navigation -->
                <x-responsive-nav-link :href="route('rewards.index')" :active="request()->routeIs('rewards.*')">
                    {{ __('Manage Rewards') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users')" :active="request()->routeIs('admin.users')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.transactions')" :active="request()->routeIs('admin.transactions')">
                    {{ __('All Transactions') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.settings')" :active="request()->routeIs('admin.settings')">
                    {{ __('Settings') }}
                </x-responsive-nav-link>
            @else
                <!-- User Responsive Navigation -->
                <x-responsive-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.*')">
                    {{ __('My Transactions') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rewards.index')" :active="request()->routeIs('rewards.*')">
                    {{ __('Rewards') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('redemptions.index')" :active="request()->routeIs('redemptions.*')">
                    {{ __('My Redemptions') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('arduino.connection')" :active="request()->routeIs('arduino.*')">
                    {{ __('Arduino') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('user.settings')" :active="request()->routeIs('user.settings')">
                    {{ __('Settings') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-eco-100">
            <div class="px-4">
                <div class="font-medium text-base text-earth-800">{{ Auth::user()->full_name }}</div>
                <div class="font-medium text-sm text-eco-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
