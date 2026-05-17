<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Spatie\Activitylog\Traits\LogsActivity; 
use Spatie\Activitylog\LogOptions; 

class Nasabah extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $fillable = [
        'user_id', 
        'bank_id',
        'nip', 
        'nama_lengkap', 
        'nominal_pinjaman', 
        'nomor_hp', 
        'provinsi', 
        'kota_kabupaten', 
        'kecamatan_kelurahan',
        'file_ktp', 
        'foto_nasabah',
        'status_pengajuan',
    ];

    /**
     * 1. CASTING TIPE DATA
     * Memastikan data diolah dalam tipe yang benar (bukan string)
     */
    protected function casts(): array
    {
        return [
            'nominal_pinjaman' => 'integer', 
        ];
    }

    /**
     * 2. ACTIVITY LOG OPTIONS
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll() 
            ->logOnlyDirty() 
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(fn(string $eventName) => "Data pengajuan nasabah telah di-{$eventName}");
    }

    // ==========================================
    // 3. RELASI DATA (Dilengkapi Return Type Hint)
    // ==========================================

    public function marketing(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function logs(): HasMany 
    { 
        return $this->hasMany(StatusLog::class); 
    }

    public function bank(): BelongsTo
    {
        return $this->belongsTo(Bank::class, 'bank_id');
    }

    // ==========================================
    // 4. ACCESSORS (Mempermudah pemanggilan di Blade)
    // ==========================================
    
    /**
     * Di Blade tinggal panggil: $nasabah->file_ktp_url
     */
    protected function fileKtpUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->file_ktp ? asset('storage/' . $this->file_ktp) : null,
        );
    }

    /**
     * Di Blade tinggal panggil: $nasabah->foto_nasabah_url
     */
    protected function fotoNasabahUrl(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->foto_nasabah ? asset('storage/' . $this->foto_nasabah) : null,
        );
    }

    // ==========================================
    // 5. LOCAL SCOPES (Bikin Query di Controller Makin Pendek)
    // ==========================================

    /**
     * Bisa dipakai seperti: Nasabah::disetujui()->get();
     */
    public function scopeDisetujui($query)
    {
        return $query->where('status_pengajuan', 'disetujui');
    }

    /**
     * Bisa dipakai seperti: Nasabah::pending()->get();
     */
    public function scopePending($query)
    {
        return $query->where('status_pengajuan', 'pending');
    }
}