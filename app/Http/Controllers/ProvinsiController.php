<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use Illuminate\Http\Request;

class ProvinsiController extends Controller
{
    public function index()
    {
        $provinsis = Provinsi::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.provinsi.index', compact('provinsis'));
    }

    public function create()
    {
        return view('admin.provinsi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_provinsi' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
            'keterangan' => 'nullable|string',
        ]);

        Provinsi::create([
            'kode_provinsi' => $request->kode_provinsi,
            'nama_provinsi' => $request->nama_provinsi,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.provinsi.index')
                         ->with('success', 'Data Provinsi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $provinsi = Provinsi::findOrFail($id);
        return view('admin.provinsi.edit', compact('provinsi'));
    }

    public function update(Request $request, $id)
    {
        $provinsi = Provinsi::findOrFail($id);

        $request->validate([
            'nama_provinsi' => 'required|string|max:100',
            'status' => 'required|in:Aktif,Non-Aktif',
            'keterangan' => 'nullable|string',
        ]);

        $provinsi->update([
            'kode_provinsi' => $request->kode_provinsi,
            'nama_provinsi' => $request->nama_provinsi,
            'status' => $request->status,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('admin.provinsi.index')
                         ->with('success', 'Data Provinsi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $provinsi = Provinsi::findOrFail($id);
        $provinsi->delete();

        return redirect()->route('admin.provinsi.index')
                         ->with('success', 'Data Provinsi berhasil dihapus!');
    }
}