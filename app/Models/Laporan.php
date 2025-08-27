<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $primaryKey = 'laporanId';

    protected $fillable = [
        'tipeLaporan',
        'tanggalDibuat',
        'surat_id',
    ];
}

