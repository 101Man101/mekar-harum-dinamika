<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StatusLog extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi secara massal
    protected $fillable = [
        'nasabah_id',
        'status_lama',
        'status_baru',
        'user_id'
    ];

    // Relasi balik: Setiap log ini milik satu nasabah tertentu
    public function nasabah()
    {
        return $this->belongsTo(Nasabah::class);
    }

    // Relasi: Mengetahui siapa (Admin/Marketing) yang melakukan perubahan ini
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}