<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseLevel;
use App\Models\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCourseLevelController extends Controller
{
    // Tampilkan tingkat kursus
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = CourseLevel::query()->latest('id');
        if ($search !== '') {
            $query->where('nama', 'like', "%{$search}%");
        }

        $editId = $request->query('edit');
        $editingLevel = is_numeric($editId) ? CourseLevel::find((int) $editId) : null;

        return view('pages.admin.course-masters.index', [
            'masterType' => 'Tingkat',
            'masterRecords' => $query->paginate(10)->withQueryString(),
            'search' => $search,
            'editingRecord' => $editingLevel,
            'indexRoute' => 'admin.levels.index',
            'storeRoute' => 'admin.levels.store',
            'updateRoute' => 'admin.levels.update',
            'destroyRoute' => 'admin.levels.destroy',
        ]);
    }

    // Simpan tingkat kursus
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLevel($request);
        $level = CourseLevel::create($validated);
        Log::record($request->user()?->id, "Menambah tingkat kursus: {$level->nama}");
        return redirect()->route('admin.levels.index')->with('success', 'Tingkat kursus berhasil ditambahkan.');
    }

    // Perbarui tingkat kursus
    public function update(Request $request, CourseLevel $level): RedirectResponse
    {
        $level->update($this->validateLevel($request, $level));
        Log::record($request->user()?->id, "Memperbarui tingkat kursus: {$level->nama}");
        return redirect()->route('admin.levels.index')->with('success', 'Tingkat kursus berhasil diperbarui.');
    }

    // Hapus tingkat kursus
    public function destroy(Request $request, CourseLevel $level): RedirectResponse
    {
        $nama = $level->nama;
        $level->delete();
        Log::record($request->user()?->id, "Menghapus tingkat kursus: {$nama}");
        return redirect()->route('admin.levels.index')->with('success', 'Tingkat kursus berhasil dihapus.');
    }

    // Validasi tingkat kursus
    private function validateLevel(Request $request, ?CourseLevel $level = null): array
    {
        $unique = Rule::unique('course_levels', 'nama');
        if ($level !== null) {
            $unique->ignore($level->getKey());
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', $unique],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'nama.required' => 'Nama tingkat wajib diisi.',
            'nama.unique' => 'Nama tingkat sudah digunakan.',
            'status.required' => 'Status tingkat wajib dipilih.',
        ]);
    }
}
