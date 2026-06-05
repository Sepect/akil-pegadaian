<?php
namespace App\Repositories\Eloquent;

use App\Models\Kendaraan;
use App\Repositories\Interfaces\KendaraanRepositoryInterface;

class KendaraanRepository implements KendaraanRepositoryInterface
{
    public function create(array $data)
    {
        return Kendaraan::create($data);
    }

    public function findById($id)
    {
        return Kendaraan::with('lokasi')->find($id);
    }

    public function findBySbg($sbg)
    {
        return Kendaraan::with('lokasi')->where('nomor_sbg', $sbg)->first();
    }

    public function updateStatusAndLocation($id, $status, $lokasiId)
    {
        return Kendaraan::where('id_kendaraan', $id)->update([
            'status' => $status,
            'lokasi_id' => $lokasiId
        ]);
    }

    public function updateStatus($id, $status)
    {
        return Kendaraan::where('id_kendaraan', $id)->update([
            'status' => $status,
            'lokasi_id' => null
        ]);
    }
}
