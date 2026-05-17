<?php

namespace App\Http\Controllers;

use App\Models\Kecamatan;
use App\Models\Kota;
use Illuminate\Http\Request;

class KecamatanController extends Controller
{
    public function index()
    {
        // Menarik data kecamatan beserta kota dan provinsi induknya sekaligus
        $kecamatans = Kecamatan::with('kota.provinsi')->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.kecamatan.index', compact('kecamatans'));
    }

    public function create()
    {
        // Menarik data kota berserta provinsinya untuk di dropdown
        $kotas = Kota::with('provinsi')->where('status', 'Aktif')->orderBy('nama_kota', 'asc')->get();
        return view('admin.kecamatan.create', compact('kotas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kota_id' => 'required|exists:kotas,id',
            'nama_kecamatan' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
            'keterangan' => 'nullable|string',
        ]);

        Kecamatan::create($request->all());

        return redirect()->route('admin.kecamatan.index')
                         ->with('success', 'Data Kecamatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kecamatan = Kecamatan::findOrFail($id);
        $kotas = Kota::with('provinsi')->where('status', 'Aktif')->orderBy('nama_kota', 'asc')->get();
        return view('admin.kecamatan.edit', compact('kecamatan', 'kotas'));
    }

    public function update(Request $request, $id)
    {
        $kecamatan = Kecamatan::findOrFail($id);

        $request->validate([
            'kota_id' => 'required|exists:kotas,id',
            'nama_kecamatan' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
        ]);

        $kecamatan->update($request->all());

        return redirect()->route('admin.kecamatan.index')
                         ->with('success', 'Data Kecamatan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Kecamatan::findOrFail($id)->delete();
        return redirect()->route('admin.kecamatan.index')->with('success', 'Data Kecamatan berhasil dihapus!');
    }
}