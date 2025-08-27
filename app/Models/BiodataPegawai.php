<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiodataPegawai extends Model
{
    protected $table = 'biodata_pegawai';
    protected $primaryKey = 'pegawaiId';
    public $incrementing = true;

    protected $fillable = [
        'nama',
        'nip',
        'jabatan',
        'email',
        'noHP',
        'ruangan_id',
        'user_id' // ✅ tambahin ini
    ];

    // Relasi ke ruangan
    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'ruangan_id', 'id');
    }
public function user()
{
    return $this->belongsTo(User::class, 'user_id', 'id');
}

public function suratMasuk()
{
    return $this->hasMany(SuratMasuk::class, 'ruangan_id', 'ruangan_id');
}

}
