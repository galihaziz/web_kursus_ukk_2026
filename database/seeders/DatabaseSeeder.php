<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Jalankan seeder berurutan
        $this->call([
            UserSeeder::class,       // Data user
            InstrukturSeeder::class, // Data instruktur
            ProductSeeder::class,    // Data paket kursus
        ]);

        User::factory()->create([
            'username' => 'test_user',
            'gmail' => 'test@example.com',
            'no_wa' => '081234567893',
            'nama' => 'Test User',
            'role' => 'peserta',
        ]);
    }
}
