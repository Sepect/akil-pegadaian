<?php
namespace App\Repositories\Eloquent;

use App\Models\MasterLokasi;
use App\Repositories\Interfaces\LocationRepositoryInterface;

class LocationRepository implements LocationRepositoryInterface
{
    public function getAll()
    {
        return MasterLokasi::all();
    }

    public function findById($id)
    {
        return MasterLokasi::find($id);
    }

    public function findByKode($kode)
    {
        return MasterLokasi::where('kode_lokasi', $kode)->first();
    }

    public function incrementTerisi($id, $amount = 1)
    {
        return MasterLokasi::where('id_lokasi', $id)->increment('terisi', $amount);
    }

    public function decrementTerisi($id, $amount = 1)
    {
        return MasterLokasi::where('id_lokasi', $id)->decrement('terisi', $amount);
    }
}
