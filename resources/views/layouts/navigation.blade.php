<nav x-data="{ open: false }" class="bg-[#2a1f1f] border-b border-yellow-500">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-yellow-400" />
                    <span class="hidden sm:block text-xl font-bold text-white">CoWork Hub</span>
                </a>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden sm:flex sm:items-center sm:space-x-8">
                <x-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Home') }}
                </x-nav-link>

                @role('admin|user')
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Spaces') }}
                </x-nav-link>
                @endrole

                @role('admin')
                <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-yellow-400 hover:text-yellow-300">
                    {{ __('Management') }}
                </x-nav-link>
                @endrole
            </div>

            <!-- Desktop Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-yellow-500 text-sm font-medium rounded-md text-yellow-300 bg-[#2a1f1f] hover:bg-[#3b2c2c] transition">
                            <div>{{ Auth::user()->name }}</div>
                            <svg class="ms-1 h-4 w-4 text-yellow-400" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
                            </svg>
                        </button>
                    </x-slot>
                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')" class="hover:bg-yellow-500 hover:text-white">
                            {{ __('Profile') }}
                        </x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="hover:bg-yellow-500 hover:text-white">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-md text-yellow-400 hover:bg-[#3b2c2c] transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="sm:hidden bg-[#2a1f1f] border-t border-yellow-500">
        <div class="flex flex-col space-y-2 p-4">
            <x-responsive-nav-link :href="route('welcome')" :active="request()->routeIs('welcome')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Home') }}
            </x-responsive-nav-link>

            @role('admin|user')
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Spaces') }}
            </x-responsive-nav-link>
            @endrole

            @role('admin')
            <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Management') }}
            </x-responsive-nav-link>
            @endrole

            <!-- Mobile User Settings -->
            <x-responsive-nav-link :href="route('profile.edit')" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                {{ __('Profile') }}
            </x-responsive-nav-link>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-yellow-300 hover:bg-[#3b2c2c] rounded-md px-3 py-2">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</nav>
