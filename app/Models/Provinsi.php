<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Provinsi extends Model
{
    use HasFactory;

    protected $fillable = ['kode_provinsi', 'nama_provinsi', 'status', 'keterangan'];

    // Relasi: Satu Provinsi memiliki Banyak Kota (HasMany)
    public function kotas()
    {
        return $this->hasMany(Kota::class, 'provinsi_id');
    }
}