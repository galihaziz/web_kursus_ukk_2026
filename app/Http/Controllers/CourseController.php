<?php

namespace App\Http\Controllers;

use App\Models\JadwalKursus;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CourseController extends Controller
{
    // Tampilkan katalog kursus
    public function catalog(Request $request)
    {
        $courses = $this->loadCourses();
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

    // Tampilkan detail kursus
    public function show(int|string $kursus)
    {
        $course = $this->findCourse((int) $kursus);

        abort_if($course === null, 404);

        return view('pages.courses.detail', [
            'course' => $course,
        ]);
    }

    // Halaman pesan batch
    public function checkout(int|string $jadwal)
    {
        $found = $this->findBatch((int) $jadwal);

        abort_if($found === null, 404);

        return view('pages.courses.checkout', [
            'course' => $found['course'],
            'batch' => $found['batch'],
        ]);
    }

    // Ambil daftar kursus
    private function loadCourses(): Collection
    {
        try {
            if (Schema::hasTable('products')) {
                $productsQuery = Product::query()
                    ->with(['jadwalKursus' =>
                        // Urutkan jadwal
                        fn ($query) => $query->with('instruktur')->orderBy('tanggal_mulai')]);

                if (Schema::hasColumn('products', 'status')) {
                    $productsQuery->where('status', 'aktif');
                }

                $products = $productsQuery->get();

                if ($products->isNotEmpty()) {
                    return $products->map(
                        // Petakan produk
                        fn (Product $product, int $index) => $this->mapProduct($product, $index)
                    );
                }
            }
        } catch (Throwable) {
            // Gunakan data bawaan
        }

        return collect($this->defaultCourses());
    }

    // Cari detail kursus
    private function findCourse(int $id): ?array
    {
        return $this->loadCourses()->firstWhere('id', $id);
    }

    // Cari jadwal batch
    private function findBatch(int $batchId): ?array
    {
        foreach ($this->loadCourses() as $course) {
            foreach ($course['batches'] as $batch) {
                if ((int) $batch['id'] === $batchId) {
                    return ['course' => $course, 'batch' => $batch];
                }
            }
        }

        return null;
    }

    // Konversi model produk
    private function mapProduct(Product $product, int $index): array
    {
        $batches = $product->jadwalKursus->map(
            // Petakan jadwal
            fn (JadwalKursus $jadwal) => $this->mapBatch($jadwal)
        )->values()->all();
        $activeBatch = collect($batches)->firstWhere('available', true) ?? ($batches[0] ?? null);

        return [
            'id' => $product->id,
            'title' => $product->nama,
            'level' => strtolower((string) $product->level) === 'pemula' ? 'Dasar' : $product->level,
            'format' => $product->metode_kelas,
            'duration' => "{$product->total_pertemuan} Pertemuan • {$product->durasi}",
            'total_meetings' => $product->total_pertemuan,
            'schedule' => $activeBatch['days'] ?? 'Jadwal menyusul',
            'hours' => $activeBatch['hours'] ?? '-',
            'quota' => $activeBatch['remaining'] ?? 0,
            'capacity' => $activeBatch['capacity'] ?? 20,
            'price' => (int) $product->harga,
            'description' => $product->deskripsi ?: 'Program pembelajaran terstruktur bersama mentor berpengalaman.',
            'syllabus' => $this->splitItems($product->silabus_singkat),
            'facilities' => $this->splitItems($product->fasilitas),
            'category' => strtolower($product->metode_kelas),
            'accent' => $this->accentByIndex($index),
            'batches' => $batches,
        ];
    }

    // Konversi model jadwal
    private function mapBatch(JadwalKursus $jadwal): array
    {
        $capacity = max(1, (int) $jadwal->kuota_maksimal);
        $filled = min($capacity, (int) $jadwal->kuota_terisi);
        $remaining = $jadwal->sisaKuota();
        $status = strtoupper((string) $jadwal->status_jadwal);

        return [
            'id' => $jadwal->id,
            'name' => $jadwal->nama_batch,
            'status' => $status === 'BUKA' && $remaining === 0 ? 'PENUH' : $status,
            'available' => $jadwal->bisaDipesan(),
            'date_range' => Carbon::parse($jadwal->tanggal_mulai)->translatedFormat('d M Y')
                .' - '.Carbon::parse($jadwal->tanggal_selesai)->translatedFormat('d M Y'),
            'days' => $jadwal->hari_kursus,
            'hours' => substr((string) $jadwal->jam_mulai, 0, 5).' - '.substr((string) $jadwal->jam_selesai, 0, 5).' WIB',
            'location' => $jadwal->lokasi_kelas,
            'instructor' => $jadwal->instruktur?->nama,
            'filled' => $filled,
            'capacity' => $capacity,
            'remaining' => $remaining,
        ];
    }

    // Pecah daftar teks
    private function splitItems(?string $text): array
    {
        if ($text === null || trim($text) === '') {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n|•/', $text) ?: [])
            ->map(
                // Rapikan item
                fn (string $item) => trim($item)
            )
            ->filter()
            ->values()
            ->all();
    }

    // Pilih warna aksen
    private function accentByIndex(int $index): string
    {
        return ['blue', 'violet', 'orange'][$index % 3];
    }

    // Data kursus bawaan
    private function defaultCourses(): array
    {
        return [
            [
                'id' => 1,
                'title' => 'Fullstack Laravel 12',
                'level' => 'Dasar',
                'format' => 'Online',
                'duration' => '12 Pertemuan • 4 Minggu',
                'total_meetings' => 12,
                'schedule' => 'Sen, Rab, Jum',
                'hours' => '09:00 - 11:30 WIB',
                'quota' => 6,
                'capacity' => 20,
                'price' => 1250000,
                'category' => 'web',
                'accent' => 'blue',
                'description' => 'Pelajari arsitektur Laravel 12 dari dasar routing, Eloquent ORM, autentikasi multi-role, hingga integrasi payment gateway dan deployment.',
                'syllabus' => [
                    'Modul 1: Arsitektur & Routing Laravel 12',
                    'Modul 2: Eloquent ORM & DB Transaction',
                    'Modul 3: Autentikasi Multi-Role & Middleware',
                    'Modul 4: Payment Gateway & Queue Mail',
                    'Modul 5: Deployment & Studi Kasus Akhir',
                ],
                'facilities' => [
                    'E-Modul PDF',
                    'Sertifikat Kelulusan',
                    'Rekaman Sesi Kelas & Grup Diskusi',
                ],
                'batches' => [
                    [
                        'id' => 101,
                        'name' => 'Batch 05 • Pagi',
                        'status' => 'BUKA',
                        'available' => true,
                        'date_range' => '10 Des 2026 - 06 Jan 2027',
                        'days' => 'Senin, Rabu, Jumat',
                        'hours' => '09:00 - 11:30 WIB',
                        'location' => 'Zoom Meeting Pro (Tautan via Dasbor)',
                        'instructor' => 'Instruktur Kursus',
                        'filled' => 14,
                        'capacity' => 20,
                        'remaining' => 6,
                    ],
                    [
                        'id' => 102,
                        'name' => 'Batch 04 • Malam',
                        'status' => 'PENUH',
                        'available' => false,
                        'date_range' => '01 Des 2026 - 28 Des 2026',
                        'days' => 'Selasa, Kamis, Sabtu',
                        'hours' => '19:00 - 21:30 WIB',
                        'location' => 'Zoom Meeting Pro',
                        'instructor' => 'Instruktur Kursus',
                        'filled' => 20,
                        'capacity' => 20,
                        'remaining' => 0,
                    ],
                ],
            ],
            [
                'id' => 2,
                'title' => 'UI/UX Product Design',
                'level' => 'Menengah',
                'format' => 'Offline',
                'duration' => '8 Pertemuan • Lab Komputer',
                'total_meetings' => 8,
                'schedule' => 'Sabtu & Minggu',
                'hours' => '13:00 - 16:00 WIB',
                'quota' => 2,
                'capacity' => 15,
                'price' => 950000,
                'category' => 'design',
                'accent' => 'violet',
                'description' => 'Kuasai riset pengguna, wireframe, design system, dan prototyping interaktif untuk produk web dan mobile siap produksi.',
                'syllabus' => [
                    'Modul 1: Design Thinking & User Research',
                    'Modul 2: Information Architecture & User Flow',
                    'Modul 3: Component Library & Auto Layout',
                    'Modul 4: Interactive Prototyping & Usability Testing',
                ],
                'facilities' => [
                    'Lab Komputer & Perangkat Praktik',
                    'File Template Design System',
                    'Sertifikat Kelulusan & Review Portofolio',
                ],
                'batches' => [
                    [
                        'id' => 201,
                        'name' => 'Batch 02 • Akhir Pekan',
                        'status' => 'BUKA',
                        'available' => true,
                        'date_range' => '19 Des 2026 - 10 Jan 2027',
                        'days' => 'Sabtu & Minggu',
                        'hours' => '13:00 - 16:00 WIB',
                        'location' => 'Lab Komputer Lt. 2',
                        'instructor' => 'Instruktur Kursus',
                        'filled' => 13,
                        'capacity' => 15,
                        'remaining' => 2,
                    ],
                ],
            ],
            [
                'id' => 3,
                'title' => 'Data Analytics Python',
                'level' => 'Lanjutan',
                'format' => 'Hybrid',
                'duration' => '10 Pertemuan • 5 Minggu',
                'total_meetings' => 10,
                'schedule' => 'Selasa & Kamis',
                'hours' => '19:00 - 21:00 WIB',
                'quota' => 0,
                'capacity' => 20,
                'price' => 1500000,
                'category' => 'data',
                'accent' => 'orange',
                'description' => 'Analisis data bisnis skala nyata dengan Python, Pandas, visualisasi data interaktif, dan penyusunan dashboard insight.',
                'syllabus' => [
                    'Modul 1: Data Wrangling dengan Pandas',
                    'Modul 2: Exploratory Data Analysis',
                    'Modul 3: Visualisasi & Storytelling Data',
                    'Modul 4: Capstone Dashboard Analitik',
                ],
                'facilities' => [
                    'Dataset Studi Kasus Industri',
                    'E-Modul & Notebook Python',
                    'Sertifikat Kelulusan',
                ],
                'batches' => [
                    [
                        'id' => 301,
                        'name' => 'Batch 01 • Malam',
                        'status' => 'PENUH',
                        'available' => false,
                        'date_range' => '05 Jan 2027 - 06 Feb 2027',
                        'days' => 'Selasa & Kamis',
                        'hours' => '19:00 - 21:00 WIB',
                        'location' => 'Hybrid (Ruang Data & Zoom)',
                        'instructor' => 'Instruktur Kursus',
                        'filled' => 20,
                        'capacity' => 20,
                        'remaining' => 0,
                    ],
                ],
            ],
        ];
    }
}
