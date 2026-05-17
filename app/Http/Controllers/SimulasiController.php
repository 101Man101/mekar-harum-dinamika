<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimulasiController extends Controller
{
    // Method untuk menampilkan halaman sekaligus memproses hitungan
    public function index(Request $request)
    {
        $hasilAngsuran = null;
        $bungaAktif = null;

        // Jika ada data yang dikirim (tombol Hitung ditekan)
        if ($request->isMethod('post')) {
            // 1. Validasi Input (Maks 500jt, Usia 55-60)
            $request->validate([
                'plafon' => 'required|numeric|min:1000000|max:500000000',
                'tenor' => 'required|integer|min:1',
                'usia' => 'required|integer|min:55|max:60',
                'pendapatan' => 'required|numeric|min:1000000', // Input baru untuk pendapatan
            ], [
                // Custom error message agar bahasa lebih enak dibaca
                'plafon.max' => 'Maksimal plafon pinjaman adalah Rp 500.000.000.',
                'usia.min' => 'Usia minimal pengajuan adalah 55 tahun.',
                'usia.max' => 'Usia maksimal pengajuan adalah 60 tahun.',
            ]);

            $plafon = $request->plafon;
            $tenorBulan = $request->tenor;
            $usia = $request->usia;
            $pendapatan = $request->pendapatan;

            // --- LOGIKA BUNGA ---
            $bungaPertahun = 13; // Karena usia dikunci 55-60, bunga otomatis selalu 13%

            // Blok logika usia > 69 tetap saya biarkan di sini jika suatu saat 
            // validasi rentang usia dilonggarkan kembali oleh manajemen PT. MHD
            if ($usia > 69) {
                if ($usia > 73 && $tenorBulan > 84) {
                    $bungaPertahun = 22;
                } elseif ($tenorBulan < 36) {
                    $bungaPertahun = 18;
                } elseif ($tenorBulan >= 48 && $tenorBulan <= 84) {
                    $bungaPertahun = 20;
                } elseif ($tenorBulan > 84) {
                    $bungaPertahun = 21;
                } else {
                    $bungaPertahun = 19; // Fallback untuk tenor 36-47 bulan
                }
            }

            // 2. Kalkulasi Anuitas
            $bungaPerBulan = ($bungaPertahun / 100) / 12;
            $angsuran = ($plafon * $bungaPerBulan) / (1 - pow(1 + $bungaPerBulan, -$tenorBulan));
            
            $estimasiAngsuran = round($angsuran);

            // 3. Validasi Pendapatan vs Angsuran
            if ($pendapatan <= $estimasiAngsuran) {
                // Return back (kembali ke halaman form) dengan membawa pesan error
                return back()->withInput()->withErrors([
                    'pendapatan' => 'Pendapatan per bulan (Rp ' . number_format($pendapatan, 0, ',', '.') . ') harus lebih besar dari angsuran bulanan (Rp ' . number_format($estimasiAngsuran, 0, ',', '.') . ').'
                ]);
            }

            // Jika lolos semua validasi, masukkan ke variabel untuk dikirim ke view
            $hasilAngsuran = $estimasiAngsuran;
            $bungaAktif = $bungaPertahun;
        }

        // Kembalikan ke tampilan dengan membawa hasil
        return view('simulasi.index', compact('hasilAngsuran', 'bungaAktif'));
    }
}