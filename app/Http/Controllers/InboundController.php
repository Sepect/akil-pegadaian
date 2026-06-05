<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\InboundService;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use Illuminate\Support\Facades\Auth;

class InboundController extends Controller
{
    protected $inboundService;
    protected $locationRepo;

    public function __construct(InboundService $inboundService, LocationRepositoryInterface $locationRepo)
    {
        $this->inboundService = $inboundService;
        $this->locationRepo = $locationRepo;
    }

    public function index()
    {
        $lokasi = $this->locationRepo->getAll();
        return view('pages.inbound.index', compact('lokasi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_sbg' => 'required|string|unique:kendaraan',
            'nik_nasabah' => 'required|string',
            'nama_nasabah' => 'required|string',
            'nomor_polisi' => 'required|string',
            'merk_tipe' => 'required|string',
            'lokasi_id' => 'required|integer',
            'foto_kendaraan' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('foto_kendaraan')) {
            $path = $request->file('foto_kendaraan')->store('kendaraan', 'public');
            $data['foto_kendaraan'] = 'storage/' . $path;
        }

        try {
            $this->inboundService->processInbound($data, Auth::id() ?? 1);
            return redirect()->route('inbound.index')->with('success', 'Kendaraan berhasil didaftarkan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }
}
