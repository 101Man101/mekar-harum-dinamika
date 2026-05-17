<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $fillable = ['kota_id', 'kode_kecamatan', 'nama_kecamatan', 'status', 'keterangan'];

    // Relasi: Satu Kecamatan dimiliki oleh Satu Kota
    public function kota()
    {
        return $this->belongsTo(Kota::class, 'kota_id');
    }
}