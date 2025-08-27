<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Models\KategoriSurat;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik dasar
        $stats = [
            'suratMasukHariIni' => SuratMasuk::whereDate('created_at', today())->count(),
            'suratKeluarBulanIni' => SuratKeluar::whereMonth('created_at', now()->month)->count(),
            'totalKategori' => KategoriSurat::count(),
        ];

        // Ambil 5 aktivitas terbaru (gabungan surat masuk & keluar)
        $recentActivities = collect()
            ->merge(SuratMasuk::latest()->take(5)->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => 'Surat Masuk',
                    'description' => $item->perihal ?? 'Surat Masuk',
                    'date' => $item->created_at->format('d M Y H:i'),
                ];
            }))
            ->merge(SuratKeluar::latest()->take(5)->get()->map(function ($item) {
                return [
                    'id' => $item->id,
                    'type' => 'Surat Keluar',
                    'description' => $item->perihal ?? 'Surat Keluar',
                    'date' => $item->created_at->format('d M Y H:i'),
                ];
            }))
            ->sortByDesc('date')
            ->take(5)
            ->values();

        return Inertia::render('DashboardSub', [
            'stats' => $stats,
            'recentActivities' => $recentActivities,
        ]);
    }
}
