<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use App\Models\Nasabah;
use App\Models\Provinsi;
use App\Http\Requests\StoreNasabahRequest;
use App\Http\Requests\UpdateNasabahRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; 
use Barryvdh\DomPDF\Facade\Pdf;

class NasabahController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Gunakan clone agar query dasar tidak terpengaruh saat menghitung total
        $baseQuery = $user->nasabahs();

        $totalNasabah = (clone $baseQuery)->count();
        $totalDisetujui = (clone $baseQuery)->where('status_pengajuan', 'disetujui')->count();
        $totalPending = (clone $baseQuery)->where('status_pengajuan', 'pending')->count();

        $query = $user->nasabahs()->latest();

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
        return view('nasabah.index', compact('nasabahs', 'totalNasabah', 'totalDisetujui', 'totalPending'));
    }

    public function create()
    {
        $banks = Bank::orderBy('nama_bank', 'asc')->get();
        $provinces = Provinsi::where('status', 'Aktif')->orderBy('nama_provinsi', 'asc')->get();

        return view('nasabah.create', compact('banks', 'provinces'));
    }

    public function store(StoreNasabahRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['user_id'] = Auth::id(); 
        $validatedData['status_pengajuan'] = 'pending'; 

        $validatedData['file_ktp'] = $this->uploadFile($request, 'file_ktp', 'dokumen_nasabah/ktp');
        $validatedData['foto_nasabah'] = $this->uploadFile($request, 'foto_nasabah', 'dokumen_nasabah/foto');

        Nasabah::create($validatedData);

        return $this->redirectAfterAction('Pengajuan berhasil ditambahkan!');
    }

    public function edit(Nasabah $nasabah)
    {
        $this->authorizeAccess($nasabah);
        
        $banks = Bank::orderBy('nama_bank', 'asc')->get();
        $provinces = Provinsi::where('status', 'Aktif')->orderBy('nama_provinsi', 'asc')->get();

        return view('nasabah.edit', compact('nasabah', 'banks', 'provinces'));
    }

    public function update(UpdateNasabahRequest $request, Nasabah $nasabah)
    {
        $this->authorizeAccess($nasabah);

        $validatedData = $request->validated();

        if ($request->hasFile('file_ktp')) {
            $this->deleteFile($nasabah->file_ktp);
            $validatedData['file_ktp'] = $this->uploadFile($request, 'file_ktp', 'dokumen_nasabah/ktp');
        }
        
        if ($request->hasFile('foto_nasabah')) {
            $this->deleteFile($nasabah->foto_nasabah);
            $validatedData['foto_nasabah'] = $this->uploadFile($request, 'foto_nasabah', 'dokumen_nasabah/foto');
        }

        $nasabah->update($validatedData);

        return $this->redirectAfterAction('Data pengajuan berhasil diperbarui!');
    }

    public function show(Nasabah $nasabah) 
    {
        $this->authorizeAccess($nasabah); // Tambahan keamanan
        $nasabah->load('logs.user'); 
        return view('nasabah.show', compact('nasabah'));
    }

    public function destroy(Nasabah $nasabah)
    {
        $this->authorizeAccess($nasabah);

        $this->deleteFile($nasabah->file_ktp);
        $this->deleteFile($nasabah->foto_nasabah);

        $nasabah->delete();

        return $this->redirectAfterAction('Data dan Dokumen berhasil dihapus!');
    }

    public function cetakLaporan()
    {
        // Peringatan: Pastikan file view 'superadmin.laporan_pdf' masih ada. 
        // Jika folder superadmin sudah dihapus (seperti pembahasan sebelumnya),
        // ubah menjadi view('admin.laporan.pdf', compact('nasabahs'))
        $nasabahs = Nasabah::with('marketing')->latest()->get();
        $pdf = Pdf::loadView('superadmin.laporan_pdf', compact('nasabahs'));
        $pdf->setPaper('A4', 'landscape');
        return $pdf->stream('Laporan_Pengajuan_Kredit.pdf');
    }

    // ==========================================
    // PRIVATE HELPER METHODS (Merapikan Kode)
    // ==========================================

    /**
     * Memastikan hanya pemilik data atau admin yang bisa memodifikasi
     */
    private function authorizeAccess(Nasabah $nasabah)
    {
        if ($nasabah->user_id !== Auth::id() && !Auth::user()->hasRole('admin')) { 
            abort(403, 'Akses ditolak.'); 
        }
    }

    /**
     * Helper untuk handle upload file
     */
    private function uploadFile($request, $fieldName, $path)
    {
        if ($request->hasFile($fieldName)) {
            return $request->file($fieldName)->store($path, 'public');
        }
        return null;
    }

    /**
     * Helper untuk menghapus file dari storage
     */
    private function deleteFile($filePath)
    {
        if ($filePath && Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }
    }

    /**
     * Helper untuk routing kembali setelah proses create/update/delete
     */
    private function redirectAfterAction($message)
    {
        if (Auth::user()->hasRole('admin')) {
            return redirect()->route('admin.nasabah.index')->with('success', 'Admin: ' . $message);
        }
        return redirect()->route('nasabah.index')->with('success', $message);
    }
}