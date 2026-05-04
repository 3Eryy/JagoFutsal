<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarBookingController extends Controller
{
    public function index(Request $request)
    {
        $query = Booking::query()->with(['user', 'lapangan', 'pembayaran']);

        // Search
        if ($request->search) {
            $query->whereHas('lapangan', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        // Filter lapangan
        if ($request->lapangan) {
            $query->where('lapangan_id', $request->lapangan);
        }

        // Filter status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        $bookings = $query->get();
        $lapangans = Lapangan::all();

        return view('admin.booking.index', compact(['bookings', 'lapangans']));
    }

    public function edit($id)
    {
        $bookings = Booking::find($id);
        return view('booking.edit', ['booking' => $bookings]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,booked,done,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status berhasil diupdate');
    }

    // Tambahkan method baru untuk update status pembayaran
    public function updatePembayaran(Request $request, $id)
    {
        $request->validate([
            'payment_status' => 'required|in:pending,verified,rejected'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        
        $pembayaran->update([
            'status' => $request->payment_status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        // Jika pembayaran verified, update status booking menjadi booked
        if ($request->payment_status == 'verified') {
            $pembayaran->booking->update(['status' => 'booked']);
        }

        return response()->json(['success' => true, 'message' => 'Status pembayaran berhasil diupdate']);
    }
}