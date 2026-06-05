<?php
namespace App\Repositories\Interfaces;

interface KendaraanRepositoryInterface
{
    public function create(array $data);
    public function findById($id);
    public function findBySbg($sbg);
    public function updateStatusAndLocation($id, $status, $lokasiId);
    public function updateStatus($id, $status);
}
