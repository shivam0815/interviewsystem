<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Desktop Nav -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    {{-- Candidate --}}
                    @can('candidate')
                        <x-nav-link :href="route('candidate.dashboard')" :active="request()->routeIs('candidate.dashboard')">
                            Candidate
                        </x-nav-link>
                    @endcan

                    {{-- HR --}}
                    @can('hr')
                        <x-nav-link :href="url('/hr/jobs')" :active="request()->is('hr/jobs')">
                            HR Jobs
                        </x-nav-link>

                        <x-nav-link :href="url('/hr/interviews')" :active="request()->is('hr/interviews')">
                            HR Interviews
                        </x-nav-link>
                    @endcan

                    {{-- Admin --}}
                    @can('admin')
                        <x-nav-link :href="url('/admin/hr')" :active="request()->is('admin/hr')">
                            Admin HR
                        </x-nav-link>

                        <x-nav-link :href="url('/admin')" :active="request()->is('admin')">
                            Admin Panel
                        </x-nav-link>
                    @endcan

                </div>
            </div>

            <!-- RIGHT -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm text-gray-600">
                                {{ auth()->user()->name }} ({{ auth()->user()->role }})
                                <svg class="ms-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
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
                                    onclick="event.preventDefault();this.closest('form').submit();">
                                    Log Out
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900">Login</a>
                    <a href="{{ route('register') }}" class="ms-4 text-sm text-gray-600 hover:text-gray-900">Register</a>
                @endguest
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open" class="p-2">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @can('candidate')
                <x-responsive-nav-link :href="route('candidate.dashboard')">
                    Candidate
                </x-responsive-nav-link>
            @endcan

            @can('hr')
                <x-responsive-nav-link :href="url('/hr/jobs')">
                    HR Jobs
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="url('/hr/interviews')">
                    HR Interviews
                </x-responsive-nav-link>
            @endcan

            @can('admin')
                <x-responsive-nav-link :href="url('/admin/hr')">
                    Admin HR
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="url('/admin')">
                    Admin Panel
                </x-responsive-nav-link>
            @endcan

            {{-- Mobile Profile/Logout --}}
            @auth
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="px-4">
                        <div class="text-base font-medium text-gray-800">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="text-sm font-medium text-gray-500">
                            {{ auth()->user()->role }}
                        </div>
                    </div>

                    <div class="mt-3 space-y-1">
                        <x-responsive-nav-link :href="route('profile.edit')">
                            Profile
                        </x-responsive-nav-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-responsive-nav-link>
                        </form>
                    </div>
                </div>
            @endauth

            @guest
                <div class="pt-4 pb-1 border-t border-gray-200">
                    <div class="mt-3 space-y-1 px-4">
                        <x-responsive-nav-link :href="route('login')">
                            Login
                        </x-responsive-nav-link>

                        <x-responsive-nav-link :href="route('register')">
                            Register
                        </x-responsive-nav-link>
                    </div>
                </div>
            @endguest

        </div>
    </div>
</nav>
