<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity; // Wajib ditambahkan
use Spatie\Activitylog\LogOptions; // Wajib ditambahkan

class Bank extends Model
{
    // Tambahkan HasFactory (yang tadi sempat terlewat) dan LogsActivity di sini
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = ['nama_bank', 'kode_bank'];

    // Aturan CCTV untuk Master Bank
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable() // Otomatis mengawasi semua kolom yang ada di $fillable
            ->logOnlyDirty() // Hanya mencatat jika ada data yang benar-benar berubah
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Master Data Bank telah di-{$eventName}");
    }

    // Relasi: Satu Bank bisa dipakai oleh banyak Nasabah
    public function nasabahs()
    {
        return $this->hasMany(Nasabah::class);
    }
}