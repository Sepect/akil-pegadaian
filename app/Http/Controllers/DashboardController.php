<?php
namespace App\Http\Controllers;

use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Models\Kendaraan;
use App\Models\LogTransaksi;
use App\Models\MasterLokasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected $locationRepo;

    public function __construct(LocationRepositoryInterface $locationRepo)
    {
        $this->locationRepo = $locationRepo;
    }

    public function index()
    {
        $lokasi = $this->locationRepo->getAll();
        
        $kendaraanMasukHariIni = LogTransaksi::where('aktivitas', 'Inbound')
            ->whereDate('waktu_aksi', Carbon::today())
            ->count();
            
        $totalKendaraan = Kendaraan::count();
        $kapasitasMaks = MasterLokasi::sum('kapasitas');
        
        return view('pages.dashboard', compact('lokasi', 'kendaraanMasukHariIni', 'totalKendaraan', 'kapasitasMaks'));
    }
}
