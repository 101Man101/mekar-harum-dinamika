<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;

class LandingPageController extends Controller
{
    public function index()
    {
        // Hitung total nominal pinjaman yang sedang diproses maupun yang sudah cair
        $totalNominal = Nasabah::sum('nominal_pinjaman');
        
        // Hitung persentase SLA (Contoh: Menghitung persentase nasabah yang disetujui/diproses terhadap total)
        $totalNasabah = Nasabah::count();
        $nasabahSelesai = Nasabah::whereIn('status_pengajuan', ['disetujui', 'diproses_bank'])->count();
        
        // Cek agar tidak error division by zero jika database kosong
        $persentaseSLA = $totalNasabah > 0 ? round(($nasabahSelesai / $totalNasabah) * 100) : 0;
        
        // Hitung dokumen yang masih pending (menunggu validasi admin)
        $dokumenPending = Nasabah::where('status_pengajuan', 'pending')->count();

        // Ambil log aktivitas terakhir (misal: "Admin menyetujui pengajuan...")
        $logTerbaru = \Spatie\Activitylog\Models\Activity::where('event', 'updated')->latest()->first();

        return view('welcome', compact('totalNominal', 'persentaseSLA', 'dokumenPending', 'logTerbaru'));
    }
}