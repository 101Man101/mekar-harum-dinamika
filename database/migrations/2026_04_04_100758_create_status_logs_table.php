<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('status_logs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('nasabah_id')->constrained()->onDelete('cascade');
        $table->string('status_lama')->nullable();
        $table->string('status_baru');
        $table->foreignId('user_id'); // Siapa yang mengubah (Admin/Marketing)
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('status_logs');
    }
};
