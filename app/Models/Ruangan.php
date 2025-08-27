<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';
    protected $fillable = ['nama_ruangan'];


 public function pegawais()
    {
        return $this->hasMany(BiodataPegawai::class, 'ruangan_id', 'id');
    }
}