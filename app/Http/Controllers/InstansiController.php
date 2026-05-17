<?php

namespace App\Http\Controllers;

use App\Models\Instansi;
use Illuminate\Http\Request;

class InstansiController extends Controller
{
    // Menampilkan halaman kelola instansi
    public function index()
    {
        $instansis = Instansi::orderBy('nama_instansi', 'asc')->get();
        
        // SUDAH DIUBAH DARI 'superadmin' MENJADI 'admin'
        return view('admin.instansi.index', compact('instansis'));
    }

    // Menyimpan instansi baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255|unique:instansis,nama_instansi',
            'singkatan' => 'nullable|string|max:50',
        ], [
            'nama_instansi.unique' => 'Nama instansi ini sudah ada di database!'
        ]);

        Instansi::create([
            'nama_instansi' => $request->nama_instansi,
            'singkatan' => strtoupper($request->singkatan), // Otomatis huruf besar
        ]);

        return redirect()->back()->with('success', 'Master Instansi berhasil ditambahkan!');
    }

    // Menghapus instansi
    public function destroy(Instansi $instansi)
    {
        // Fitur Keamanan: Cek apakah instansi ini sudah dipakai oleh Nasabah
        if ($instansi->nasabahs()->count() > 0) {
            return redirect()->back()->with('error', 'Gagal dihapus! Instansi ini sedang dipakai oleh data Nasabah.');
        }

        $instansi->delete();
        return redirect()->back()->with('success', 'Instansi berhasil dihapus!');
    }
}