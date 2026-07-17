<div x-data="{ open: false }">

    <div class="fixed inset-x-0 top-4 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <nav
                class="h-15
                px-5
                flex items-center justify-between
                bg-[rgba(237,237,237,0.64)]
                backdrop-blur-[48px]
                rounded-full">

                <!-- Logo -->
                <div class="flex items-center">
                    <a href="/" class="flex items-center hover:opacity-70 transition-opacity">
                        <img src="{{ asset('logo.svg') }}" alt="Logo" class="h-7 w-auto object-contain">
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden sm:flex items-center gap-8">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')"
                        class="text-sm font-medium text-black hover:opacity-70">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('startup.index')" :active="request()->routeIs('startup.*')">
                        {{ __('My Startup') }}
                    </x-nav-link>

                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button
                                class="h-11 px-5 flex items-center gap-2
                        bg-[#111111] text-white rounded-full
                        text-sm font-semibold hover:bg-black/80 transition-colors">

                                {{ Auth::user()->name }}

                                <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                    fill="currentColor">

                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />

                                </svg>

                            </button>
                        </x-slot>

                        <x-slot name="content">

                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">

                                    Log Out

                                </x-dropdown-link>

                            </form>

                        </x-slot>

                    </x-dropdown>

                </div>

                <!-- Mobile Button -->
                <div class="sm:hidden">
                    <button @click="open = !open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-black">

                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />

                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />

                        </svg>

                    </button>
                </div>

            </nav>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-cloak x-show="open" @click.outside="open = false" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="sm:hidden fixed top-22 left-1/2 -translate-x-1/2 z-40
        w-[92%]
        rounded-3xl
        bg-[rgba(237,237,237,0.64)]
        backdrop-blur-[48px]
        p-5
        space-y-3">

        <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
            Dashboard
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('profile.edit')">
            Profile
        </x-responsive-nav-link>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">

                Log Out

            </x-responsive-nav-link>

        </form>

    </div>

</div>
