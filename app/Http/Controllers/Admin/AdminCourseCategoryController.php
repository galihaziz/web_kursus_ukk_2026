<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseCategory;
use App\Models\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCourseCategoryController extends Controller
{
    // Tampilkan kategori kursus
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = CourseCategory::query()->latest('id');

        if ($search !== '') {
            $query->where('nama', 'like', "%{$search}%");
        }

        $editId = $request->query('edit');
        $editingCategory = is_numeric($editId) ? CourseCategory::find((int) $editId) : null;

        return view('pages.admin.course-masters.index', [
            'masterType' => 'Kategori',
            'masterRecords' => $query->paginate(10)->withQueryString(),
            'search' => $search,
            'editingRecord' => $editingCategory,
            'indexRoute' => 'admin.categories.index',
            'storeRoute' => 'admin.categories.store',
            'updateRoute' => 'admin.categories.update',
            'destroyRoute' => 'admin.categories.destroy',
        ]);
    }

    // Simpan kategori kursus
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);
        $category = CourseCategory::create($validated);
        Log::record($request->user()?->id, "Menambah kategori kursus: {$category->nama}");

        return redirect()->route('admin.categories.index')->with('success', 'Kategori kursus berhasil ditambahkan.');
    }

    // Perbarui kategori kursus
    public function update(Request $request, CourseCategory $category): RedirectResponse
    {
        $category->update($this->validateCategory($request, $category));
        Log::record($request->user()?->id, "Memperbarui kategori kursus: {$category->nama}");

        return redirect()->route('admin.categories.index')->with('success', 'Kategori kursus berhasil diperbarui.');
    }

    // Hapus kategori kursus
    public function destroy(Request $request, CourseCategory $category): RedirectResponse
    {
        if ($category->nama !== '') {
            $nama = $category->nama;
            $category->delete();
            Log::record($request->user()?->id, "Menghapus kategori kursus: {$nama}");
        }

        return redirect()->route('admin.categories.index')->with('success', 'Kategori kursus berhasil dihapus.');
    }

    // Validasi kategori kursus
    private function validateCategory(Request $request, ?CourseCategory $category = null): array
    {
        $unique = Rule::unique('course_categories', 'nama');
        if ($category !== null) {
            $unique->ignore($category->getKey());
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', $unique],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'status.required' => 'Status kategori wajib dipilih.',
        ]);
    }
}
