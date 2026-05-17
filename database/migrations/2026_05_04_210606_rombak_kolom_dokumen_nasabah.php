<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nasabahs', function (Blueprint $table) {
            // 1. Hapus relasi dan kolom instansi
            $table->dropForeign(['instansi_id']); // Matikan kuncian foreign key dulu
            $table->dropColumn('instansi_id');    // Baru hapus laci instansi
            
            // 2. Hapus laci slip gaji
            $table->dropColumn('file_slip_gaji');
            
            // 3. Ubah nama laci file_sk menjadi foto_nasabah
            $table->renameColumn('file_sk', 'foto_nasabah');
        });
    }

    public function down(): void
    {
        // (Bisa dikosongkan saja untuk skenario ini)
    }
};