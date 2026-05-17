<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            
            // KUNCI RELASI: Menyambungkan ke tabel kotas
            $table->foreignId('kota_id')->constrained('kotas')->cascadeOnDelete();
            
            $table->string('kode_kecamatan')->nullable()->unique();
            $table->string('nama_kecamatan');
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kecamatans');
    }
};