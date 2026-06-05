<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $primaryKey = 'id_kendaraan';

    protected $fillable = [
        'nomor_sbg',
        'nik_nasabah',
        'nama_nasabah',
        'nomor_polisi',
        'merk_tipe',
        'status',
        'lokasi_id',
        'foto_kendaraan',
    ];

    public function lokasi()
    {
        return $this->belongsTo(MasterLokasi::class, 'lokasi_id', 'id_lokasi');
    }

    public function logTransaksi()
    {
        return $this->hasMany(LogTransaksi::class, 'kendaraan_id', 'id_kendaraan');
    }
}
