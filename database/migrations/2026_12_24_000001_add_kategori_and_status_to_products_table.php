<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Tambah kolom produk
    public function up(): void
    {
        // Ubah tabel products
        Schema::table('products', function (Blueprint $table) {
            $table->string('kategori')->default('Programming')->after('nama');
            $table->string('status')->default('aktif')->after('fasilitas');
        });
    }

    // Hapus kolom produk
    public function down(): void
    {
        // Kembalikan tabel products
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['kategori', 'status']);
        });
    }
};
