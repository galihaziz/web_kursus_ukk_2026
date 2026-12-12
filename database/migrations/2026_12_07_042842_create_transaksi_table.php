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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users')->onDelete('cascade');
            $table->foreignId('id_produk')->constrained('products')->onDelete('cascade');
            $table->foreignId('id_jadwal')->constrained('jadwal_kursus')->onDelete('cascade');
            $table->string('no_wa');
            $table->string('no_unik')->unique();
            $table->decimal('harga_saat_transaksi', 12, 2);
            $table->decimal('uang_bayar', 12, 2)->nullable();
            $table->decimal('uang_kembalian', 12, 2)->nullable();
            $table->enum('metode_bayar', ['tunai', 'midtrans']);
            $table->string('status');
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
