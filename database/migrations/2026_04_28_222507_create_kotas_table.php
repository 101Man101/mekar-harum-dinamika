<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kotas', function (Blueprint $table) {
            $table->id();
            
            // INI KUNCI RELASINYA (Menyambungkan ke tabel provinsis)
            $table->foreignId('provinsi_id')->constrained('provinsis')->cascadeOnDelete();
            
            $table->string('kode_kota')->nullable()->unique();
            $table->string('nama_kota');
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kotas');
    }
};