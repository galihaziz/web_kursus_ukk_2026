<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username' => 'admin_kursus',
                'gmail' => 'admin@kursus.test',
                'no_wa' => '081234567890',
                'nama' => 'Admin Kursus',
                'password' => Hash::make('password123'), // Jangan simpan password plain text
                'role' => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'peserta_budi',
                'gmail' => 'budi@kursus.test',
                'no_wa' => '081234567891',
                'nama' => 'Budi',
                'password' => Hash::make('password123'),
                'role' => 'peserta',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username' => 'instruktur_kursus',
                'gmail' => 'instruktur@kursus.test',
                'no_wa' => '081234567892',
                'nama' => 'Instruktur Kursus',
                'password' => Hash::make('password123'),
                'role' => 'instruktur',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
