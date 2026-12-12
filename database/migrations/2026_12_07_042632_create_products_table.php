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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_user')->constrained('users');
            $table->string('nama');
            $table->decimal('harga', 12, 2);
            $table->text('deskripsi')->nullable();
            $table->string('durasi');
            $table->string('level');
            $table->string('metode_kelas');
            $table->unsignedSmallInteger('total_pertemuan');
            $table->text('silabus_singkat')->nullable();
            $table->text('fasilitas')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
