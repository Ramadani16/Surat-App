<?php

namespace App\Http\Controllers;

use App\Models\Ruangan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RuanganController extends Controller
{
    // Menampilkan halaman
    public function index()
    {
        $ruangans = Ruangan::latest()->get();
        return Inertia::render('Ruangan', [
            'ruangans' => $ruangans
        ]);
    }

    // Menyimpan data baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:255|unique:ruangan'
        ]);

        Ruangan::create($validated);

        return redirect()->back()->with('success', 'Ruangan berhasil ditambahkan!');
    }

    // Mengupdate data
    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'nama_ruangan' => 'required|string|max:255|unique:ruangan,nama_ruangan,'.$ruangan->id
        ]);

        $ruangan->update($validated);

        return redirect()->back()->with('success', 'Ruangan berhasil diperbarui!');
    }

    // Menghapus data
    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();
        return redirect()->back()->with('success', 'Ruangan berhasil dihapus!');
    }
}