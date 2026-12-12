<?php

namespace App\Models;

// Import class model dan relasi Eloquent
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Instruktur extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'instruktur';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'id_user',
        'nama',
        'keahlian',
        'no_wa',
        'gmail',
        'bio',
        'status',
    ];

    // Relasi ke akun pemilik di tabel users
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Scope filter instruktur berstatus aktif
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'aktif');
    }
}
