<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk';
    protected $fillable = [
        'nomor_surat',
        'tanggal_surat',
        'asal_surat',
        'perihal',
        'deskripsi',
        'file_surat',
        'kategori_id',
        'created_by',
        'ruangan_id', // ditambahkan
    ];

    // Relasi ke kategori
    public function kategori()
    {
        return $this->belongsTo(KategoriSurat::class, 'kategori_id');
    }

    // Relasi ke user (pembuat surat)
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Relasi ke ruangan
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id');
    }

    // Akses file surat
    public function getFileSuratAttribute()
    {
        return $this->attributes['file_surat']; 
    }
}
