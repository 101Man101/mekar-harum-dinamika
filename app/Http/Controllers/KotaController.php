<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use App\Models\Provinsi;
use Illuminate\Http\Request;

class KotaController extends Controller
{
    public function index()
    {
        // Mengambil data kota sekalian menarik data induk provinsinya (Eager Loading)
        $kotas = Kota::with('provinsi')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kota.index', compact('kotas'));
    }

    public function create()
    {
        // Ambil semua provinsi yang aktif saja untuk ditampilkan di dropdown
        $provinsis = Provinsi::where('status', 'Aktif')->orderBy('nama_provinsi', 'asc')->get();
        return view('admin.kota.create', compact('provinsis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'provinsi_id' => 'required|exists:provinsis,id',
            'nama_kota' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
            'keterangan' => 'nullable|string',
        ]);

        Kota::create($request->all());

        return redirect()->route('admin.kota.index')
                         ->with('success', 'Data Kota/Kabupaten berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kota = Kota::findOrFail($id);
        $provinsis = Provinsi::where('status', 'Aktif')->orderBy('nama_provinsi', 'asc')->get();
        return view('admin.kota.edit', compact('kota', 'provinsis'));
    }

    public function update(Request $request, $id)
    {
        $kota = Kota::findOrFail($id);

        $request->validate([
            'provinsi_id' => 'required|exists:provinsis,id',
            'nama_kota' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
        ]);

        $kota->update($request->all());

        return redirect()->route('admin.kota.index')
                         ->with('success', 'Data Kota/Kabupaten berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kota::findOrFail($id)->delete();
        return redirect()->route('admin.kota.index')->with('success', 'Data Kota berhasil dihapus!');
    }
}