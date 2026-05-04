@extends('layouts.admin')

@section('content')
    <div class="min-h-screen bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{
            openModal: false,
            openModalEdit: false,
            openDetailModal: false,
            selectedLapangan: null,
            showDetail(lapangan) {
                this.selectedLapangan = lapangan;
                this.openDetailModal = true;
            }
        }">
            <h2 class="text-3xl font-bold text-gray-900 mb-6">Daftar lapangan</h2>

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded-lg shadow-sm"
                    role="alert">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Controls Bar -->
            <div class="bg-white rounded-lg shadow-sm mb-6 p-4">
                <div class="flex justify-between items-center">
                    <!-- Search Form -->
                    <form action="{{ url('/lapangan') }}" method="GET" class="rounded-lg">
                        <div class="flex gap-4 items-center flex-wrap">
                            <!-- Search Input -->
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}"
                                    placeholder="Cari nama lapangan..."
                                    class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    </svg>
                                </div>
                            </div>

                        </div>
                    </form>
                    <button @click="openModal = true"
                        class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-6 py-2 rounded-lg transition duration-200 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Tambah lapangan
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                <table class="min-w-full">
                    <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Nama</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Tipe</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Deskripsi</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Harga per jam</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach ($lapangans as $lapangan)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">{{ $lapangan->name }}</div>
                                    <button
                                        @click="showDetail({
                                    name: '{{ $lapangan->name }}',
                                    type: '{{ $lapangan->type }}',
                                    description: '{{ $lapangan->description }}',
                                    price: '{{ number_format($lapangan->price_per_hour, 0, ',', '.') }}',
                                    image: '{{ $lapangan->image_url }}'
                                })"
                                        class="text-xs text-blue-500 hover:text-blue-700">
                                        Detail
                                    </button>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $lapangan->type }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-700 max-w-xs">{{ $lapangan->description }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">Rp
                                        {{ number_format($lapangan->price_per_hour, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($lapangan->status == 'booked')
                                        <span
                                            class="px-3 py-1 inline-flex text-xs font-medium rounded-md bg-green-100 text-green-700">
                                            booked
                                        </span>
                                    @elseif($lapangan->status == 'ready')
                                        <span
                                            class="px-3 py-1 inline-flex text-xs font-medium rounded-md bg-blue-100 text-blue-700">
                                            ready
                                        </span>
                                    @elseif($lapangan->status == 'maintenance')
                                        <span
                                            class="px-3 py-1 inline-flex text-xs font-medium rounded-md bg-yellow-100 text-yellow-700">
                                            maintenance
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-3">
                                        <button @click="openModalEdit = true"
                                            class="text-gray-600 hover:text-gray-900 transition duration-150">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <form action="/lapangan/{{ $lapangan->id }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="text-red-600 hover:text-red-900 transition duration-150"
                                                onclick="return confirm('Yakin ingin menghapus?')">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                    </path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <!-- Modal Edit Lapangan -->
                            <div x-show="openModalEdit" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
                                style="display: none;">

                                <!-- Background Overlay -->
                                <div class="fixed inset-0 transition-opacity" x-show="openModalEdit"
                                    @click="openModalEdit = false" aria-hidden="true">
                                </div>

                                <div class="flex items-center justify-center min-h-screen p-4">
                                    <!-- Modal Panel -->
                                    <div x-show="openModalEdit" x-transition:enter="ease-out duration-300"
                                        x-transition:enter-start="opacity-0 scale-95"
                                        x-transition:enter-end="opacity-100 scale-100"
                                        x-transition:leave="ease-in duration-200"
                                        x-transition:leave-start="opacity-100 scale-100"
                                        x-transition:leave-end="opacity-0 scale-95"
                                        class="bg-white rounded-lg shadow-xl w-full max-w-md relative z-10">

                                        <form action="/lapangan/{{ $lapangan->id }}" method="POST">
                                            @csrf
                                            @method('PUT') <!-- Jangan lupa method PUT untuk update -->

                                            <div class="px-6 py-4 border-b border-gray-200">
                                                <div class="flex items-center justify-between">
                                                    <h3 class="text-xl font-bold text-gray-900">Edit Lapangan</h3>
                                                    <button type="button" @click="openModalEdit = false"
                                                        class="text-gray-400 hover:text-gray-600">
                                                        <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                            viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>

                                            <div class="px-6 py-4 space-y-4 max-h-96 overflow-y-auto">
                                                <div>
                                                    <label for="name"
                                                        class="block text-sm font-medium text-gray-700 mb-1">Nama
                                                        Lapangan</label>
                                                    <input type="text" name="name" id="name"
                                                        value="{{ $lapangan->name }}" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                </div>

                                                <div>
                                                    <label for="type"
                                                        class="block text-sm font-medium text-gray-700 mb-1">Tipe
                                                        Lapangan</label>
                                                    <select name="type" id="type" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                        <option value="">Pilih Tipe</option>
                                                        <option value="Rumput sintetis"
                                                            {{ $lapangan->type == 'Rumput sintetis' ? 'selected' : '' }}>
                                                            Rumput sintetis</option>
                                                        <option value="vinyl"
                                                            {{ $lapangan->type == 'vinyl' ? 'selected' : '' }}>Vinyl
                                                        </option>
                                                        <option value="interlock"
                                                            {{ $lapangan->type == 'interlock' ? 'selected' : '' }}>
                                                            Interlock</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label for="price_per_hour"
                                                        class="block text-sm font-medium text-gray-700 mb-1">Harga per
                                                        Jam</label>
                                                    <input type="number" name="price_per_hour" id="price_per_hour"
                                                        value="{{ $lapangan->price_per_hour }}" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                </div>

                                                <div>
                                                    <label for="status"
                                                        class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                                    <select name="status" id="status" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                        <option value="ready"
                                                            {{ $lapangan->status == 'ready' ? 'selected' : '' }}>Ready
                                                        </option>
                                                        <option value="booked"
                                                            {{ $lapangan->status == 'booked' ? 'selected' : '' }}>Booked
                                                        </option>
                                                        <option value="maintenance"
                                                            {{ $lapangan->status == 'maintenance' ? 'selected' : '' }}>
                                                            Maintenance</option>
                                                    </select>
                                                </div>

                                                <div>
                                                    <label for="description"
                                                        class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                                    <textarea name="description" id="description" rows="3" value="{{ $lapangan->description }}" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ $lapangan->description }}</textarea>
                                                </div>

                                                <div>
                                                    <label for="image_url"
                                                        class="block text-sm font-medium text-gray-700 mb-1">URL
                                                        Gambar</label>
                                                    <input type="text" name="image_url" id="image_url"
                                                        value="{{ $lapangan->image_url }}" required
                                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                </div>
                                            </div>

                                            <div
                                                class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                                                <button type="button" @click="openModalEdit = false"
                                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150">
                                                    Batal
                                                </button>
                                                <button type="submit"
                                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition duration-150">
                                                    Update
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Tampilan jika jumlah data lapangan = 0 -->
                        @if ($lapangans->count() == 0)
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500">
                                    Tidak ada data lapangan
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($lapangans->hasPages())
                <div class="mt-6 flex items-center justify-between">
                    <!-- Info halaman -->
                    <div class="text-sm text-gray-700">
                        Menampilkan
                        <span class="font-medium">{{ $lapangans->firstItem() }}</span>
                        sampai
                        <span class="font-medium">{{ $lapangans->lastItem() }}</span>
                        dari
                        <span class="font-medium">{{ $lapangans->total() }}</span>
                        hasil
                    </div>

                    <!-- Navigation Links -->
                    <div class="flex gap-1">
                        <!-- Previous Page Link -->
                        @if ($lapangans->onFirstPage())
                            <span class="px-3 py-2 text-blue-400 rounded-lg cursor-not-allowed">
                                < Previous </span>
                                @else
                                    <a href="{{ $lapangans->previousPageUrl() }}"
                                        class="px-3 py-2 text-blue-700 rounded-lg hover:bg-gray-50 transition duration-150">
                                        < Previous </a>
                        @endif

                        <!-- Page Numbers -->
                        @foreach ($lapangans->getUrlRange(1, $lapangans->lastPage()) as $page => $url)
                            @if ($page == $lapangans->currentPage())
                                <span
                                    class="px-3 py-2 text-white bg-blue-500 border border-blue-500 rounded-lg font-medium">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="px-3 py-2 text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        <!-- Next Page Link -->
                        @if ($lapangans->hasMorePages())
                            <a href="{{ $lapangans->nextPageUrl() }}"
                                class="px-3 py-2 text-blue-700 rounded-lg hover:bg-gray-50 transition duration-150">
                                Next >
                            </a>
                        @else
                            <span class="px-3 py-2 text-blue-400 rounded-lg cursor-not-allowed">
                                Next >
                            </span>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Modal Tambah Lapangan -->
            <div x-show="openModal" x-cloak @click.self="openModal = false"
                class="fixed inset-0 z-50 overflow-y-auto bg-none" style="display: none;">

                <div class="flex items-center justify-center min-h-screen p-4">
                    <!-- Modal Panel -->
                    <div x-show="openModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95" class="bg-white rounded-lg shadow-xl w-full max-w-md">

                        <form action="/lapangan" method="POST">
                            @csrf
                            <div class="px-6 py-4 border-b border-gray-200">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-xl font-bold text-gray-900">Tambah Lapangan Baru</h3>
                                    <button type="button" @click="openModal = false"
                                        class="text-gray-400 hover:text-gray-600">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="px-6 py-4 space-y-4 max-h-96 overflow-y-auto">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                        Lapangan</label>
                                    <input type="text" name="name" id="name" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>

                                <div>
                                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Tipe
                                        Lapangan</label>
                                    <select name="type" id="type" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="">Pilih Tipe</option>
                                        <option value="Rumput sintetis">Rumput sintetis</option>
                                        <option value="vinyl">Vinyl</option>
                                        <option value="interlock">Interlock</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="price_per_hour" class="block text-sm font-medium text-gray-700 mb-1">Harga
                                        per Jam</label>
                                    <input type="number" name="price_per_hour" id="price_per_hour" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>

                                <div>
                                    <label for="status"
                                        class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                    <select name="status" id="status" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="ready">Ready</option>
                                        <option value="booked">Booked</option>
                                        <option value="maintenance">Maintenance</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="description"
                                        class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                                    <textarea name="description" id="description" rows="3" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                                </div>

                                <div>
                                    <label for="image_url" class="block text-sm font-medium text-gray-700 mb-1">URL
                                        Gambar</label>
                                    <input type="text" name="image_url" id="image_url" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>

                            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end gap-3">
                                <button type="button" @click="openModal = false"
                                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-150">
                                    Batal
                                </button>
                                <button type="submit"
                                    class="px-4 py-2 text-sm font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition duration-150">
                                    Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Modal Detail Lapangan -->
            <div x-show="openDetailModal" x-cloak @click.self="openDetailModal = false"
                class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">

                <div class="flex items-center justify-center min-h-screen p-4">
                    <div x-show="openDetailModal" x-transition:enter="ease-out duration-300"
                        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                        x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95" class="bg-white rounded-lg shadow-xl w-full max-w-lg">

                        <!-- Modal Header -->
                        <div class="px-6 py-4 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-xl font-bold text-gray-900">Detail lapangan</h3>
                                <button type="button" @click="openDetailModal = false"
                                    class="text-gray-400 hover:text-gray-600">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Modal Body -->
                        <div class="px-6 py-6 space-y-4">
                            <div>
                                <span class="font-semibold text-gray-900">Nama: </span>
                                <span class="text-gray-700" x-text="selectedLapangan?.name"></span>
                            </div>

                            <div>
                                <span class="font-semibold text-gray-900">Tipe: </span>
                                <span class="text-gray-700" x-text="selectedLapangan?.type"></span>
                            </div>

                            <div>
                                <span class="font-semibold text-gray-900">Detail: </span>
                                <span class="text-gray-700" x-text="selectedLapangan?.description"></span>
                            </div>

                            <div>
                                <span class="font-semibold text-gray-900">Harga: </span>
                                <span class="text-gray-700">Rp <span x-text="selectedLapangan?.price"></span>/jam</span>
                            </div>

                            <div>
                                <p class="font-semibold text-gray-900 mb-2">Gambar</p>
                                <img :src="selectedLapangan?.image" :alt="selectedLapangan?.name"
                                    class="w-full h-64 object-cover rounded-lg">
                            </div>
                        </div>
                    </div>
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
