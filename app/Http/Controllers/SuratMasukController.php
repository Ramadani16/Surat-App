<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\KategoriSurat;
use App\Models\Ruangan; // import model ruangan
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SuratMasukController extends Controller
{
    public function index()
    {
        return Inertia::render('SuratMasuk', [
            'surat' => SuratMasuk::with(['kategori', 'ruangan'])->latest()->get(), // load ruangan
            'kategori' => KategoriSurat::all(),
            'ruangan' => Ruangan::all(), // kirim semua ruangan untuk filter atau dropdown
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|unique:surat_masuk,nomor_surat',
            'tanggal_surat' => 'required|date',
            'asal_surat' => 'required|string',
            'perihal' => 'required|string',
            'deskripsi' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048',
            'kategori_id' => 'nullable|exists:kategori_surat,id',
            'ruangan_id' => 'nullable|exists:ruangan,id', // validasi ruangan
        ]);

        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $data['created_by'] = auth()->id();

        SuratMasuk::create($data);

        return to_route('surat-masuk.index')->with('success', 'Surat Masuk berhasil ditambahkan');
    }

    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        $data = $request->validate([
            'nomor_surat' => 'required|unique:surat_masuk,nomor_surat,' . $suratMasuk->id,
            'tanggal_surat' => 'required|date',
            'asal_surat' => 'required|string',
            'perihal' => 'required|string',
            'deskripsi' => 'nullable|string',
            'file_surat' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048',
            'kategori_id' => 'nullable|exists:kategori_surat,id',
            'ruangan_id' => 'nullable|exists:ruangan,id', // validasi ruangan
        ]);

        if ($request->hasFile('file_surat')) {
            if ($suratMasuk->file_surat && Storage::disk('public')->exists($suratMasuk->file_surat)) {
                Storage::disk('public')->delete($suratMasuk->file_surat);
            }

            $data['file_surat'] = $request->file('file_surat')->store('surat_masuk', 'public');
        }

        $suratMasuk->update($data);

        return to_route('surat-masuk.index')->with('success', 'Surat Masuk berhasil diperbarui');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        if ($suratMasuk->file_surat && Storage::disk('public')->exists($suratMasuk->file_surat)) {
            Storage::disk('public')->delete($suratMasuk->file_surat);
        }

        $suratMasuk->delete();

        return to_route('surat-masuk.index')->with('success', 'Surat Masuk berhasil dihapus');
    }

    public function download($id)
    {
        $surat = SuratMasuk::findOrFail($id);

        if (!$surat->file_surat || !Storage::disk('public')->exists($surat->file_surat)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $surat->file_surat);
        $fileName = basename($surat->file_surat);

        return response()->download($filePath, $fileName);
    }
}
