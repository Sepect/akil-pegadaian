<?php
namespace App\Repositories\Interfaces;

interface LocationRepositoryInterface
{
    public function getAll();
    public function findById($id);
    public function findByKode($kode);
    public function incrementTerisi($id, $amount = 1);
    public function decrementTerisi($id, $amount = 1);
}
