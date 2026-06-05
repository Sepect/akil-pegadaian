<?php
namespace App\Services;

use App\Repositories\Interfaces\KendaraanRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Repositories\Interfaces\LogTransaksiRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Exception;

class InboundService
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

    public function processInbound(array $data, $userId)
    {
        DB::beginTransaction();
        try {
            // Check capacity
            $lokasi = $this->locationRepo->findById($data['lokasi_id']);
            if (!$lokasi || ($lokasi->kapasitas - $lokasi->terisi) < 1) {
                throw new Exception("Lokasi penuh atau tidak ditemukan.");
            }

            // Create kendaraan
            $data['status'] = 'Masuk';
            $kendaraan = $this->kendaraanRepo->create($data);

            // Increment location capacity
            $this->locationRepo->incrementTerisi($data['lokasi_id']);

            // Log activity
            $this->logRepo->logAction($kendaraan->id_kendaraan, $userId, 'Inbound', 'Kendaraan masuk ke ' . $lokasi->nama_blok);

            DB::commit();
            return $kendaraan;
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
