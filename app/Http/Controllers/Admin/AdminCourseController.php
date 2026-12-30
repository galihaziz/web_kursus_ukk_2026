<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use App\Models\CourseLevel;
use App\Models\CourseMethod;
use App\Models\JadwalKursus;
use App\Models\Log;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCourseController extends Controller
{
    // Tampilkan kelola kursus
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtolower(trim((string) $request->query('status', 'semua')));
        $levelFilter = strtolower(trim((string) $request->query('level', 'semua')));
        $formatFilter = strtolower(trim((string) $request->query('format', 'semua')));
        $editId = $request->query('edit');

        $query = Product::query()
            ->withCount('jadwalKursus')
            ->latest('id');

        if ($search !== '') {
            // Filter pencarian kursus
            $query->where(function ($builder) use ($search) {
                $builder->where('nama', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        if (in_array($statusFilter, ['aktif', 'nonaktif'], true)) {
            $query->where('status', $statusFilter);
        }

        if (in_array($levelFilter, array_map('strtolower', CourseLevel::activeNames()), true)) {
            $query->where(function ($builder) use ($levelFilter) {
                $builder->whereRaw('LOWER(level) = ?', [$levelFilter]);
                if ($levelFilter === 'dasar') {
                    $builder->orWhereRaw('LOWER(level) = ?', ['pemula']);
                }
            });
        }

        if (in_array($formatFilter, array_map('strtolower', CourseMethod::activeNames()), true)) {
            $query->whereRaw('LOWER(metode_kelas) = ?', [$formatFilter]);
        }

        $courses = $query->paginate(4)->withQueryString();

        $totalKursus = Product::count();
        $kursusAktif = Product::where('status', 'aktif')->count();
        $totalBatch = Schema::hasTable('jadwal_kursus') ? JadwalKursus::count() : 0;
        $categories = CourseCategory::activeNames();
        $levels = CourseLevel::activeNames();
        $classFormats = CourseMethod::activeNames();

        $editingCourse = null;
        if ($editId !== null && ctype_digit((string) $editId)) {
            $editingCourse = Product::find((int) $editId);
        }

        return view('pages.admin.courses.index', [
            'courses' => $courses,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'levelFilter' => $levelFilter,
            'formatFilter' => $formatFilter,
            'totalKursus' => $totalKursus,
            'kursusAktif' => $kursusAktif,
            'totalBatch' => $totalBatch,
            'categories' => $categories,
            'levels' => $levels,
            'classFormats' => $classFormats,
            'editingCourse' => $editingCourse,
        ]);
    }

    // Simpan kursus baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCourse($request);

        $course = Product::create([
            'id_user' => $request->user()->id,
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'level' => $validated['level'],
            'metode_kelas' => $validated['metode_kelas'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
            'total_pertemuan' => $this->extractTotalMeetings($validated['durasi'], $validated['total_pertemuan'] ?? null),
        ]);

        Log::record($request->user()?->id, "Menambah kursus: {$course->nama}");

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kursus baru berhasil ditambahkan.');
    }

    // Perbarui data kursus
    public function update(Request $request, Product $course): RedirectResponse
    {
        $validated = $this->validateCourse($request);

        $course->update([
            'nama' => $validated['nama'],
            'kategori' => $validated['kategori'],
            'harga' => $validated['harga'],
            'durasi' => $validated['durasi'],
            'level' => $validated['level'],
            'metode_kelas' => $validated['metode_kelas'],
            'deskripsi' => $validated['deskripsi'] ?? null,
            'status' => $validated['status'],
            'total_pertemuan' => $this->extractTotalMeetings(
                $validated['durasi'],
                $validated['total_pertemuan'] ?? $course->total_pertemuan
            ),
        ]);

        Log::record($request->user()?->id, "Memperbarui kursus: {$course->nama}");

        return redirect()
            ->route('admin.courses.index', array_filter([
                'q' => $request->query('q'),
                'status' => $request->query('status'),
                'level' => $request->query('level'),
                'format' => $request->query('format'),
                'page' => $request->query('page'),
            // Hapus parameter kosong
            ], fn ($value) => $value !== null && $value !== ''))
            ->with('success', 'Perubahan data kursus berhasil disimpan.');
    }

    // Hapus data kursus
    public function destroy(Request $request, Product $course): RedirectResponse
    {
        $nama = $course->nama;
        $course->delete();

        Log::record($request->user()?->id, "Menghapus kursus: {$nama}");

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kursus berhasil dihapus.');
    }

    // Validasi input kursus
    private function validateCourse(Request $request): array
    {
        $normalizedPrice = preg_replace('/[^\d]/', '', (string) $request->input('harga', ''));
        $request->merge([
            'harga' => $normalizedPrice === '' ? null : $normalizedPrice,
        ]);

        return $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', Rule::in(CourseCategory::activeNames())],
            'harga' => ['required', 'numeric', 'min:0'],
            'durasi' => ['required', 'string', 'max:100'],
            'level' => ['required', Rule::in(CourseLevel::activeNames())],
            'metode_kelas' => ['required', Rule::in(CourseMethod::activeNames())],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
            'total_pertemuan' => ['nullable', 'integer', 'min:1', 'max:500'],
        ], [
            'nama.required' => 'Nama kursus wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
            'harga.required' => 'Harga kursus wajib diisi.',
            'harga.numeric' => 'Harga kursus harus berupa angka.',
            'durasi.required' => 'Durasi kursus wajib diisi.',
            'level.required' => 'Tingkat kursus wajib dipilih.',
            'level.in' => 'Tingkat kursus yang dipilih tidak valid.',
            'metode_kelas.required' => 'Metode kelas wajib dipilih.',
            'metode_kelas.in' => 'Metode kelas yang dipilih tidak valid.',
            'status.required' => 'Status kursus wajib dipilih.',
            'status.in' => 'Status kursus harus aktif atau nonaktif.',
        ]);
    }

    // Ambil jumlah pertemuan
    private function extractTotalMeetings(string $durasi, ?int $fallback): int
    {
        if (preg_match('/\d+/', $durasi, $matches) === 1) {
            $parsed = (int) $matches[0];
            if ($parsed >= 1 && $parsed <= 500) {
                return $parsed;
            }
        }

        return $fallback !== null && $fallback >= 1 ? $fallback : 1;
    }
}
