<?php
namespace App\Services;

use App\Repositories\Interfaces\KendaraanRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\LogTransaksiRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class MutasiService
{
    protected $kendaraanRepo;
    protected $locationRepo;
    protected $logRepo;

    public function __construct(
        KendaraanRepositoryInterface $kendaraanRepo,
        LocationRepositoryInterface $locationRepo,
        LogTransaksiRepositoryInterface $logRepo
    ) {
        $this->kendaraanRepo = $kendaraanRepo;
        $this->locationRepo = $locationRepo;
        $this->logRepo = $logRepo;
    }

    public function processMutasi($kendaraanId, $jenisMutasi, $userId, $keterangan = null, $lokasiTujuanId = null)
    {
        DB::beginTransaction();
        try {
            $kendaraan = $this->kendaraanRepo->findById($kendaraanId);
            if (!$kendaraan) {
                throw new Exception("Kendaraan tidak ditemukan.");
            }

            $lokasiLamaId = $kendaraan->lokasi_id;

            if ($jenisMutasi === 'Pindah Lokasi') {
                if (!$lokasiTujuanId) throw new Exception("Lokasi tujuan harus dipilih.");
                
                $lokasiTujuan = $this->locationRepo->findById($lokasiTujuanId);
                if (($lokasiTujuan->kapasitas - $lokasiTujuan->terisi) < 1) {
                    throw new Exception("Lokasi tujuan penuh.");
                }

                $this->kendaraanRepo->updateStatusAndLocation($kendaraanId, 'Gudang', $lokasiTujuanId);
                
                if ($lokasiLamaId) {
                    $this->locationRepo->decrementTerisi($lokasiLamaId);
                }
                $this->locationRepo->incrementTerisi($lokasiTujuanId);
                
                $this->logRepo->logAction($kendaraanId, $userId, 'Pindah Lokasi', $keterangan ?: "Pindah ke {$lokasiTujuan->nama_blok}");
                
            } else if (in_array($jenisMutasi, ['Keluar (Lunas)', 'Keluar (Lelang)'])) {
                $status = ($jenisMutasi === 'Keluar (Lunas)') ? 'Keluar' : 'Lelang';
                
                $this->kendaraanRepo->updateStatus($kendaraanId, $status);
                
                if ($lokasiLamaId) {
                    $this->locationRepo->decrementTerisi($lokasiLamaId);
                }
                
                $this->logRepo->logAction($kendaraanId, $userId, $jenisMutasi, $keterangan);
            } else {
                throw new Exception("Jenis mutasi tidak valid.");
            }

            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
