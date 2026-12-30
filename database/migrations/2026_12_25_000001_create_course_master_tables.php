<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Buat tabel master kursus
    public function up(): void
    {
        Schema::create('course_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        Schema::create('course_levels', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });

        Schema::create('course_methods', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('status')->default('aktif');
            $table->timestamps();
        });
    }

    // Hapus tabel master kursus
    public function down(): void
    {
        Schema::dropIfExists('course_methods');
        Schema::dropIfExists('course_levels');
        Schema::dropIfExists('course_categories');
    }
};
