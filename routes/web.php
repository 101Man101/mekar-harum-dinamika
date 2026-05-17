<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BankController;
use App\Http\Controllers\InstansiController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\ProvinsiController;
use App\Http\Controllers\KotaController;
use App\Http\Controllers\KecamatanController;
use App\Http\Controllers\DashboardController; 
use App\Http\Controllers\SimulasiController; 

// ==========================================
// ROUTE PUBLIK (Bisa diakses tanpa Login)
// ==========================================
Route::get('/', [LandingPageController::class, 'index'])->name('home'); // (Ubah nama jadi home jika pakai link sebelumnya)

Route::get('/about', function () {
    return view('about'); 
});

// Pindahkan Kebijakan Privasi ke sini agar bisa dibaca oleh pengunjung umum!
Route::get('/privacy', function () {
    return view('privacy');
})->name('privacy');

// Route untuk Halaman Syarat & Ketentuan
Route::get('/terms', function () {
    return view('terms');
})->name('terms');

// ==========================================
// DASHBOARD TERINTEGRASI 
// ==========================================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// ==========================================
// KELOMPOK ROUTE YANG PERLU LOGIN (AUTH)
// ==========================================
Route::middleware('auth')->group(function () {
    
    // Profile User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Simulasi (Hanya untuk Pegawai yang Login)
    Route::match(['get', 'post'], '/simulasi', [SimulasiController::class, 'index'])->name('simulasi');

    // ==========================================
    // API UNTUK CASCADING DROPDOWN WILAYAH
    // ==========================================
    Route::get('/api/get-kota/{nama_provinsi}', function($nama_provinsi) {
        $provinsi = \App\Models\Provinsi::where('nama_provinsi', $nama_provinsi)->first();
        if (!$provinsi) return response()->json([]);
        
        return \App\Models\Kota::where('provinsi_id', $provinsi->id)->where('status', 'Aktif')->get();
    });

    Route::get('/api/get-kecamatan/{nama_kota}', function($nama_kota) {
        $kota = \App\Models\Kota::where('nama_kota', $nama_kota)->first();
        if (!$kota) return response()->json([]);
        
        return \App\Models\Kecamatan::where('kota_id', $kota->id)->where('status', 'Aktif')->get();
    });

    // ==========================================
    // ROLE: MARKETING & ADMIN
    // ==========================================
    Route::middleware(['role:marketing|admin'])->group(function () {
        Route::get('/nasabah', [NasabahController::class, 'index'])->name('nasabah.index');
        Route::get('/nasabah/tambah', [NasabahController::class, 'create'])->name('nasabah.create');
        Route::post('/nasabah', [NasabahController::class, 'store'])->name('nasabah.store');
        Route::get('/nasabah/{nasabah}', [NasabahController::class, 'show'])->name('nasabah.show');
        Route::get('/nasabah/{nasabah}/edit', [NasabahController::class, 'edit'])->name('nasabah.edit');
        Route::put('/nasabah/{nasabah}', [NasabahController::class, 'update'])->name('nasabah.update');
        Route::delete('/nasabah/{nasabah}', [NasabahController::class, 'destroy'])->name('nasabah.destroy');
        
        // Insentif Marketing
        Route::get('/insentif', [\App\Http\Controllers\InsentifController::class, 'index'])->name('insentif.index');
        Route::post('/insentif', [\App\Http\Controllers\InsentifController::class, 'store'])->name('insentif.store');
    });

    // ==========================================
    // ROLE: ADMIN (Pemegang Kuasa Penuh)
    // ==========================================
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        
        // 1. Verifikasi Nasabah
        Route::get('/nasabah', [AdminController::class, 'index'])->name('nasabah.index');
        Route::get('/nasabah/{nasabah}', [AdminController::class, 'show'])->name('nasabah.show');
        Route::put('/nasabah/{nasabah}/status', [AdminController::class, 'updateStatus'])->name('nasabah.update-status');
        
        // 2. Laporan
        Route::get('/laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakPdf'])->name('laporan.cetak');
        Route::get('/laporan/excel', [\App\Http\Controllers\Admin\LaporanController::class, 'cetakExcel'])->name('laporan.excel');
        
        // 3. Route Laporan Pindahan
        Route::get('/cetak-laporan', [AdminController::class, 'cetakLaporan'])->name('laporan.cetak_lama');
        Route::get('/export-excel', [AdminController::class, 'exportExcel'])->name('export.excel_lama');
        
        // Manajemen User
        Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
        
        // 4. Master Data
        Route::resource('instansi', InstansiController::class)->only(['index', 'store', 'destroy']);
        Route::resource('bank', BankController::class)->only(['index', 'store', 'destroy']);
        Route::resource('provinsi', ProvinsiController::class);
        Route::resource('kota', KotaController::class);
        Route::resource('kecamatan', KecamatanController::class);
        
        // Verifikasi Insentif Marketing
        Route::get('/insentif', [AdminController::class, 'insentifIndex'])->name('insentif.index');
        Route::put('/insentif/{insentif}', [AdminController::class, 'insentifUpdate'])->name('insentif.update');

        // 5. Log Aktivitas Sistem
        Route::get('/log-aktivitas', [\App\Http\Controllers\Admin\LogController::class, 'index'])->name('log.index');
    });
});

require __DIR__.'/auth.php';