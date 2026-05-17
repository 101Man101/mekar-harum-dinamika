<?php

namespace App\Http\Controllers;

use App\Models\Insentif;
use App\Models\Nasabah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InsentifController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $bulanIni = Carbon::now()->format('m');
        $tahunIni = Carbon::now()->format('Y');
        $periode = $bulanIni . '-' . $tahunIni;

        // 1. Ambil riwayat pengajuan insentif
        $riwayatInsentif = Insentif::where('user_id', $userId)->latest()->get();

        // 2. Hitung Total CAIR Keseluruhan (Sepanjang Waktu)
        $totalCairKeseluruhan = Nasabah::where('user_id', $userId)
            ->where('status_pengajuan', 'disetujui')
            ->sum('nominal_pinjaman');

        // 3. Hitung Hak Insentif Keseluruhan (1% dari Total Cair)
        $persentaseKomisi = 0.01; 
        $totalHakInsentif = $totalCairKeseluruhan * $persentaseKomisi;

        // 4. Hitung Insentif yang SUDAH ditarik/diajukan (Status: Pending & Disetujui)
        // Catatan: Jika status ditolak, tidak dihitung, jadi saldonya otomatis kembali
        $totalSudahDitarik = Insentif::where('user_id', $userId)
            ->whereIn('status', ['pending', 'disetujui'])
            ->sum('nominal_insentif');

        // 5. Hitung Sisa SALDO INSENTIF saat ini
        $saldoInsentif = $totalHakInsentif - $totalSudahDitarik;

        return view('insentif.index', compact(
            'riwayatInsentif', 
            'totalCairKeseluruhan', 
            'totalHakInsentif',
            'totalSudahDitarik',
            'saldoInsentif',
            'periode'
        ));
    }

    public function store(Request $request)
    {
        $userId = Auth::id();

        // Kalkulasi ulang di server (Mencegah manipulasi Inspect Element oleh user)
        $totalCairKeseluruhan = Nasabah::where('user_id', $userId)->where('status_pengajuan', 'disetujui')->sum('nominal_pinjaman');
        $totalHakInsentif = $totalCairKeseluruhan * 0.01;
        $totalSudahDitarik = Insentif::where('user_id', $userId)->whereIn('status', ['pending', 'disetujui'])->sum('nominal_insentif');
        
        $saldoInsentif = $totalHakInsentif - $totalSudahDitarik;

        // Jika saldo kosong, tolak pencairan
        if ($saldoInsentif <= 0) {
            return back()->with('error', 'Penarikan gagal! Saldo Insentif Anda saat ini kosong.');
        }

        // Buat tagihan ke Admin
        Insentif::create([
            'user_id' => $userId,
            'periode_bulan' => $request->periode ?? Carbon::now()->format('m-Y'),
            'total_pencairan' => $saldoInsentif / 0.01, // Nilai cair yang mewakili saldo ini
            'nominal_insentif' => $saldoInsentif,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Pencairan Insentif sebesar Rp ' . number_format($saldoInsentif, 0, ',', '.') . ' berhasil diajukan ke Admin!');
    }
}