<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JadwalKursus extends Model
{
    use HasFactory;

    // Nama tabel database
    protected $table = 'jadwal_kursus';

    // Kolom isi massal
    protected $fillable = [
        'id_produk',
        'id_instruktur',
        'nama_batch',
        'tanggal_mulai',
        'tanggal_selesai',
        'hari_kursus',
        'jam_mulai',
        'jam_selesai',
        'lokasi_kelas',
        'kuota_maksimal',
        'kuota_terisi',
        'status_jadwal',
    ];

    // Konversi tipe kolom
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'kuota_maksimal' => 'integer',
            'kuota_terisi' => 'integer',
        ];
    }

    // Relasi produk kursus
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'id_produk');
    }

    // Relasi instruktur pengajar
    public function instruktur(): BelongsTo
    {
        return $this->belongsTo(Instruktur::class, 'id_instruktur');
    }

    // Hitung sisa kuota
    public function sisaKuota(): int
    {
        return max(0, (int) $this->kuota_maksimal - (int) $this->kuota_terisi);
    }

    // Cek status tersedia
    public function bisaDipesan(): bool
    {
        return strtolower((string) $this->status_jadwal) === 'buka' && $this->sisaKuota() > 0;
    }
}
