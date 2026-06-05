<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Repositories\Interfaces\LocationRepositoryInterface;
use App\Models\MasterLokasi;

class LocationController extends Controller
{
    protected $locationRepo;

    public function __construct(LocationRepositoryInterface $locationRepo)
    {
        $this->locationRepo = $locationRepo;
    }

    public function index()
    {
        $lokasi = $this->locationRepo->getAll();
        return view('pages.lokasi.index', compact('lokasi'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode_lokasi' => 'required|string|unique:master_lokasi',
            'nama_blok' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
        ]);
        $data['terisi'] = 0;
        MasterLokasi::create($data);
        return back()->with('success', 'Lokasi berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'kode_lokasi' => 'required|string|unique:master_lokasi,kode_lokasi,' . $id . ',id_lokasi',
            'nama_blok' => 'required|string',
            'kapasitas' => 'required|integer|min:1',
        ]);
        $lokasi = $this->locationRepo->findById($id);
        if ($lokasi) {
            $lokasi->update($data);
        }
        return back()->with('success', 'Lokasi berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $lokasi = $this->locationRepo->findById($id);
        if ($lokasi) {
            if ($lokasi->terisi > 0) {
                return back()->with('error', 'Gagal menghapus lokasi karena masih ada kendaraan.');
            }
            $lokasi->delete();
        }
        return back()->with('success', 'Lokasi berhasil dihapus.');
    }
}
