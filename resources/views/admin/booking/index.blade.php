@extends('layouts.admin')

@section('content')
    <div class="container px-6 py-6" x-data="bookingData()">

        <!-- Header -->
        <h1 class="text-3xl font-bold text-gray-900 mb-6">Daftar booking</h1>

        <!-- Search & Filter -->
        <div class="flex flex-wrap gap-4 mb-6 items-center">
            <!-- Form Search dan Filter -->
            <form method="GET" class="flex gap-3 items-center">
                <!-- Search Input -->
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama lapangan..."
                        class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Lapangan Filter -->
                <div class="relative">
                    <select name="lapangan" onchange="this.form.submit()"
                        class="px-4 py-2.5 pr-10 border border-gray-300 rounded-lg bg-white cursor-pointer focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua lapangan</option>
                        @foreach ($lapangans as $lap)
                            <option value="{{ $lap->id }}" {{ request('lapangan') == $lap->id ? 'selected' : '' }}>
                                {{ $lap->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Status Filter -->
                <div class="relative">
                    <select name="status" onchange="this.form.submit()"
                        class="px-4 py-2.5 pr-10 border border-gray-300 rounded-lg bg-white cursor-pointer focus:ring-2 focus:ring-blue-500">
                        <option value="">Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="booked" {{ request('status') == 'booked' ? 'selected' : '' }}>Booked</option>
                        <option value="canceled" {{ request('status') == 'canceled' ? 'selected' : '' }}>Canceled</option>
                        <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Table List -->
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <table class="min-w-full w-full bg-white text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-3 text-left">Lapangan</th>
                        <th class="px-4 py-3 text-left">Jadwal</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Telepon</th>
                        <th class="px-4 py-3 text-left">Status Booking</th>
                        <th class="px-4 py-3 text-left">Status Pembayaran</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @foreach ($bookings as $booking)
                        @php
                            $statusColor = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'booked' => 'bg-green-100 text-green-800',
                                'canceled' => 'bg-red-100 text-red-800',
                                'done' => 'bg-blue-100 text-blue-800',
                            ];

                            $paymentStatusColor = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'verified' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];

                            // Format data booking untuk modal
                            $bookingData = [
                                'id' => $booking->id,
                                'date' => $booking->date,
                                'start_time' => $booking->start_time,
                                'end_time' => $booking->end_time,
                                'total_price' => $booking->total_price,
                                'status' => $booking->status,
                                'user' => [
                                    'name' => $booking->user->name,
                                    'phone' => $booking->user->phone ?? '-',
                                ],
                                'lapangan' => [
                                    'name' => $booking->lapangan->name,
                                ],
                            ];

                            // Tambahkan data pembayaran jika ada
                            if ($booking->pembayaran) {
                                $bookingData['pembayaran'] = [
                                    'id' => $booking->pembayaran->id,
                                    'payment_method' => $booking->pembayaran->payment_method,
                                    'paid_amount' => $booking->pembayaran->paid_amount,
                                    'proof_image_url' => $booking->pembayaran->proof_image_url,
                                    'paid_at' => $booking->pembayaran->paid_at,
                                    'status' => $booking->pembayaran->status,
                                ];
                            }
                        @endphp

                        <tr class="hover:bg-gray-50">
                            <!-- Lapangan -->
                            <td class="px-4 py-4">
                                <div class="flex gap-3 items-center">
                                    <div class="w-12 h-12 bg-blue-500 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $booking->lapangan->name }}</div>
                                        <button @click="showDetail({{ json_encode($bookingData) }})"
                                            class="text-xs text-blue-500 hover:text-blue-700">
                                            Detail
                                        </button>
                                    </div>
                                </div>
                            </td>

                            <!-- Jadwal -->
                            <td class="px-4 py-4 text-gray-700">
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ \Carbon\Carbon::parse($booking->date)->format('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $booking->start_time }} - {{ $booking->end_time }}
                                </div>
                            </td>

                            <!-- Nama -->
                            <td class="px-4 py-4 text-gray-700">
                                {{ $booking->user->name }}
                            </td>

                            <!-- Telepon -->
                            <td class="px-4 py-4 text-gray-700">
                                {{ $booking->user->phone ?? '-' }}
                            </td>

                            <!-- Status Booking -->
                            <td class="px-4 py-4">
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-full {{ $statusColor[$booking->status] }}">
                                    {{ $booking->status }}
                                </span>
                            </td>

                            <!-- Status Pembayaran -->
                            <td class="px-4 py-4">
                                @if ($booking->pembayaran)
                                    <span
                                        class="px-3 py-1 text-xs font-medium rounded-full {{ $paymentStatusColor[$booking->pembayaran->status] }}">
                                        {{ $booking->pembayaran->status }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-800">
                                        Belum Bayar
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-4 py-4 text-center">
                                <button @click="openModalEdit = true; editingId='{{ $booking->id }}'"
                                    class="p-2 rounded-lg hover:bg-gray-100 text-gray-600" title="Edit Status Booking">
                                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Modal Edit Status Booking -->
        <div x-show="openModalEdit" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
            style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="bg-white rounded-lg shadow-xl w-full max-w-md relative z-10">
                    <form :action="'/booking/' + editingId" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h3 class="text-xl font-bold">Edit Status Booking</h3>
                        </div>
                        <div class="px-6 py-4 space-y-4">
                            <label class="block text-sm font-medium">Status</label>
                            <select name="status" required class="w-full border px-3 py-2 rounded-lg">
                                <option value="pending">Pending</option>
                                <option value="booked">Booked</option>
                                <option value="canceled">Canceled</option>
                                <option value="done">Done</option>
                            </select>
                        </div>
                        <div class="px-6 py-4 bg-gray-50 flex justify-end gap-3">
                            <button type="button" @click="openModalEdit = false"
                                class="px-4 py-2 border rounded-lg hover:bg-gray-100">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                Update
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Detail Booking -->
        <div x-show="openDetailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
            style="background-color: rgba(0, 0, 0, 0.5);">
            <div class="flex items-center justify-center min-h-screen p-4">
                <!-- Modal Content -->
                <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl relative z-10 max-h-[90vh] overflow-y-auto">
                    <!-- Header -->
                    <div
                        class="px-6 py-4 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white">
                        <h3 class="text-xl font-bold">Detail Booking</h3>
                        <button @click="openDetailModal = false" class="text-gray-400 hover:text-gray-600">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Body -->
                    <div class="px-6 py-4 space-y-4">
                        <template x-if="selectedBooking">
                            <!-- Informasi Booking -->
                            <div class="space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Nama Pemesan</p>
                                        <p class="font-medium" x-text="selectedBooking.user.name"></p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Telepon</p>
                                        <p class="font-medium" x-text="selectedBooking.user.phone || '-'"></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Lapangan</p>
                                        <p class="font-medium" x-text="selectedBooking.lapangan.name"></p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Tanggal</p>
                                        <p class="font-medium" x-text="formatDate(selectedBooking.date)"></p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Waktu</p>
                                        <p class="font-medium"
                                            x-text="selectedBooking.start_time + ' - ' + selectedBooking.end_time"></p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Durasi</p>
                                        <p class="font-medium">
                                            <span
                                                x-text="calculateDuration(selectedBooking.start_time, selectedBooking.end_time)"></span>
                                            jam
                                        </p>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Total Harga</p>
                                        <p class="font-bold text-lg">
                                            Rp <span x-text="formatCurrency(selectedBooking.total_price)"></span>
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600 mb-1">Status Booking</p>
                                        <span class="px-3 py-1 text-xs font-medium rounded-full"
                                            :class="getStatusClass(selectedBooking.status)"
                                            x-text="selectedBooking.status">
                                        </span>
                                    </div>
                                </div>

                                <!-- Informasi Pembayaran -->
                                <template x-if="selectedBooking.pembayaran">
                                    <div class="border-t pt-4 mt-4">
                                        <h4 class="font-bold text-lg mb-3">Informasi Pembayaran</h4>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Metode Pembayaran</p>
                                                <p class="font-medium" x-text="selectedBooking.pembayaran.payment_method">
                                                </p>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Jumlah Dibayar</p>
                                                <p class="font-medium">
                                                    Rp <span
                                                        x-text="formatCurrency(selectedBooking.pembayaran.paid_amount)"></span>
                                                </p>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-3">
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Status Pembayaran</p>
                                                <span class="px-3 py-1 text-xs font-medium rounded-full"
                                                    :class="getPaymentStatusClass(selectedBooking.pembayaran.status)"
                                                    x-text="selectedBooking.pembayaran.status">
                                                </span>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">Tanggal Bayar</p>
                                                <p class="font-medium"
                                                    x-text="selectedBooking.pembayaran.paid_at ? formatDateTime(selectedBooking.pembayaran.paid_at) : '-'">
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Bukti Transfer -->
                                        <div class="mt-4">
                                            <p class="text-sm text-gray-600 mb-2">Bukti Transfer</p>
                                            <template x-if="selectedBooking.pembayaran.proof_image_url">
                                                <div class="space-y-2">
                                                    <a :href="selectedBooking.pembayaran.proof_image_url" target="_blank"
                                                        class="inline-block">
                                                        <img :src="selectedBooking.pembayaran.proof_image_url"
                                                            alt="Bukti Transfer"
                                                            class="w-48 h-auto rounded-lg border border-gray-300 hover:opacity-90">
                                                    </a>
                                                    <p class="text-xs text-gray-500">
                                                        Klik gambar untuk melihat ukuran penuh
                                                    </p>
                                                </div>
                                            </template>
                                            <template x-if="!selectedBooking.pembayaran.proof_image_url">
                                                <p class="text-sm text-gray-500 italic">Tidak ada bukti transfer</p>
                                            </template>
                                        </div>

                                        <!-- Form Update Status Pembayaran -->
                                        <div class="mt-6 border-t pt-4">
                                            <h5 class="font-bold mb-3">Update Status Pembayaran</h5>
                                            <form @submit.prevent="updatePaymentStatus(selectedBooking.pembayaran.id)">
                                                @csrf
                                                @method('PUT')
                                                <div class="flex flex-col md:flex-row gap-3 items-start md:items-center">
                                                    <select x-model="paymentStatus"
                                                        class="border px-3 py-2 rounded-lg w-full md:w-auto md:flex-1">
                                                        <option value="pending">Pending</option>
                                                        <option value="verified">Verified</option>
                                                        <option value="rejected">Rejected</option>
                                                    </select>
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 w-full md:w-auto">
                                                        Update Status
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </template>

                                <template x-if="!selectedBooking.pembayaran">
                                    <div class="border-t pt-4 mt-4">
                                        <p class="text-sm text-gray-500 italic">Belum ada informasi pembayaran</p>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex justify-end sticky bottom-0">
                        <button @click="openDetailModal = false"
                            class="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                            Tutup
                        </button>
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

    <script>
        function bookingData() {
            return {
                openModalEdit: false,
                editingId: null,
                openDetailModal: false,
                selectedBooking: null,
                paymentStatus: 'pending',

                init() {
                    console.log('Booking data initialized');
                },

                showDetail(booking) {
                    console.log('Showing detail for booking:', booking);
                    this.selectedBooking = booking;
                    this.paymentStatus = booking.pembayaran ? booking.pembayaran.status : 'pending';
                    this.openDetailModal = true;
                },

                calculateDuration(start, end) {
                    try {
                        const startTime = new Date('2000-01-01T' + start);
                        const endTime = new Date('2000-01-01T' + end);
                        const diff = (endTime - startTime) / (1000 * 60 * 60);
                        return diff.toFixed(1);
                    } catch (error) {
                        console.error('Error calculating duration:', error);
                        return '0';
                    }
                },

                formatDate(dateString) {
                    try {
                        const date = new Date(dateString);
                        return date.toLocaleDateString('id-ID', {
                            weekday: 'long',
                            year: 'numeric',
                            month: 'long',
                            day: 'numeric'
                        });
                    } catch (error) {
                        return dateString;
                    }
                },

                formatDateTime(dateTimeString) {
                    try {
                        const date = new Date(dateTimeString);
                        return date.toLocaleString('id-ID');
                    } catch (error) {
                        return dateTimeString;
                    }
                },

                formatCurrency(amount) {
                    try {
                        return new Intl.NumberFormat('id-ID').format(amount || 0);
                    } catch (error) {
                        return amount || '0';
                    }
                },

                getStatusClass(status) {
                    const classes = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'booked': 'bg-green-100 text-green-800',
                        'canceled': 'bg-red-100 text-red-800',
                        'done': 'bg-blue-100 text-blue-800'
                    };
                    return classes[status] || 'bg-gray-100 text-gray-800';
                },

                getPaymentStatusClass(status) {
                    const classes = {
                        'pending': 'bg-yellow-100 text-yellow-800',
                        'verified': 'bg-green-100 text-green-800',
                        'rejected': 'bg-red-100 text-red-800'
                    };
                    return classes[status] || 'bg-gray-100 text-gray-800';
                },

                async updatePaymentStatus(paymentId) {
                    try {
                        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

                        if (!csrfToken) {
                            alert('CSRF token not found');
                            return;
                        }

                        const response = await fetch(`/pembayaran/${paymentId}/update`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                payment_status: this.paymentStatus
                            })
                        });

                        const result = await response.json();

                        if (result.success) {
                            alert('Status pembayaran berhasil diupdate');
                            location.reload();
                        } else {
                            alert(result.message || 'Gagal mengupdate status pembayaran');
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        alert('Terjadi kesalahan. Silakan coba lagi.');
                    }
                }
            }
        }
    </script>
@endsection