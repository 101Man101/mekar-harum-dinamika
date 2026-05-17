<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; 

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nik',        
        'name',       
        'email',
        'nomor_hp',   
        'foto_profil', // <-- TAMBAHAN: Untuk menyimpan nama file foto
        'is_active',   // <-- TAMBAHAN: Status akun (1 = Aktif, 0 = Nonaktif/Resign)
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean', // Pastikan dibaca sebagai true/false
        ];
    }

    // =========================================
    // RELASI DATABASE (PENTING UNTUK JOIN DATA)
    // =========================================

    // Relasi: 1 User (Marketing) mengelola banyak Nasabah
    public function nasabahs()
    {
        return $this->hasMany(Nasabah::class);
    }

    // Relasi: 1 User (Marketing) memiliki banyak riwayat pengajuan Insentif
    public function insentifs()
    {
        return $this->hasMany(Insentif::class);
    }
}