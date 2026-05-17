<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // Filter data sesuai Role
        if ($user->hasRole('marketing')) {
            $query = $user->nasabahs();
        } else {
            $query = Nasabah::query();
        }

        // Hitung Statistik Lengkap
        $stats = [
            'total_pengajuan' => (clone $query)->count(),
            'pending' => (clone $query)->where('status_pengajuan', 'pending')->count(),
            'diproses' => (clone $query)->where('status_pengajuan', 'diproses_bank')->count(),
            'disetujui' => (clone $query)->where('status_pengajuan', 'disetujui')->count(),
            'ditolak' => (clone $query)->where('status_pengajuan', 'ditolak')->count(),
            'nasabah_unik' => (clone $query)->distinct('nip')->count('nip'),
            'total_diajukan' => (clone $query)->sum('nominal_pinjaman'),
            'total_cair' => (clone $query)->where('status_pengajuan', 'disetujui')->sum('nominal_pinjaman'),
        ];

        // DATA BARU 1: Statistik Daerah (Provinsi)
        $daerahStats = (clone $query)
            ->selectRaw('provinsi, 
                         COUNT(*) as total,
                         SUM(CASE WHEN status_pengajuan = "disetujui" THEN 1 ELSE 0 END) as cair,
                         SUM(CASE WHEN status_pengajuan = "ditolak" THEN 1 ELSE 0 END) as tolak')
            ->whereNotNull('provinsi')
            ->groupBy('provinsi')
            ->orderBy('total', 'desc')
            ->take(5) // Ambil Top 5 Provinsi saja
            ->get();

        // DATA BARU 2: Leaderboard Marketing (Khusus Admin)
        $marketingStats = collect([]); // Default koleksi kosong jika bukan admin
        if ($user->hasRole('admin')) {
            $marketingStats = Nasabah::selectRaw('user_id, COUNT(*) as total_pengajuan, SUM(CASE WHEN status_pengajuan = "disetujui" THEN 1 ELSE 0 END) as total_cair')
                ->with('marketing:id,name') // Ambil nama marketing dari relasi
                ->groupBy('user_id')
                ->orderBy('total_cair', 'desc')
                ->take(5) // Ambil Top 5 Marketing
                ->get();
        }

        // Siapkan Data Grafik Bulanan
        $tahunIni = date('Y');
        $chartData = (clone $query)
            ->selectRaw('MONTH(created_at) as bulan, COUNT(*) as jumlah')
            ->whereYear('created_at', $tahunIni)
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('jumlah', 'bulan')
            ->toArray();

        $grafikBulanan = [];
        for ($i = 1; $i <= 12; $i++) {
            $grafikBulanan[] = $chartData[$i] ?? 0;
        }

        return view('dashboard', compact('stats', 'grafikBulanan', 'tahunIni', 'daerahStats', 'marketingStats'));
    }
}