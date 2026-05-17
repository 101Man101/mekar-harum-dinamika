<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    use HasFactory;

    protected $fillable = ['provinsi_id', 'kode_kota', 'nama_kota', 'status', 'keterangan'];

    // Relasi: Satu Kota dimiliki oleh Satu Provinsi (BelongsTo)
    public function provinsi()
    {
        return $this->belongsTo(Provinsi::class, 'provinsi_id');
    }
    // Relasi: Satu Kota memiliki Banyak Kecamatan (HasMany)
    public function kecamatans()
    {
        return $this->hasMany(Kecamatan::class, 'kota_id');
    }
}