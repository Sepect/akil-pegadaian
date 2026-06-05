<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MutasiService;
use App\Repositories\Interfaces\KendaraanRepositoryInterface;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class MutasiController extends Controller
{
    protected $mutasiService;
    protected $kendaraanRepo;
    protected $locationRepo;

    public function __construct(
        MutasiService $mutasiService,
        KendaraanRepositoryInterface $kendaraanRepo,
        LocationRepositoryInterface $locationRepo
    ) {
        $this->mutasiService = $mutasiService;
        $this->kendaraanRepo = $kendaraanRepo;
        $this->locationRepo = $locationRepo;
    }

    public function scanner()
    {
        $lokasi = $this->locationRepo->getAll();
        return view('pages.mutasi.scanner', compact('lokasi'));
    }

    public function check(Request $request)
    {
        $keyword = $request->input('barcode');
        $kendaraan = $this->kendaraanRepo->findBySbg($keyword);
        if (!$kendaraan) {
            return response()->json(['error' => 'Kendaraan tidak ditemukan'], 404);
        }
        return response()->json($kendaraan);
    }

    public function process(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|integer',
            'jenis_mutasi' => 'required|string',
            'keterangan' => 'nullable|string',
            'lokasi_tujuan_id' => 'nullable|integer',
        ]);

        try {
            $this->mutasiService->processMutasi(
                $request->kendaraan_id,
                $request->jenis_mutasi,
                Auth::id() ?? 1,
                $request->keterangan,
                $request->lokasi_tujuan_id
            );
            return response()->json(['success' => 'Mutasi berhasil dicatat']);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }
}
