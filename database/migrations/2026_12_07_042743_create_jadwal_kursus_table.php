<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_kursus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_produk')->constrained('products')->onDelete('cascade');
            $table->string('nama_batch');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('hari_kursus');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->string('lokasi_kelas');
            $table->unsignedInteger('kuota_maksimal');
            $table->unsignedInteger('kuota_terisi')->default(0);
            $table->string('status_jadwal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_kursus');
    }
};
