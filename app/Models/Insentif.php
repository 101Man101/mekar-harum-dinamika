<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Insentif extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'periode_bulan',
        'total_pencairan',
        'nominal_insentif',
        'status',
        'catatan_admin',
    ];

    public function marketing()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}