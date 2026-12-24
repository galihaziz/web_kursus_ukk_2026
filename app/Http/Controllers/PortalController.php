<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortalController extends Controller
{
    // Daftar kursus
    private function courses(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Fullstack Laravel 12',
                'level' => 'Dasar',
                'format' => 'Online',
                'duration' => '12 Pertemuan • 4 Minggu',
                'schedule' => 'Sen, Rab, Jum',
                'hours' => '09:00 - 11:30 WIB',
                'quota' => 6,
                'capacity' => 20,
                'price' => 1250000,
                'category' => 'web',
                'accent' => 'blue',
            ],
            [
                'id' => 2,
                'title' => 'UI/UX Product Design',
                'level' => 'Menengah',
                'format' => 'Offline',
                'duration' => '8 Pertemuan • Lab Komputer',
                'schedule' => 'Sabtu & Minggu',
                'hours' => '13:00 - 16:00 WIB',
                'quota' => 2,
                'capacity' => 15,
                'price' => 950000,
                'category' => 'design',
                'accent' => 'violet',
            ],
            [
                'id' => 3,
                'title' => 'Data Analytics Python',
                'level' => 'Lanjutan',
                'format' => 'Hybrid',
                'duration' => '10 Pertemuan • 5 Minggu',
                'schedule' => 'Selasa & Kamis',
                'hours' => '19:00 - 21:00 WIB',
                'quota' => 0,
                'capacity' => 20,
                'price' => 1500000,
                'category' => 'data',
                'accent' => 'orange',
            ],
        ];
    }

    // Tampilkan dashboard
    public function dashboard()
    {
        return view('pages.student.dashboard', [
            'stats' => [
                ['label' => 'Kursus aktif', 'value' => '2', 'note' => 'Sedang dipelajari', 'icon' => 'book'],
                ['label' => 'Jam belajar', 'value' => '24 jam', 'note' => 'Bulan ini', 'icon' => 'clock'],
                ['label' => 'Sertifikat', 'value' => '1', 'note' => 'Berhasil diraih', 'icon' => 'award'],
            ],
            'nextClass' => [
                'title' => 'Fullstack Laravel 12',
                'schedule' => 'Hari ini, 09:00 - 11:30 WIB',
                'instructor' => 'Kelas online • Pertemuan 5',
            ],
            'courses' => array_slice($this->courses(), 0, 2),
        ]);
    }

    // Tampilkan katalog
    public function catalog(Request $request)
    {
        $courses = collect($this->courses());
        $search = trim((string) $request->query('q', ''));

        if ($search !== '') {
            $courses = $courses->filter(
                // Cocokkan pencarian
                fn (array $course) => str_contains(strtolower($course['title']), strtolower($search))
            );
        }

        return view('pages.catalog.index', [
            'courses' => $courses->values(),
            'search' => $search,
        ]);
    }

    // Tampilkan kursus saya
    public function myCourses()
    {
        return view('pages.student.my-courses', ['courses' => array_slice($this->courses(), 0, 2)]);
    }

    // Tampilkan pesanan
    public function orders()
    {
        return view('pages.student.orders', [
            'orders' => [
                ['code' => 'CH-2026-0182', 'course' => 'Fullstack Laravel 12', 'date' => '07 Des 2026', 'amount' => 1250000, 'status' => 'Menunggu pembayaran'],
                ['code' => 'CH-2026-0148', 'course' => 'UI/UX Product Design', 'date' => '02 Des 2026', 'amount' => 950000, 'status' => 'Lunas'],
            ],
        ]);
    }

    // Tampilkan notifikasi
    public function notifications()
    {
        return view('pages.student.notifications', [
            'notifications' => [
                ['title' => 'Kelas akan segera dimulai', 'body' => 'Kursus Fullstack Laravel 12 dimulai hari ini pukul 09:00 WIB.', 'time' => '10 menit lalu', 'type' => 'calendar'],
                ['title' => 'Pembayaran berhasil', 'body' => 'Pesanan UI/UX Product Design telah berhasil dibayar.', 'time' => 'Kemarin', 'type' => 'check'],
                ['title' => 'Materi baru tersedia', 'body' => 'Modul 4: Routing dan Controller sudah dapat dipelajari.', 'time' => '2 hari lalu', 'type' => 'book'],
            ],
        ]);
    }

    // Tampilkan profil
    public function profile()
    {
        return view('pages.student.profile');
    }

    // Tampilkan login
    public function login()
    {
        return view('pages.auth.form', ['mode' => 'login']);
    }

    // Tampilkan pendaftaran
    public function register()
    {
        return view('pages.auth.form', ['mode' => 'register']);
    }
}
