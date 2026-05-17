<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// WAJIB IMPORT INI UNTUK PDF & EXCEL
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\NasabahExport;
use App\Models\Insentif;

class AdminController extends Controller
{
    // 1. Menampilkan semua antrean nasabah (Dengan Fitur Cari & Filter)
    public function index(Request $request)
    {
        // PERBAIKAN: Hapus 'instansi' dari eager loading
        $query = Nasabah::with(['marketing'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('nip', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pengajuan', $request->status);
        }

        $nasabahs = $query->paginate(10)->withQueryString();

        return view('admin.nasabah.index', compact('nasabahs'));
    }

    // 2. Halaman Review & Verifikasi Dokumen
    public function show(Nasabah $nasabah)
    {
        // PERBAIKAN: Hapus 'instansi' dari load relasi
        $nasabah->load('logs.user', 'marketing');
        return view('admin.nasabah.show', compact('nasabah'));
    }

    // 3. Mengubah status pengajuan nasabah
    public function updateStatus(Request $request, Nasabah $nasabah)
    {
        $request->validate(['status_pengajuan' => 'required']);

        // Simpan status lama sebelum diupdate
        $statusLama = $nasabah->status_pengajuan;

        $nasabah->update(['status_pengajuan' => $request->status_pengajuan]);

        // Catat ke riwayat (Log)
        StatusLog::create([
            'nasabah_id' => $nasabah->id,
            'status_lama' => $statusLama,
            'status_baru' => $request->status_pengajuan,
            'user_id' => Auth::id(),
        ]);

        return back()->with('success', 'Status updated & Riwayat dicatat!');
    }

    // 4. Fitur Cetak Laporan PDF
    public function cetakLaporan()
    {
        // PERBAIKAN: Hapus 'instansi' dari eager loading
        $nasabahs = Nasabah::with(['marketing'])->latest()->get();
        
        // PENTING: Pastikan file view 'laporan_pdf.blade.php' ada di folder yang tepat
        // Jika foldernya sudah kamu ubah ke 'admin', ganti 'superadmin.laporan_pdf' menjadi 'admin.laporan_pdf'
        $pdf = Pdf::loadView('superadmin.laporan_pdf', compact('nasabahs'));
        
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream('Laporan_Pengajuan_Kredit.pdf');
    }
    // ==========================================
    // FITUR VERIFIKASI INSENTIF MARKETING
    // ==========================================
    public function insentifIndex(Request $request)
    {
        $query = Insentif::with('marketing')->latest();

        // Fitur Filter Status Insentif
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status', $request->status);
        }

        $insentifs = $query->paginate(10)->withQueryString();

        return view('admin.insentif.index', compact('insentifs'));
    }

    public function insentifUpdate(Request $request, Insentif $insentif)
    {
        $request->validate([
            'status' => 'required|in:pending,disetujui,ditolak',
            'catatan_admin' => 'nullable|string|max:255'
        ]);

        $insentif->update([
            'status' => $request->status,
            'catatan_admin' => $request->catatan_admin
        ]);

        return back()->with('success', 'Status tagihan insentif berhasil diperbarui!');
    }

    // 5. Fitur Export Laporan Excel
    public function exportExcel()
    {
        return Excel::download(new NasabahExport, 'Laporan_Nasabah_' . date('d-m-Y') . '.xlsx');
    }
}