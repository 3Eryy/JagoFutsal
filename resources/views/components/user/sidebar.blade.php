<div x-data="{ open: false }" class="relative">
    <!-- Sidebar -->
    <div :class="open ? 'w-64' : 'w-20'"
        class="bg-white h-screen shadow-lg transition-all duration-300 flex flex-col justify-between fixed z-50">

        <!-- TOP: Toggle Button -->
        <div class="p-5 border-b border-gray-100">
            <button @click="open = !open"
                class="w-full flex justify-center items-center hover:bg-gray-50 rounded-lg p-2 transition-colors">
                <svg x-show="!open" class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- MENU ITEMS -->
        <div class="flex-1 py-4 px-3 space-y-2 overflow-y-auto">
            <!-- Dashboard -->
            <a href="/dashboard"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          {{ request()->is('dashboard') ? 'bg-blue-50' : 'hover:bg-gray-50' }}">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7 {{ request()->is('dashboard') ? 'text-blue-600' : 'text-gray-700' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" stroke-width="2" rx="1" />
                        <rect x="14" y="3" width="7" height="7" stroke-width="2" rx="1" />
                        <rect x="3" y="14" width="7" height="7" stroke-width="2" rx="1" />
                        <rect x="14" y="14" width="7" height="7" stroke-width="2" rx="1" />
                    </svg>
                </div>

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-x-2"
                    x-transition:enter-end="opacity-100 transform translate-x-0" class="flex flex-col min-w-0">
                    <span
                        class="text-sm font-semibold truncate {{ request()->is('admin/dashboard-admin') ? 'text-blue-600' : 'text-gray-800' }}">
                        Dashboard
                    </span>
                    <span
                        class="text-xs truncate {{ request()->is('admin/dashboard-admin') ? 'text-blue-400' : 'text-gray-500' }}">
                        Ringkasan aktivitas
                    </span>
                </div>
            </a>


            <!-- Daftar Lapangan -->
            <a href="/lapangan-user"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          {{ request()->is('lapangan-user') ? 'bg-blue-50' : 'hover:bg-gray-50' }}">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7 {{ request()->is('lapangan-user') ? 'text-blue-600' : 'text-gray-700' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-x-2"
                    x-transition:enter-end="opacity-100 transform translate-x-0" class="flex flex-col min-w-0">
                    <span
                        class="text-sm font-semibold truncate {{ request()->is('lapangan-user') ? 'text-blue-600' : 'text-gray-800' }}">
                        Daftar Lapangan
                    </span>
                    <span
                        class="text-xs truncate {{ request()->is('lapangan-user') ? 'text-blue-400' : 'text-gray-500' }}">
                        Daftar lapangan tersedia
                    </span>
                </div>
            </a>


            <!-- Riwayat Booking -->
            <a href="/riwayat-booking"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          {{ request()->is('riwayat-booking') ? 'bg-blue-50' : 'hover:bg-gray-50' }}">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7 {{ request()->is('riwayat-booking') ? 'text-blue-600' : 'text-gray-700' }}"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>

                <div x-show="open" x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 transform -translate-x-2"
                    x-transition:enter-end="opacity-100 transform translate-x-0" class="flex flex-col min-w-0">
                    <span
                        class="text-sm font-semibold truncate {{ request()->is('riwayat-booking') ? 'text-blue-600' : 'text-gray-800' }}">
                        Riwayat Booking
                    </span>
                    <span
                        class="text-xs truncate {{ request()->is('riwayat-booking') ? 'text-blue-400' : 'text-gray-500' }}">
                        Riwayat booking Anda
                    </span>
                </div>
            </a>

        </div>

        <!-- LOGO BOTTOM -->
        <div class="p-4 border-t border-gray-100">
            <div class="flex items-center justify-center">
                <img src="{{ asset('image/jago-futsal-transparent.png') }}" :class="open ? 'w-24' : 'w-12'"
                    class="transition-all duration-300" alt="Jago Futsal">
            </div>
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div :class="open ? 'ml-64' : 'ml-20'" class="transition-all duration-300 min-h-screen bg-gray-50">
        {{ $slot }}
    </div>
</div>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>