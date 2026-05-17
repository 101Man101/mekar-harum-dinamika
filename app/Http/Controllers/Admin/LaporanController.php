<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;use App\Exports\LaporanNasabahExport;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    // Fungsi bantuan untuk memproses filter data
    private function getFilteredData(Request $request)
    {
        $query = Nasabah::with(['marketing', 'bank']);

        // 1. Filter berdasarkan Status
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pengajuan', $request->status);
        }

        // 2. Filter berdasarkan Tanggal Pengajuan (Rentang Waktu)
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00', 
                $request->end_date . ' 23:59:59'
            ]);
        }

        // Diurutkan dari nominal pinjaman terbesar
        return $query->orderBy('nominal_pinjaman', 'desc')->get();
    }

    public function index(Request $request)
    {
        $nasabahs = $this->getFilteredData($request);
        return view('admin.laporan.index', compact('nasabahs'));
    }

    public function cetakPdf(Request $request)
    {
        $nasabahs = $this->getFilteredData($request);
        $pdf = Pdf::loadView('admin.laporan.pdf', compact('nasabahs'))->setPaper('A4', 'landscape');
        return $pdf->stream('Laporan_Pengajuan_Kredit.pdf');
    }

    public function cetakExcel(Request $request)
    {
        $nasabahs = $this->getFilteredData($request);
        $fileName = 'Laporan_MHD_' . date('Y-m-d') . '.xlsx'; // Format sudah menjadi XLSX sungguhan!

        return Excel::download(new LaporanNasabahExport($nasabahs), $fileName);
    }
}