<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('insentifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('periode_bulan'); // Contoh: "05-2026"
            $table->decimal('total_pencairan', 15, 2); // Total nominal pinjaman cair
            $table->decimal('nominal_insentif', 15, 2); // Jumlah uang insentif (misal 1% dari total cair)
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('pending');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insentifs');
    }
};