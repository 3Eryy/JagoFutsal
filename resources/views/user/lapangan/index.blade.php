@extends('layouts.user')

@section('content')
    <!-- Main Content -->
    <div class="flex-1 flex flex-col" x-data="{
        openDetailModal: false,
        selectedLapangan: null,
        showDetail(lapangan) {
            this.selectedLapangan = lapangan;
            this.openDetailModal = true;
        }
    }">
        <!-- Header -->

        <!-- Content Area -->
        <main class="flex-1 overflow-y-auto bg-gray-50 px-8 py-6">
            <div class="flex items-center justify-between mb-6 flex-wrap gap-4">

                <!-- Kiri -->
                <div>
                    <h2 class="text-2xl font-bold mb-1">Daftar lapangan</h2>
                    <p class="text-gray-600">Lihat informasi detail lapangan</p>
                </div>

                <!-- Kanan: Search bar -->
                <form method="GET">
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nama lapangan..."
                            class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg 
                   focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                        </div>
                    </div>
                </form>

            </div>


            <!-- Court Cards Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($lapangans as $lapangan)
                    <div
                        class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition-shadow flex flex-col">

                        <!-- Gambar -->
                        <div class="relative h-60 overflow-hidden">
                            <img src="{{ $lapangan['image_url'] }}" alt="{{ $lapangan['name'] }}"
                                class="w-full h-full object-cover">
                        </div>

                        <!-- Isi card -->
                        <div class="p-5 flex flex-col h-60">

                            <h3 class="text-xl font-bold mb-3">{{ $lapangan['name'] }}</h3>

                            <p class="text-sm text-gray-600 mb-4 line-clamp-4">
                                {{ $lapangan['description'] }}
                            </p>

                            <!-- Bagian bawah card -->
                            <div class="flex items-center justify-between mt-auto pt-3">
                                <span class="text-lg font-bold">
                                    Rp. {{ number_format($lapangan['price_per_hour'], 0, ',', '.') }}/jam
                                </span>

                                <button
                                    @click="showDetail({
                                        name: '{{ $lapangan['name'] }}',
                                        type: '{{ $lapangan['type'] }}',
                                        description: '{{ $lapangan['description'] }}',
                                        price: '{{ number_format($lapangan['price_per_hour'], 0, ',', '.') }}',
                                        image: '{{ $lapangan['image_url'] }}',
                                        id: '{{ $lapangan['id'] }}'
                                    })"
                                    class="text-blue-500 hover:text-blue-700 text-sm font-medium">
                                    Lihat detail...
                                </button>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </main>

        <!-- Modal Detail Lapangan -->
        <div x-show="openDetailModal" x-cloak @click.self="openDetailModal = false"
            class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4" style="display: none;">

            <div x-show="openDetailModal" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="bg-white rounded-lg shadow-xl w-full max-w-lg relative max-h-[90vh] flex flex-col">

                <!-- Close Button -->
                <button type="button" @click="openDetailModal = false"
                    class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 z-10 bg-white rounded-full p-1">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                        </path>
                    </svg>
                </button>

                <!-- Modal Header (Fixed) -->
                <div class="p-6 pb-4">
                    <h3 class="text-2xl font-bold text-gray-900">Detail lapangan</h3>
                </div>

                <!-- Modal Content (Scrollable) -->
                <div class="p-6 overflow-y-auto flex-1">
                    <div class="space-y-4">
                        <!-- Nama -->
                        <div>
                            <span class="font-semibold text-gray-900">Nama: </span>
                            <span class="text-gray-700" x-text="selectedLapangan?.name"></span>
                        </div>

                        <!-- Tipe -->
                        <div>
                            <span class="font-semibold text-gray-900">Tipe: </span>
                            <span class="text-gray-700" x-text="selectedLapangan?.type"></span>
                        </div>

                        <!-- Detail -->
                        <div>
                            <span class="font-semibold text-gray-900">Detail: </span>
                            <span class="text-gray-700" x-text="selectedLapangan?.description"></span>
                        </div>

                        <!-- Harga -->
                        <div>
                            <span class="font-semibold text-gray-900">Harga: </span>
                            <span class="text-gray-700">Rp <span x-text="selectedLapangan?.price"></span>/jam</span>
                        </div>

                        <!-- Gambar -->
                        <div>
                            <p class="font-semibold text-gray-900 mb-2">Gambar</p>
                            <a :href="selectedLapangan?.image" target="_blank"
                                class="text-blue-500 hover:text-blue-700 text-sm">
                                link_foto
                            </a>
                            <div class="mt-2">
                                <img :src="selectedLapangan?.image" :alt="selectedLapangan?.name"
                                    class="w-full h-48 object-cover rounded-lg shadow-md">
                            </div>
                        </div>

                        <!-- Rating dan Ulasan -->
                        @foreach ($lapangan->ulasans as $ulasan)
                            <!-- User Review -->
                            <div class="flex items-start gap-3 mb-4">
                                <div
                                    class="w-10 h-10 rounded-full bg-green-500 flex items-center justify-center text-white font-bold flex-shrink-0">
                                    {{ strtoupper(substr($ulasan->user->name, 0, 1)) }}
                                </div>

                                <div class="flex-1">
                                    <p class="font-medium text-sm text-gray-900">{{ $ulasan->user->name }}</p>

                                    <!-- Stars -->
                                    <div class="flex gap-1 my-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $ulasan->ratting ? 'text-blue-500' : 'text-gray-300' }}"
                                                fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                                </path>
                                            </svg>
                                        @endfor
                                    </div>

                                    <!-- Review Text -->
                                    <p class="text-sm text-gray-600 leading-relaxed">
                                        {{ $ulasan->ulasan }}
                                    </p>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <!-- Booking Button (Fixed at Bottom) -->
                <div class="p-6 pt-4 bg-gray-50">
                    <a :href="'/booking/' + selectedLapangan?.id"
                        class="w-full block text-center bg-blue-500 hover:bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                        Booking sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
@endsection
