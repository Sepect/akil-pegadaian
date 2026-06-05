<?php
namespace App\Repositories\Eloquent;

use App\Models\LogTransaksi;
use App\Repositories\Interfaces\LogTransaksiRepositoryInterface;

class LogTransaksiRepository implements LogTransaksiRepositoryInterface
{
    public function logAction($kendaraanId, $userId, $aktivitas, $keterangan = null)
    {
        return LogTransaksi::create([
            'kendaraan_id' => $kendaraanId,
            'user_id' => $userId,
            'aktivitas' => $aktivitas,
            'keterangan' => $keterangan
        ]);
    }

    public function getAllLogs()
    {
        return LogTransaksi::with(['kendaraan', 'user'])->orderBy('waktu_aksi', 'desc')->get();
    }
}
