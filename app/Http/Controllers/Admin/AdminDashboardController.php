<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // Get current user
        $user = auth()->user()->name;

        // Stats untuk cards
        $stats = [
            'ready' => DB::table('tb_lapangan')
                ->where('status', 'ready')
                ->count(),
            
            'pending' => DB::table('tb_booking')
                ->where('status', 'pending')
                ->count(),
            
            'booking_today' => DB::table('tb_booking')
                ->whereDate('date', Carbon::today())
                ->whereIn('status', ['pending', 'booked'])
                ->count(),
            
            'total_lapangan' => DB::table('tb_lapangan')->count()
        ];

        // Data untuk bar chart - Jumlah booking per lapangan
        $bookingPerLapangan = DB::table('tb_booking')
            ->join('tb_lapangan', 'tb_booking.lapangan_id', '=', 'tb_lapangan.id')
            ->select(
                'tb_lapangan.name',
                DB::raw('COUNT(tb_booking.id) as total_booking')
            )
            ->groupBy('tb_lapangan.id', 'tb_lapangan.name')
            ->orderBy('tb_lapangan.name')
            ->get();

        // Data untuk pie chart - Rating per lapangan
        $ratingPerLapangan = DB::table('tb_ulasan')
            ->join('tb_lapangan', 'tb_ulasan.lapangan_id', '=', 'tb_lapangan.id')
            ->select(
                'tb_lapangan.name',
                DB::raw('AVG(CAST(tb_ulasan.ratting AS DECIMAL(3,2))) as avg_rating'),
                DB::raw('COUNT(tb_ulasan.id) as total_ulasan')
            )
            ->groupBy('tb_lapangan.id', 'tb_lapangan.name')
            ->orderBy('tb_lapangan.name')
            ->get();

        // Hitung persentase untuk pie chart
        $totalUlasan = $ratingPerLapangan->sum('total_ulasan');
        $ratingPerLapangan = $ratingPerLapangan->map(function($item) use ($totalUlasan) {
            $item->percentage = $totalUlasan > 0 
                ? round(($item->total_ulasan / $totalUlasan) * 100, 2) 
                : 0;
            return $item;
        });

        // Data booking terbaru
        $recentBookings = DB::table('tb_booking')
            ->join('tb_lapangan', 'tb_booking.lapangan_id', '=', 'tb_lapangan.id')
            ->join('tb_users', 'tb_booking.user_id', '=', 'tb_users.id')
            ->select(
                'tb_booking.id',
                'tb_booking.date',
                'tb_booking.start_time',
                'tb_booking.end_time',
                'tb_booking.status',
                'tb_lapangan.name as lapangan_name',
                'tb_users.name as user_name'
            )
            ->orderBy('tb_booking.created_at', 'desc')
            ->limit(10)
            ->get();

        // Format data untuk Chart.js
        $chartData = [
            'booking' => [
                'labels' => $bookingPerLapangan->pluck('name')->toArray(),
                'data' => $bookingPerLapangan->pluck('total_booking')->toArray()
            ],
            'rating' => [
                'labels' => $ratingPerLapangan->pluck('name')->toArray(),
                'data' => $ratingPerLapangan->pluck('percentage')->toArray()
            ]
        ];

        return view('admin.dashboard_admin', compact(
            'user',
            'stats',
            'chartData',
            'recentBookings'
        ));
    }

    // Method tambahan untuk mendapatkan data statistik per periode
    public function getBookingStats(Request $request)
    {
        $period = $request->input('period', 'week'); // week, month, year

        $query = DB::table('tb_booking')
            ->select(
                DB::raw('DATE(date) as booking_date'),
                DB::raw('COUNT(id) as total')
            )
            ->groupBy('booking_date')
            ->orderBy('booking_date');

        switch ($period) {
            case 'week':
                $query->where('date', '>=', Carbon::now()->subWeek());
                break;
            case 'month':
                $query->where('date', '>=', Carbon::now()->subMonth());
                break;
            case 'year':
                $query->where('date', '>=', Carbon::now()->subYear());
                break;
        }

        $stats = $query->get();

        return response()->json($stats);
    }

    // Method untuk mendapatkan lapangan paling populer
    public function getPopularLapangan()
    {
        $popular = DB::table('tb_booking')
            ->join('tb_lapangan', 'tb_booking.lapangan_id', '=', 'tb_lapangan.id')
            ->select(
                'tb_lapangan.name',
                'tb_lapangan.type',
                DB::raw('COUNT(tb_booking.id) as total_booking'),
                DB::raw('SUM(tb_booking.total_price) as total_revenue')
            )
            ->where('tb_booking.status', '!=', 'canceled')
            ->groupBy('tb_lapangan.id', 'tb_lapangan.name', 'tb_lapangan.type')
            ->orderBy('total_booking', 'desc')
            ->limit(5)
            ->get();

        return response()->json($popular);
    }

    // Method untuk mendapatkan revenue statistics
    public function getRevenueStats()
    {
        $today = DB::table('tb_booking')
            ->where('status', 'done')
            ->whereDate('date', Carbon::today())
            ->sum('total_price');

        $thisMonth = DB::table('tb_booking')
            ->where('status', 'done')
            ->whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->sum('total_price');

        $thisYear = DB::table('tb_booking')
            ->where('status', 'done')
            ->whereYear('date', Carbon::now()->year)
            ->sum('total_price');

        return response()->json([
            'today' => $today,
            'this_month' => $thisMonth,
            'this_year' => $thisYear
        ]);
    }
}