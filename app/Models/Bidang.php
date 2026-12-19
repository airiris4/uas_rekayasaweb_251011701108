<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bidang extends Model
{
    protected $table = 'bidang';

    protected $fillable = [
        'nama_bidang',
        'deskripsi',
    ];

    // Relasi ke banyak lowongan
    public function lowongan(): HasMany
    {
        return $this->hasMany(Lowongan::class);
    }
}
