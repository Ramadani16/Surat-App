<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardKpuController extends Controller
{
    public function index()
    {
        // Ambil biodata pegawai sesuai user login
        $pegawai = \App\Models\BiodataPegawai::with('ruangan')
    ->where('user_id', auth()->id())
    ->first();


        // Default kosong
        $suratMasuk = collect();

        if ($pegawai && isset($pegawai->ruangan_id)) {
            $suratMasuk = DB::table('surat_masuk')
                ->where('ruangan_id', $pegawai->ruangan_id)
                ->orderByDesc('tanggal_surat')
                ->get();
        }

        return Inertia::render('SuratMasukKpu', [
            'pegawai'    => $pegawai,
            'suratMasuk' => $suratMasuk,
        ]);
    }
}
