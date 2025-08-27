<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\BiodataPegawai;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class SuratMasukKpuController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ambil pegawai berdasarkan user login
        $pegawai = BiodataPegawai::where('user_id', $user->id)->first();

        if (!$pegawai) {
            return Inertia::render('SuratMasukKpu', [
                'pegawai'    => null,
                'suratMasuk' => [],
                'authUser'   => $user,
                'message'    => 'Data pegawai tidak ditemukan',
            ]);
        }

        // ambil surat masuk sesuai ruangan pegawai login
        $suratMasuk = SuratMasuk::with(['kategori', 'ruangan'])
            ->where('ruangan_id', $pegawai->ruangan_id) // filter berdasarkan ruangan pegawai
            ->latest()
            ->get();
dd([
    'pegawai' => $pegawai,
    'ruangan_id_pegawai' => $pegawai?->ruangan_id,
    'surat_masuk_semua' => \App\Models\SuratMasuk::pluck('ruangan_id')->toArray(),
]);

        return Inertia::render('SuratMasukKpu', [
            'pegawai'    => $pegawai,
            'suratMasuk' => $suratMasuk,
            'authUser'   => $user,
            'message'    => $suratMasuk->isEmpty()
                ? 'Tidak ada surat masuk untuk ruangan Anda'
                : null,
        ]);
    }
}
