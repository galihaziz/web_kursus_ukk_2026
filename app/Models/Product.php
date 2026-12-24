<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    // Nama tabel database
    protected $table = 'products';

    // Kolom isi massal
    protected $fillable = [
        'id_user',
        'nama',
        'harga',
        'deskripsi',
        'durasi',
        'level',
        'metode_kelas',
        'total_pertemuan',
        'silabus_singkat',
        'fasilitas',
    ];

    // Konversi tipe kolom
    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'total_pertemuan' => 'integer',
        ];
    }

    // Relasi pembuat kursus
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    // Relasi jadwal kursus
    public function jadwalKursus(): HasMany
    {
        return $this->hasMany(JadwalKursus::class, 'id_produk');
    }
}
