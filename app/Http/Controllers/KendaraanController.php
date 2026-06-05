<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\MasterLokasi;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraan = Kendaraan::with('lokasi')->orderBy('created_at', 'desc')->paginate(10);
        $lokasi = MasterLokasi::all();
        
        return view('pages.kendaraan.index', compact('kendaraan', 'lokasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nik_nasabah' => 'required|string',
            'nama_nasabah' => 'required|string',
            'nomor_polisi' => 'required|string',
            'merk_tipe' => 'required|string',
        ]);

        $kendaraan = Kendaraan::findOrFail($id);
        
        $kendaraan->update($request->only(['nik_nasabah', 'nama_nasabah', 'nomor_polisi', 'merk_tipe']));

        return back()->with('success', 'Data kendaraan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kendaraan = Kendaraan::findOrFail($id);
        
        // Decrement location capacity
        $lokasi = MasterLokasi::find($kendaraan->lokasi_id);
        if ($lokasi && $lokasi->terisi > 0) {
            $lokasi->decrement('terisi');
        }
        
        $kendaraan->delete();
        
        return back()->with('success', 'Data kendaraan berhasil dihapus.');
    }
}
