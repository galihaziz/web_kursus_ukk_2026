<?php

namespace Database\Seeders;

use App\Models\CourseCategory;
use App\Models\CourseLevel;
use App\Models\CourseMethod;
use Illuminate\Database\Seeder;

class CourseMasterSeeder extends Seeder
{
    // Isi data master kursus
    public function run(): void
    {
        foreach (['Programming', 'Design', 'Data', 'Marketing', 'Bisnis', 'Bahasa'] as $name) {
            CourseCategory::firstOrCreate(['nama' => $name], ['status' => 'aktif']);
        }

        foreach (['Dasar', 'Menengah', 'Lanjutan'] as $name) {
            CourseLevel::firstOrCreate(['nama' => $name], ['status' => 'aktif']);
        }

        foreach (['Online', 'Offline', 'Hybrid'] as $name) {
            CourseMethod::firstOrCreate(['nama' => $name], ['status' => 'aktif']);
        }
    }
}
