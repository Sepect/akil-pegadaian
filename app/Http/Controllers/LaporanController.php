<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogTransaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = LogTransaksi::with(['kendaraan', 'user'])->orderBy('waktu_aksi', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('waktu_aksi', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $logs = $query->paginate(15);
        
        return view('pages.laporan.index', compact('logs'));
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');

        $query = LogTransaksi::with(['kendaraan', 'user'])->orderBy('waktu_aksi', 'desc');

        if ($startDate && $endDate) {
            $query->whereBetween('waktu_aksi', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        }

        $logs = $query->get();
        
        $pdf = Pdf::loadView('pages.laporan.pdf', compact('logs', 'startDate', 'endDate'));
        return $pdf->download('laporan-mutasi-' . date('Y-m-d') . '.pdf');
    }
}
