<nav x-data="{ open: false }" class="border-b border-gray-800" style="background:#111827;">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo + Nav Links --}}
            <div class="flex items-center gap-8">
                <a href="{{ route('admin.dashboard') }}" class="text-white font-black text-lg">
                    • Book<span class="text-yellow-400">Car</span>
                </a>

                <div class="hidden sm:flex gap-6">
                    <a href="{{ route('admin.dashboard') }}"
                       class="text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'text-yellow-400' : 'text-gray-400 hover:text-white' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.bookings') }}"
                       class="text-sm font-semibold transition {{ request()->routeIs('admin.bookings') ? 'text-yellow-400' : 'text-gray-400 hover:text-white' }}">
                        Booking
                    </a>
                    <a href="{{ route('admin.mobil.index') }}"
                       class="text-sm font-semibold transition {{ request()->routeIs('admin.mobil.*') ? 'text-yellow-400' : 'text-gray-400 hover:text-white' }}">
                        Kelola Mobil
                    </a>
                </div>
            </div>

            {{-- User Dropdown --}}
            <div class="hidden sm:flex items-center gap-4">
                <span class="text-gray-400 text-sm">{{ Auth::user()->name }}</span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-sm font-semibold text-gray-400 hover:text-red-400 transition">
                        Logout →
                    </button>
                </form>
            </div>

            {{-- Hamburger Mobile --}}
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="text-gray-400 hover:text-white transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"/>
                        <path :class="{'hidden': !open, 'inline-flex': open}" class="hidden"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Menu --}}
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden border-t border-gray-800">
        <div class="px-4 py-3 space-y-2">
            <a href="{{ route('admin.dashboard') }}"
               class="block text-sm font-semibold py-2 {{ request()->routeIs('admin.dashboard') ? 'text-yellow-400' : 'text-gray-400' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.bookings') }}"
               class="block text-sm font-semibold py-2 {{ request()->routeIs('admin.bookings') ? 'text-yellow-400' : 'text-gray-400' }}">
                Booking
            </a>
            <a href="{{ route('admin.mobil.index') }}"
               class="block text-sm font-semibold py-2 {{ request()->routeIs('admin.mobil.*') ? 'text-yellow-400' : 'text-gray-400' }}">
                Kelola Mobil
            </a>
        </div>

        <div class="px-4 py-3 border-t border-gray-800">
            <p class="text-gray-400 text-sm mb-2">{{ Auth::user()->name }}</p>
            <p class="text-gray-500 text-xs mb-3">{{ Auth::user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-sm text-red-400 font-semibold">Logout →</button>
            </form>
        </div>
    </div>

</nav>