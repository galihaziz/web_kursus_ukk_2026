<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    // Isi data produk
    public function run(): void
    {
        $instructorId = DB::table('users')
            ->where('username', 'instruktur_kursus')
            ->value('id');

        if ($instructorId === null) {
            throw new \RuntimeException('Instruktur kursus tidak ditemukan. Jalankan UserSeeder terlebih dahulu.');
        }

        DB::table('products')->insert([
            [
                'id_user' => $instructorId,
                'nama' => 'Kursus Laravel Dasar',
                'harga' => 150000.00,
                'deskripsi' => 'Belajar dasar framework Laravel untuk pemula.',
                'durasi' => '4 Minggu',
                'level' => 'Dasar',
                'metode_kelas' => 'Online',
                'total_pertemuan' => 8,
                'silabus_singkat' => 'Dasar PHP, routing, controller, dan database Laravel.',
                'fasilitas' => 'Materi digital dan rekaman kelas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id_user' => $instructorId,
                'nama' => 'Kursus Vue.js & API',
                'harga' => 200000.00,
                'deskripsi' => 'Membuat frontend modern dengan Vue.js.',
                'durasi' => '6 Minggu',
                'level' => 'Menengah',
                'metode_kelas' => 'Online',
                'total_pertemuan' => 12,
                'silabus_singkat' => 'Komponen Vue, state, dan integrasi REST API.',
                'fasilitas' => 'Materi digital dan rekaman kelas',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
