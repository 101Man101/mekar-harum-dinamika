<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\User;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // Untuk PDF
use App\Exports\NasabahExport;  // WAJIB ADA UNTUK EXCEL
use Maatwebsite\Excel\Facades\Excel; // WAJIB ADA UNTUK EXCEL

class SuperAdminController extends Controller
{
    public function index()
    {
        $totalNasabah = Nasabah::count();
        $totalDisetujui = Nasabah::where('status_pengajuan', 'disetujui')->count();
        $totalPending = Nasabah::where('status_pengajuan', 'pending')->count();
        $totalMarketing = User::role('marketing')->count();

        return view('superadmin.dashboard', compact(
            'totalNasabah', 
            'totalDisetujui', 
            'totalPending', 
            'totalMarketing'
        ));
    }

    // Fungsi Cetak PDF
    
}