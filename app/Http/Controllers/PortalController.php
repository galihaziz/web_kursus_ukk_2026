<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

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
    public function dashboard(Request $request): View
    {
        $transactions = $this->transactionsFor($request->user());
        $today = today()->toDateString();
        $activeCourses = $transactions
            ->filter(fn (object $transaction): bool => strtolower((string) $transaction->status) === 'lunas'
                && $transaction->tanggal_selesai >= $today)
            ->unique('id_jadwal')
            ->values();
        $nextClass = $activeCourses
            ->filter(fn (object $transaction): bool => $transaction->tanggal_mulai >= $today)
            ->sortBy('tanggal_mulai')
            ->first();

        return view('pages.student.dashboard', [
            'stats' => [
                ['label' => 'Kursus aktif', 'value' => (string) $activeCourses->count(), 'note' => 'Kursus yang sudah dibayar', 'icon' => 'book'],
                ['label' => 'Jam belajar', 'value' => '0 jam', 'note' => 'Belum ada data progres', 'icon' => 'clock'],
                ['label' => 'Sertifikat', 'value' => '0', 'note' => 'Belum ada sertifikat', 'icon' => 'award'],
            ],
            'nextClass' => $nextClass === null ? null : [
                'title' => $nextClass->course_name,
                'schedule' => Carbon::parse($nextClass->tanggal_mulai)->translatedFormat('d M Y')
                    .' · '.substr((string) $nextClass->jam_mulai, 0, 5).' - '.substr((string) $nextClass->jam_selesai, 0, 5),
                'instructor' => $nextClass->nama_batch.' · '.$nextClass->lokasi_kelas,
            ],
            'courses' => $activeCourses
                ->take(2)
                ->map(fn (object $transaction): array => $this->courseCardData($transaction))
                ->all(),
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
    public function myCourses(Request $request): View
    {
        $today = today()->toDateString();
        $courses = $this->transactionsFor($request->user())
            ->filter(fn (object $transaction): bool => strtolower((string) $transaction->status) === 'lunas')
            ->unique('id_jadwal')
            ->values()
            ->map(function (object $transaction) use ($today): array {
                return $this->courseCardData($transaction) + [
                    'status' => $transaction->tanggal_selesai < $today ? 'Selesai' : 'Sedang berjalan',
                ];
            });

        return view('pages.student.my-courses', [
            'courses' => $courses,
            'activeCount' => $courses->where('status', 'Sedang berjalan')->count(),
            'completedCount' => $courses->where('status', 'Selesai')->count(),
        ]);
    }

    // Tampilkan pesanan
    public function orders(Request $request): View
    {
        $orders = $this->transactionsFor($request->user())
            ->map(fn (object $transaction): array => [
                'code' => $transaction->no_unik,
                'course' => $transaction->course_name,
                'date' => Carbon::parse($transaction->created_at)->translatedFormat('d M Y'),
                'amount' => (float) $transaction->harga_saat_transaksi,
                'status' => ucfirst(str_replace('_', ' ', strtolower((string) $transaction->status))),
            ]);

        return view('pages.student.orders', ['orders' => $orders]);
    }

    // Tampilkan notifikasi
    public function notifications(Request $request): View
    {
        $notifications = DB::table('notifications')
            ->where('id_user', $request->user()->getKey())
            ->latest('created_at')
            ->get()
            ->map(fn (object $notification): array => [
                'title' => $notification->judul,
                'body' => $notification->pesan,
                'time' => Carbon::parse($notification->created_at)->translatedFormat('d M Y, H:i'),
                'type' => match (strtolower((string) $notification->kanal)) {
                    'calendar' => 'calendar',
                    'payment', 'check' => 'check',
                    default => 'book',
                },
                'unread' => $notification->dibaca_at === null,
            ]);

        return view('pages.student.notifications', ['notifications' => $notifications]);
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

    // Ambil transaksi pengguna
    private function transactionsFor(User $user): Collection
    {
        return DB::table('transaksi')
            ->join('products', 'products.id', '=', 'transaksi.id_produk')
            ->join('jadwal_kursus', 'jadwal_kursus.id', '=', 'transaksi.id_jadwal')
            ->where('transaksi.id_user', $user->getKey())
            ->select([
                'transaksi.id',
                'transaksi.id_produk',
                'transaksi.id_jadwal',
                'transaksi.no_unik',
                'transaksi.harga_saat_transaksi',
                'transaksi.status',
                'transaksi.created_at',
                'products.nama as course_name',
                'products.kategori',
                'products.level',
                'products.metode_kelas',
                'products.durasi',
                'products.total_pertemuan',
                'jadwal_kursus.nama_batch',
                'jadwal_kursus.tanggal_mulai',
                'jadwal_kursus.tanggal_selesai',
                'jadwal_kursus.hari_kursus',
                'jadwal_kursus.jam_mulai',
                'jadwal_kursus.jam_selesai',
                'jadwal_kursus.kuota_maksimal',
                'jadwal_kursus.kuota_terisi',
            ])
            ->latest('transaksi.created_at')
            ->get();
    }

    // Petakan data kursus
    private function courseCardData(object $transaction): array
    {
        $capacity = max(1, (int) $transaction->kuota_maksimal);

        return [
            'id' => (int) $transaction->id_produk,
            'title' => $transaction->course_name,
            'level' => $transaction->level,
            'format' => $transaction->metode_kelas,
            'duration' => $transaction->total_pertemuan.' Pertemuan · '.$transaction->durasi,
            'schedule' => $transaction->hari_kursus,
            'hours' => substr((string) $transaction->jam_mulai, 0, 5).' - '.substr((string) $transaction->jam_selesai, 0, 5),
            'quota' => max(0, $capacity - (int) $transaction->kuota_terisi),
            'capacity' => $capacity,
            'price' => (int) $transaction->harga_saat_transaksi,
            'category' => strtolower((string) $transaction->kategori),
            'accent' => 'blue',
        ];
    }
}
