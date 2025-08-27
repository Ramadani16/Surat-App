<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Models\KategoriSurat;
use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\KategoriSuratController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\BiodataPegawaiController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\DashboardKpuController;
use App\Http\Controllers\SuratMasukKpuController;






Route::get('/', function () {
    // Kalau belum login, arahkan ke login
    if (!auth()->check()) {
        return redirect()->route('login');
    }

    // Kalau sudah login, arahkan sesuai role
    $role = auth()->user()->role;
    if ($role === 'sub_umum') {
        return redirect('/dashboard-sub');
    } elseif ($role === 'pegawai_kpu') {
        return redirect('/dashboard-kpu');
    }
    
    return redirect()->route('login');
});

// Dashboard untuk Sub Umum & Logistik
Route::middleware(['auth', 'role:sub_umum'])->group(function () {
    Route::get('/dashboard-sub', [DashboardController::class, 'index'])->name('dashboard.sub');

    Route::resource('surat-masuk', SuratMasukController::class);
    Route::resource('surat-keluar', SuratKeluarController::class);
    Route::resource('kategori-surat', KategoriSuratController::class);

    Route::get('/biodata-pegawai', [BiodataPegawaiController::class, 'index'])->name('biodata.index');
    Route::post('/biodata-pegawai', [BiodataPegawaiController::class, 'store'])->name('biodata.store');
    Route::put('/biodata-pegawai/{id}', [BiodataPegawaiController::class, 'update'])->name('biodata.update');
    Route::delete('/biodata-pegawai/{id}', [BiodataPegawaiController::class, 'destroy'])->name('biodata.destroy');

    Route::get('/surat-masuk/{id}/download', [SuratMasukController::class, 'download'])->name('surat-masuk.download');
    Route::get('/surat-keluar/{id}/download', [SuratKeluarController::class, 'download'])->name('surat-keluar.download');

    Route::get('/laporan-surat', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan-surat', [LaporanController::class, 'store'])->name('laporan.store');
    Route::delete('/laporan-surat/{id}', [LaporanController::class, 'destroy'])->name('laporan.destroy');
    Route::get('/laporan/preview/{id}', [LaporanController::class, 'preview'])->name('laporan.preview');

    Route::get('/ruangan', [RuanganController::class, 'index'])->name('ruangan.index');
    Route::post('/ruangan', [RuanganController::class, 'store'])->name('ruangan.store');
    Route::put('/ruangan/{ruangan}', [RuanganController::class, 'update'])->name('ruangan.update');
    Route::delete('/ruangan/{ruangan}', [RuanganController::class, 'destroy'])->name('ruangan.destroy');
});


Route::middleware(['auth', 'role:pegawai_kpu'])->group(function () {
    Route::get('/dashboard-kpu', [DashboardKpuController::class, 'index'])->name('dashboard.kpu');

    Route::get('kpu/surat-masuk', [SuratMasukKpuController::class, 'index'])->name('masuk.surat');

    Route::get('/lihat-surat', [SuratKeluarController::class, 'index'])->name('lihat.surat');
});





require __DIR__.'/auth.php';
