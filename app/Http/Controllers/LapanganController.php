<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;

class LapanganController extends Controller
{
    public function index(Request $request)
    {
        $query = Lapangan::query();

        // jika pencarian berdasarkan nama
        if ($request->has('search') && !empty($request->search)) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%'. $searchTerm . '%' )
                  ->orWhere('type', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        $lapangans = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();
        return view('admin.lapangan.index', ['lapangans' => $lapangans]);
    }

    public function create() {
        return view('lapangan.create');
    }

    // fungsi untuk mengirim data ke tb_lapangan yang ada di database jagofutsal
    public function store(Request $request) {
        $request->validate([
            'name' => 'required|max:225',
            'type' => 'required|max:225',
            'price_per_hour' => 'required|max:225',
            'status' => 'required|max:225',
            'description' => 'required|max:225',
            'image_url' => 'required|max:225'
        ]);

        Lapangan::create([
            'name' => $request->name,
            'type' => $request->type,
            'price_per_hour' => $request->price_per_hour,
            'status' => $request->status,
            'description' =>$request->description,
            'image_url' => $request->image_url
        ]);

        return redirect('/lapangan')->with('succes', 'Data lapangan berhasil ditambahkan');
    }

    // fungsi untuk hapus data barang
    public function destroy($id) {
        $lapangan = Lapangan::find($id);
        $lapangan->delete();

        return redirect('/lapangan')->with('succes', 'Data lapangan berhasil dihapus');
    }

    //fungsi untuk edit data
    public function edit($id) {
        $lapangan = Lapangan::find($id);
        return view('lapangan.edit', ['lapangan' => $lapangan]);
    }

    // fungsi untuk update data lapangan
    public function update(Request $request, $id) {

        $request->validate([
            'name' => 'required|max:225',
            'type' => 'required|max:225',
            'price_per_hour' => 'required|max:225',
            'status' => 'required|max:225',
            'description' => 'required|max:225',
            'image_url' => 'required|max:225'
        ]);

        // Cari lapangan dan update
        $lapangan = Lapangan::find($id);
        $lapangan->update([
            'name' => $request->name,
            'type' => $request->type,
            'price_per_hour' => $request->price_per_hour,
            'status' => $request->status,
            'description' =>$request->description,
            'image_url' => $request->image_url
        ]);

        return redirect('/lapangan')->with('succes', 'Data lapangan berhasil diupdate');
    }
}