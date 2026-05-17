<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nasabahs', function (Blueprint $table) {
            // Membuat laci penyimpanan untuk wilayah
            $table->string('provinsi')->after('nomor_hp')->nullable();
            $table->string('kota_kabupaten')->after('provinsi')->nullable();
            $table->string('kecamatan_kelurahan')->after('kota_kabupaten')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('nasabahs', function (Blueprint $table) {
            $table->dropColumn(['provinsi', 'kota_kabupaten', 'kecamatan_kelurahan']);
        });
    }
};