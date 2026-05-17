<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // <-- WAJIB DITAMBAHKAN untuk mengelola file foto

class UserController extends Controller
{
    // 1. Menampilkan Daftar User
    public function index(Request $request)
    {
        $query = User::with('roles')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'semua') {
            $query->role($request->role);
        }

        $users = $query->paginate(10)->withQueryString();
        $roles = Role::all(); 

        return view('admin.users.index', compact('users', 'roles'));
    }

    // 2. Menampilkan Form Tambah User
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    // 3. Menyimpan Data User Baru (DENGAN FOTO)
    public function store(Request $request)
    {
        $request->validate([
            'nik' => ['required', 'string', 'max:30', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'exists:roles,name'], 
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'], // Validasi file gambar maks 2MB
        ]);

        // Proses Simpan Foto ke folder storage/app/public/profile-photos
        $fotoPath = null;
        if ($request->hasFile('foto_profil')) {
            $fotoPath = $request->file('foto_profil')->store('profile-photos', 'public');
        }

        $user = User::create([
            'nik' => $request->nik,
            'name' => $request->name, 
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'password' => Hash::make($request->password),
            'foto_profil' => $fotoPath, // Simpan nama file ke database
            'is_active' => true,        // Pegawai baru otomatis aktif
        ]);

        $user->assignRole($request->role);

        return redirect()->route('admin.users.index')->with('success', 'Akun pegawai berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit User
    public function edit(User $user)
    {
        $roles = Role::orderBy('name')->get();
        $userRole = $user->roles->first()->name ?? ''; 
        
        return view('admin.users.edit', compact('user', 'roles', 'userRole'));
    }

    // 5. Menyimpan Perubahan Data (DENGAN FOTO & STATUS AKTIF)
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nik' => ['required', 'string', 'max:30', 'unique:users,nik,' . $user->id],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'nomor_hp' => ['required', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8'], 
            'role' => ['required', 'exists:roles,name'], 
            'is_active' => ['required', 'boolean'], // Validasi status
            'foto_profil' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ]);

        // Proses Update Foto
        $fotoPath = $user->foto_profil;
        if ($request->hasFile('foto_profil')) {
            // Hapus foto lama dari server jika ada
            if ($user->foto_profil && Storage::disk('public')->exists($user->foto_profil)) {
                Storage::disk('public')->delete($user->foto_profil);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto_profil')->store('profile-photos', 'public');
        }

        $user->update([
            'nik' => $request->nik,
            'name' => $request->name, 
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'is_active' => $request->is_active, // Update status aktif/nonaktif
            'foto_profil' => $fotoPath,         // Update file foto
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        $user->syncRoles([$request->role]);

        return redirect()->route('admin.users.index')->with('success', 'Data akun pegawai berhasil diperbarui!');
    }

    // 6. Menonaktifkan Data User (Bukan Dihapus Permanen)
    // 6. Menonaktifkan / Mengaktifkan Data User (Toggle)
    public function destroy(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri saat sedang login.');
        }

        // Jika sedang aktif, maka nonaktifkan. Jika nonaktif, maka aktifkan.
        if ($user->is_active) {
            $user->update(['is_active' => false]);
            return back()->with('success', 'Akun pegawai berhasil DINONAKTIFKAN.');
        } else {
            $user->update(['is_active' => true]);
            return back()->with('success', 'Akun pegawai berhasil DIAKTIFKAN kembali.');
        }
    }
}