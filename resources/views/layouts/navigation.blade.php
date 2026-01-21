<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- LEFT -->
            <div class="flex items-center">

                <!-- LOGO -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset('images/logo.png') }}" class="h-9" alt="Kasir Logo">
                    <span class="font-bold text-lg text-gray-800">KASIR UMKM</span>
                </a>

                <!-- NAV LINKS -->
                <div class="hidden sm:flex sm:ms-10 space-x-8">

                    {{-- ================= ADMIN ================= --}}
                    @if(Auth::user()->role === 'admin')

                        <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                            Dashboard
                        </x-nav-link>

                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                            Produk
                        </x-nav-link>

                        <x-nav-link :href="route('transactions.index')" :active="request()->routeIs('transactions.index')">
                            Riwayat Transaksi
                        </x-nav-link>

                        {{-- DROPDOWN LAPORAN --}}
                        <div class="relative" x-data="{ openReport: false }">
                            <button
                                @click="openReport = !openReport"
                                class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium
                                {{ request()->routeIs('reports.*') 
                                    ? 'border-indigo-400 text-gray-900' 
                                    : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                                Laporan
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </button>

                            <div x-show="openReport" @click.outside="openReport = false"
                                class="absolute z-50 mt-2 w-48 bg-white border rounded-md shadow-lg">

                                <a href="{{ route('reports.daily') }}"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100">
                                    📅 Laporan Harian
                                </a>

                                <a href="{{ route('reports.monthly') }}"
                                    class="block px-4 py-2 text-sm hover:bg-gray-100">
                                    📊 Laporan Bulanan
                                </a>
                            </div>
                        </div>

                    @endif

                    {{-- ================= KASIR ================= --}}
                    @if(Auth::user()->role === 'kasir')
                        <x-nav-link :href="route('transactions.create')" :active="request()->routeIs('transactions.create')">
                            Transaksi
                        </x-nav-link>
                    @endif

                </div>
            </div>

            <!-- USER DROPDOWN -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                            {{ Auth::user()->name }}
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
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Logout
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = !open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500">
                    ☰
                </button>
            </div>
        </div>
    </div>
</nav>
