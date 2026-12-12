<?php

// Import class migrasi dan skema tabel Laravel
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Jalankan migrasi: buat tabel instruktur
    public function up(): void
    {
        Schema::create('instruktur', function (Blueprint $table) {
            $table->id();                                                              // Primary key
            $table->foreignId('id_user')->constrained('users')->cascadeOnDelete();     // FK ke tabel users
            $table->string('nama');                                                    // Nama lengkap instruktur
            $table->string('keahlian');                                                // Bidang keahlian
            $table->string('no_wa');                                                   // Nomor WhatsApp
            $table->string('gmail')->unique();                                         // Email Gmail unik
            $table->text('bio')->nullable();                                           // Bio singkat (opsional)
            $table->string('status')->default('aktif');                                // Status keaktifan
            $table->timestamps();                                                      // Kolom created_at & updated_at
        });
    }

    // Rollback migrasi: hapus tabel instruktur
    public function down(): void
    {
        Schema::dropIfExists('instruktur');
    }
};
