<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\KategoriSurat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class SuratKeluarController extends Controller
{
    /**
     * Index digunakan untuk dua role:
     * - Admin (sub_umum): render halaman admin
     * - Pegawai KPU: render halaman lihat surat
     */
    public function index()
    {
        $suratKeluar = SuratKeluar::with('kategori')->latest()->get();

        // Cek role pengguna saat ini
        $role = auth()->user()->role;

        if ($role === 'pegawai_kpu') {
            return Inertia::render('LihatSurat', [
                'suratKeluar' => $suratKeluar,
            ]);
        }

        // Default: role sub_umum (admin)
        return Inertia::render('SuratKeluar', [
            'surat' => $suratKeluar,
            'kategori' => KategoriSurat::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_surat'   => 'required|unique:surat_keluar,nomor_surat',
            'tanggal_surat' => 'required|date',
            'tujuan_surat'  => 'required|string',
            'perihal'       => 'required|string',
            'deskripsi'     => 'nullable|string',
            'file_surat'    => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048',
            'kategori_id'   => 'nullable|exists:kategori_surat,id',
        ]);

        if ($request->hasFile('file_surat')) {
            $data['file_surat'] = $request->file('file_surat')->store('surat_keluar', 'public');
        }

        $data['created_by'] = auth()->id();

        SuratKeluar::create($data);

        return to_route('surat-keluar.index')->with('success', 'Surat Keluar berhasil ditambahkan');
    }

    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $data = $request->validate([
            'nomor_surat'   => 'required|unique:surat_keluar,nomor_surat,' . $suratKeluar->id,
            'tanggal_surat' => 'required|date',
            'tujuan_surat'  => 'required|string',
            'perihal'       => 'required|string',
            'deskripsi'     => 'nullable|string',
            'file_surat'    => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png|max:2048',
            'kategori_id'   => 'nullable|exists:kategori_surat,id',
        ]);

        if ($request->hasFile('file_surat')) {
            if ($suratKeluar->file_surat && Storage::disk('public')->exists($suratKeluar->file_surat)) {
                Storage::disk('public')->delete($suratKeluar->file_surat);
            }

            $data['file_surat'] = $request->file('file_surat')->store('surat_keluar', 'public');
        }

        $suratKeluar->update($data);

        return to_route('surat-keluar.index')->with('success', 'Surat Keluar berhasil diperbarui');
    }

    public function destroy(SuratKeluar $suratKeluar)
    {
        if ($suratKeluar->file_surat && Storage::disk('public')->exists($suratKeluar->file_surat)) {
            Storage::disk('public')->delete($suratKeluar->file_surat);
        }

        $suratKeluar->delete();

        return to_route('surat-keluar.index')->with('success', 'Surat Keluar berhasil dihapus');
    }

    public function download($id)
    {
        $surat = SuratKeluar::findOrFail($id);

        if (!$surat->file_surat || !Storage::disk('public')->exists($surat->file_surat)) {
            return back()->with('error', 'File tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $surat->file_surat);
        $fileName = basename($surat->file_surat);

        return response()->download($filePath, $fileName);
    }
}
