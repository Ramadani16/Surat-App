<?php

namespace App\Http\Controllers;

use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KategoriSuratController extends Controller
{
    public function index()
    {
        return Inertia::render('KategoriSurat', [
            'kategori' => KategoriSurat::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|unique:kategori_surat,nama_kategori',
            'deskripsi' => 'nullable',
        ]);

        KategoriSurat::create($data);

        return back()->with('success', 'Kategori berhasil ditambahkan');
    }

    public function update(Request $request, KategoriSurat $kategoriSurat)
    {
        $data = $request->validate([
            'nama_kategori' => 'required|unique:kategori_surat,nama_kategori,' . $kategoriSurat->id,
            'deskripsi' => 'nullable',
        ]);

        $kategoriSurat->update($data);

        return back()->with('success', 'Kategori berhasil diperbarui');
    }

    public function destroy(KategoriSurat $kategoriSurat)
    {
        $kategoriSurat->delete();
        return back()->with('success', 'Kategori berhasil dihapus');
    }
}
