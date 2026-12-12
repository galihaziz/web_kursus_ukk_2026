<?php

// Import class migrasi dan skema tabel Laravel
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Jalankan migrasi: tambah FK id_instruktur ke jadwal_kursus
    public function up(): void
    {
        Schema::table('jadwal_kursus', function (Blueprint $table) {
            // FK ke tabel instruktur (relasi Mengajar 1:N)
            $table->foreignId('id_instruktur')
                ->nullable()
                ->after('id_produk')
                ->constrained('instruktur')
                ->nullOnDelete();
        });
    }

    // Rollback migrasi: hapus FK id_instruktur dari jadwal_kursus
    public function down(): void
    {
        Schema::table('jadwal_kursus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_instruktur');
        });
    }
};
