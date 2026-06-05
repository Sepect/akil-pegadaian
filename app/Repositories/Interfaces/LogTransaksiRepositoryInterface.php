<?php
namespace App\Repositories\Interfaces;

interface LogTransaksiRepositoryInterface
{
    public function logAction($kendaraanId, $userId, $aktivitas, $keterangan);
    public function getAllLogs();
}
