<?php

namespace Database\Seeders;

// Import seeder dan query builder DB
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstrukturSeeder extends Seeder
{
    // Isi data awal tabel instruktur dari akun instruktur_kursus
    public function run(): void
    {
        // Ambil user instruktur dari tabel users
        $userInstruktur = DB::table('users')
            ->where('username', 'instruktur_kursus')
            ->first();

        // Pastikan user instruktur sudah ada
        if ($userInstruktur === null) {
            throw new \RuntimeException('User instruktur_kursus belum tersedia. Jalankan UserSeeder terlebih dahulu.');
        }

        // Simpan atau perbarui data instruktur
        DB::table('instruktur')->updateOrInsert(
            ['gmail' => $userInstruktur->gmail],
            [
                'id_user' => $userInstruktur->id,
                'nama' => $userInstruktur->nama,
                'keahlian' => 'Fullstack Laravel & Web Engineering',
                'no_wa' => $userInstruktur->no_wa,
                'bio' => 'Instruktur pengajar kelas web development berbasis Laravel 12.',
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
