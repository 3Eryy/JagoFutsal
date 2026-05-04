<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use App\Models\Ulasan;
use Symfony\Component\HttpFoundation\Request;

class LapanganUserController extends Controller
{
    public function index(Request $request)
    {
        $query = Lapangan::with(['ulasans.user']);

        // filter search
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%$searchTerm%")
                    ->orWhere('description', 'like', "%$searchTerm%");
            });
        }

        $lapangans = $query->orderBy('created_at', 'desc')->get();

        return view('user.lapangan.index', compact('lapangans'));
    }
}
