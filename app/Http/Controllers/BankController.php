<?php

namespace App\Http\Controllers;

use App\Models\Bank;
use Illuminate\Http\Request;

class BankController extends Controller
{
    public function index()
    {
        $banks = Bank::all();
        return view('admin.bank.index', compact('banks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bank' => 'required|string|max:255|unique:banks,nama_bank',
        ]);

        Bank::create([
            'nama_bank' => strtoupper($request->nama_bank),
        ]);

        return redirect()->back()->with('success', 'Bank berhasil ditambahkan!');
    }

    public function destroy(Bank $bank)
    {
        // Cek apakah bank masih digunakan oleh nasabah
        if ($bank->nasabahs()->count() > 0) {
            return redirect()->back()->with('error', 'Bank tidak bisa dihapus karena masih memiliki data nasabah!');
        }

        $bank->delete();
        return redirect()->back()->with('success', 'Bank berhasil dihapus!');
    }
}