<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity; // Wajib ditambahkan
use Spatie\Activitylog\LogOptions; // Wajib ditambahkan

class Instansi extends Model
{
    // Tambahkan LogsActivity di sini
    use HasFactory, LogsActivity; 

    protected $fillable = ['nama_instansi', 'singkatan'];

    // Aturan CCTV untuk Master Instansi
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable() // Otomatis mengawasi semua kolom yang ada di $fillable
            ->logOnlyDirty() // Hanya mencatat jika ada data yang benar-benar berubah
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Master Data Instansi telah di-{$eventName}");
    }

    public function nasabahs()
    {
        return $this->hasMany(Nasabah::class);
    }
}