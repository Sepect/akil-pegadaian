<?php
namespace App\Services;

use App\Repositories\Interfaces\LocationRepositoryInterface;

class LocationService
{
    protected $locationRepository;

    public function __construct(LocationRepositoryInterface $locationRepository)
    {
        $this->locationRepository = $locationRepository;
    }

    public function getAvailableCapacity($lokasiId)
    {
        $lokasi = $this->locationRepository->findById($lokasiId);
        if (!$lokasi) return 0;
        return max(0, $lokasi->kapasitas - $lokasi->terisi);
    }

    public function hasCapacity($lokasiId, $amount = 1)
    {
        return $this->getAvailableCapacity($lokasiId) >= $amount;
    }
}
