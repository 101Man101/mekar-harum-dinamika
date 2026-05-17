<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. KITA PAKSA BUAT TABEL BANKS DULU DI SINI
        if (!Schema::hasTable('banks')) {
            Schema::create('banks', function (Blueprint $table) {
                $table->id();
                $table->string('nama_bank');
                $table->timestamps();
            });
        }

        // 2. SETELAH BANKS JADI, BARU KITA BUAT NASABAHS
        Schema::create('nasabahs', function (Blueprint $table) {
            $table->id();
            
            // Relasi
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('instansi_id')->constrained('instansis')->onDelete('cascade');
            $table->foreignId('bank_id')->nullable()->constrained('banks')->onDelete('set null');

            // Data Diri
            $table->string('nip', 50);
            $table->string('nama_lengkap');
            $table->string('nomor_hp', 20);
            $table->integer('nominal_pinjaman');
            
            // File
            $table->string('file_ktp')->nullable();
            $table->string('file_sk')->nullable();
            $table->string('file_slip_gaji')->nullable();
            
            // Status
            $table->enum('status_pengajuan', ['pending', 'diproses_bank', 'disetujui', 'ditolak'])->default('pending');
           
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nasabahs');
        Schema::dropIfExists('banks'); // Pastikan banks juga terhapus saat rollback
    }
};