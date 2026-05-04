<div x-data="{ open: false }" class="relative">
    <!-- Sidebar -->
    <div :class="open ? 'w-64' : 'w-20'"
        class="bg-white h-screen shadow-lg transition-all duration-300 flex flex-col justify-between fixed z-50">

        <!-- TOP: Toggle Button -->
        <div class="p-5 border-b border-gray-100">
            <button @click="open = !open"
                class="w-full flex justify-center items-center hover:bg-gray-50 rounded-lg p-2 transition-colors">
                <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- MENU ITEMS -->
        <div class="flex-1 py-0 px-3 space-y-2">
            <!-- Dashboard -->
            <a href="/admin/dashboard-admin"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          @if (request()->is('admin/dashboard-admin')) bg-blue-50 @else hover:bg-gray-50 @endif">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7
            @if (request()->is('admin/dashboard-admin')) text-blue-600 @else text-gray-700 @endif"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="7" height="7" stroke-width="2" />
                        <rect x="14" y="3" width="7" height="7" stroke-width="2" />
                        <rect x="3" y="14" width="7" height="7" stroke-width="2" />
                        <rect x="14" y="14" width="7" height="7" stroke-width="2" />
                    </svg>
                </div>

                <div x-show="open" class="flex flex-col" x-transition>
                    <span
                        class="text-sm font-semibold
            @if (request()->is('admin/dashboard-admin')) text-blue-600 @else text-gray-800 @endif">
                        Dashboard
                    </span>
                    <span
                        class="text-xs
            @if (request()->is('admin/dashboard-admin')) text-blue-400 @else text-gray-500 @endif">
                        Ringkasan aktivitas
                    </span>
                </div>
            </a>


            <!-- Booking -->
            <a href="/booking"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          @if (request()->is('booking')) bg-blue-50 @else hover:bg-gray-50 @endif">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7
            @if (request()->is('booking')) text-blue-600 @else text-gray-700 @endif"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>

                <div x-show="open" class="flex flex-col" x-transition>
                    <span
                        class="text-sm font-semibold
            @if (request()->is('booking')) text-blue-600 @else text-gray-800 @endif">
                        Booking
                    </span>
                    <span
                        class="text-xs
            @if (request()->is('booking')) text-blue-400 @else text-gray-500 @endif">
                        Data pemesanan
                    </span>
                </div>
            </a>


            <!-- Lapangan -->
            <a href="/lapangan"
                class="flex items-center space-x-4 px-3 py-4 rounded-lg transition-colors group
          @if (request()->is('lapangan')) bg-blue-50 @else hover:bg-gray-50 @endif">

                <div class="flex-shrink-0">
                    <svg class="w-7 h-7
            @if (request()->is('lapangan')) text-blue-600 @else text-gray-700 @endif"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="6" width="18" height="12" rx="2" stroke-width="2" />
                        <line x1="12" y1="6" x2="12" y2="18" stroke-width="2" />
                        <circle cx="12" cy="12" r="2" stroke-width="2" />
                        <line x1="3" y1="12" x2="21" y2="12" stroke-width="2" />
                    </svg>
                </div>

                <div x-show="open" class="flex flex-col" x-transition>
                    <span
                        class="text-sm font-semibold
            @if (request()->is('lapangan')) text-blue-600 @else text-gray-800 @endif">
                        Lapangan
                    </span>
                    <span
                        class="text-xs
            @if (request()->is('lapangan')) text-blue-400 @else text-gray-500 @endif">
                        Daftar lapangan
                    </span>
                </div>
            </a>

        </div>

        <!-- LOGO BOTTOM -->
        <div class="p-4 border-t border-gray-100">
            <img src="{{ asset('image/jago-futsal-transparent.png') }}" :class="open ? 'w-24' : 'w-12'"
                class="mx-auto transition-all duration-300" alt="Jago Futsal">
        </div>
    </div>

    <!-- PAGE CONTENT -->
    <div :class="open ? 'ml-64' : 'ml-20'" class="transition-all duration-300 min-h-screen bg-gray-50">
        {{ $slot }}
    </div>
</div>
