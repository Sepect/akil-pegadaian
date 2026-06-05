<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterLokasi extends Model
{
    use HasFactory;

    protected $table = 'master_lokasi';
    protected $primaryKey = 'id_lokasi';

    protected $fillable = [
        'kode_lokasi',
        'nama_blok',
        'kapasitas',
        'terisi',
    ];

    public function kendaraan()
    {
        return $this->hasMany(Kendaraan::class, 'lokasi_id', 'id_lokasi');
    }
}
