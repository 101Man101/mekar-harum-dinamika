<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom foto profil (boleh kosong)
            $table->string('foto_profil')->nullable()->after('nomor_hp');
            
            // Menambahkan kolom status aktif (Default: true/aktif)
            $table->boolean('is_active')->default(true)->after('foto_profil')
                  ->comment('1 = Pegawai Aktif, 0 = Resign / Suspend');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['foto_profil', 'is_active']);
        });
    }
};