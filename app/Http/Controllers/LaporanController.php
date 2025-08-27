<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    // Halaman utama laporan
    public function index()
    {
        $laporan = Laporan::orderBy('tanggalDibuat', 'desc')->get()->map(function ($item) {
            return [
                'laporanId'     => $item->laporanId,
                'tipeLaporan'   => $item->tipeLaporan, // tetap asli: masuk/keluar
                'tanggalDibuat' => $item->tanggalDibuat,
            ];
        });

        return Inertia::render('LaporanSurat', [
            'laporan'     => $laporan,
            'suratMasuk'  => SuratMasuk::select('id', 'nomor_surat')->get(),
            'suratKeluar' => SuratKeluar::select('id', 'nomor_surat')->get(),
        ]);
    }

    // Simpan laporan baru
    public function store(Request $request)
    {
        $request->validate([
            'tipeLaporan'   => 'required|in:masuk,keluar',
            'tanggalDibuat' => 'required|date',
            'surat_id'      => 'required|integer',
        ]);

        Laporan::create([
            'tipeLaporan'   => $request->tipeLaporan,
            'tanggalDibuat' => $request->tanggalDibuat,
            'surat_id'      => $request->surat_id,
        ]);

        return redirect()->back();
    }

    // Preview laporan dalam bentuk PDF
    public function preview($id)
    {
        $laporan = Laporan::findOrFail($id);

        $surat = $laporan->tipeLaporan === 'masuk'
            ? SuratMasuk::find($laporan->surat_id)
            : SuratKeluar::find($laporan->surat_id);

        if (!$surat) {
            abort(404, 'Surat tidak ditemukan');
        }

        $pdf = Pdf::loadView('pdf.laporan', [
            'laporan' => $laporan,
            'surat'   => $surat,
        ]);

        return $pdf->stream('laporan-' . $laporan->laporanId . '.pdf');
    }

    // Download file surat asli
    public function download($id)
    {
        $laporan = Laporan::findOrFail($id);

        $folder = $laporan->tipeLaporan === 'masuk' ? 'surat_masuk' : 'surat_keluar';

        $surat = $laporan->tipeLaporan === 'masuk'
            ? SuratMasuk::find($laporan->surat_id)
            : SuratKeluar::find($laporan->surat_id);

        if (!$surat || !$surat->file_surat) {
            abort(404, 'File tidak ditemukan');
        }

        $path = storage_path("app/public/{$folder}/" . $surat->file_surat);

        if (!file_exists($path)) {
            abort(404, 'File tidak ditemukan di server');
        }

        return response()->download($path);
    }
    public function destroy($id)
{
    $laporan = Laporan::findOrFail($id);
    $laporan->delete();

    return redirect()->back();
}

}
