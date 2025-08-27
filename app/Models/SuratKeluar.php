<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar';
    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'tujuan_surat',
        'perihal',
        'deskripsi',
        'file_surat',
        'kategori_id',
        'created_by'
    ];

    public function kategori()
    {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Contoh model SuratMasuk
public function getFileSuratAttribute()
{
    return $this->attributes['file_surat']; // atau 'file' atau 'path', tergantung field kamu
}

}
