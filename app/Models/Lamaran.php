<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lamaran extends Model
{
    protected $table = 'lamaran';

    protected $fillable = [
        'pelamar_id',
        'lowongan_id',
        'file_cv',
        'status',
        'tanggal_melamar',
    ];

    protected $casts = [
        'tanggal_melamar' => 'date',
    ];

    // Relasi ke pelamar
    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(Pelamar::class);
    }

    // Relasi ke lowongan
    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }
}
