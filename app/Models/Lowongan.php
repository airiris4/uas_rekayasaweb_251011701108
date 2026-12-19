<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongan';

    protected $fillable = [
        'perusahaan_id',
        'bidang_id',
        'judul',
        'deskripsi',
        'batas_waktu',
        'status',
    ];

    protected $casts = [
        'batas_waktu' => 'date',
    ];

    // Relasi ke perusahaan
    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    // Relasi ke bidang
    public function bidang(): BelongsTo
    {
        return $this->belongsTo(Bidang::class);
    }

    // Relasi ke banyak lamaran
    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }
}
