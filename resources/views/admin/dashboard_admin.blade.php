@extends('layouts.admin')

@section('content')
    <div class="p-6 bg-gray-100 min-h-screen">
        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Halo {{ auth()->user()->name }} 👋</h1>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <!-- Ready Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-gray-600 text-sm font-medium">Ready</h3>
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['ready'] }}</p>
                <p class="text-xs text-gray-500">Lapangan siap booking</p>
            </div>

            <!-- Pending Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-gray-600 text-sm font-medium">Pending</h3>
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['pending'] }}</p>
                <p class="text-xs text-gray-500">Booking belum disetujui</p>
            </div>

            <!-- Booking Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-gray-600 text-sm font-medium">Booking</h3>
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                        </path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['booking_today'] }}</p>
                <p class="text-xs text-gray-500">Jumlah booking hari ini</p>
            </div>

            <!-- Lapangan Card -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-gray-600 text-sm font-medium">Lapangan</h3>
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7">
                        </path>
                    </svg>
                </div>
                <p class="text-3xl font-bold text-gray-800 mb-1">{{ $stats['total_lapangan'] }}</p>
                <p class="text-xs text-gray-500">Jumlah lapangan</p>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Bar Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Jumlah booking disetiap lapangan</h3>
                <div class="relative h-64">
                    <canvas id="bookingChart" height="250"></canvas>
                </div>
            </div>

            <!-- Pie Chart -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Ratting lapangan</h3>
                <div class="relative h-64">
                    <canvas id="ratingChart" height="250"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Bookings -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Data booking terbaru</h3>

            <div class="space-y-3">
                <!-- Booking -->
                @foreach ($recentBookings as $recentBooking)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div class="flex items-center space-x-4">
                            <div class="bg-blue-500 rounded-lg p-3">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $recentBooking->lapangan_name }}</p>
                                <p class="text-sm text-gray-600">{{ $recentBooking->user_name }}</p>
                                <p class="text-xs text-gray-500 flex items-center mt-1">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    {{ $recentBooking->date }} | {{ $recentBooking->start_time }} -
                                    {{ $recentBooking->end_time }}
                                </p>
                            </div>
                        </div>

                        <span class="px-4 py-1 bg-green-100 text-green-700 text-sm font-medium rounded-full">
                            {{ $recentBooking->status }}
                        </span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const bookingLabels = {!! json_encode($chartData['booking']['labels']) !!};
            const bookingValues = {!! json_encode($chartData['booking']['data']) !!};

            const ratingLabels = {!! json_encode($chartData['rating']['labels']) !!};
            const ratingValues = {!! json_encode($chartData['rating']['data']) !!};

            const bookingCtx = document.getElementById('bookingChart').getContext('2d');

            new Chart(bookingCtx, {
                type: 'bar',
                data: {
                    labels: bookingLabels,
                    datasets: [{
                        label: 'Jumlah Booking',
                        data: bookingValues,
                        backgroundColor: '#8B5CF6',
                        borderRadius: 5,
                        barThickness: 40
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            const ratingCtx = document.getElementById('ratingChart').getContext('2d');

            new Chart(ratingCtx, {
                type: 'pie',
                data: {
                    labels: ratingLabels,
                    datasets: [{
                        data: ratingValues,
                        backgroundColor: [
                            '#8B5CF6', '#EC4899', '#3B82F6',
                            '#F59E0B', '#10B981', '#6366F1', '#14B8A6'
                        ]
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return context.label + ': ' + context.parsed + '%';
                                }
                            }
                        }
                    }
                }
            });
        </script>
    @endpush
@endsection
