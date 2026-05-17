<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wilayahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_wilayah')->unique(); 
            
            // 3 Kolom Hierarki Wilayah Baru
            $table->string('provinsi');
            $table->string('kota_kabupaten');
            $table->string('kecamatan_kelurahan');
            
            $table->enum('status', ['Aktif', 'Non-Aktif'])->default('Aktif');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wilayahs');
    }
};