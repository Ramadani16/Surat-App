<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\BiodataPegawai; // pastikan ada model ini
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SuratMasukKpuController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil biodata pegawai sesuai user login
        $pegawai = DB::table('biodata_pegawai')
            ->where('pegawaiId', $user->id)
            ->first();

        // Ambil surat masuk sesuai ruangan pegawai
        $suratMasuk = collect();
        if ($pegawai && $pegawai->ruangan_id) {
            $suratMasuk = SuratMasuk::with(['kategori', 'ruangan'])
                ->where('ruangan_id', $pegawai->ruangan_id)
                ->latest()
                ->get();
        }
dd([
    'pegawai' => $pegawai,
    'suratMasuk_count' => $suratMasuk->count(),
]);

        return Inertia::render('SuratMasukKpu', [
            'pegawai' => $pegawai,
            'suratMasuk' => $suratMasuk,
        ]);
    }
}
