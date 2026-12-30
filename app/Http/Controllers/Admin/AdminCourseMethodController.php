<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseMethod;
use App\Models\Log;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminCourseMethodController extends Controller
{
    // Tampilkan metode kursus
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $query = CourseMethod::query()->latest('id');
        if ($search !== '') {
            $query->where('nama', 'like', "%{$search}%");
        }

        $editId = $request->query('edit');
        $editingMethod = is_numeric($editId) ? CourseMethod::find((int) $editId) : null;

        return view('pages.admin.course-masters.index', [
            'masterType' => 'Metode',
            'masterRecords' => $query->paginate(10)->withQueryString(),
            'search' => $search,
            'editingRecord' => $editingMethod,
            'indexRoute' => 'admin.methods.index',
            'storeRoute' => 'admin.methods.store',
            'updateRoute' => 'admin.methods.update',
            'destroyRoute' => 'admin.methods.destroy',
        ]);
    }

    // Simpan metode kursus
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMethod($request);
        $method = CourseMethod::create($validated);
        Log::record($request->user()?->id, "Menambah metode kursus: {$method->nama}");
        return redirect()->route('admin.methods.index')->with('success', 'Metode kursus berhasil ditambahkan.');
    }

    // Perbarui metode kursus
    public function update(Request $request, CourseMethod $method): RedirectResponse
    {
        $method->update($this->validateMethod($request, $method));
        Log::record($request->user()?->id, "Memperbarui metode kursus: {$method->nama}");
        return redirect()->route('admin.methods.index')->with('success', 'Metode kursus berhasil diperbarui.');
    }

    // Hapus metode kursus
    public function destroy(Request $request, CourseMethod $method): RedirectResponse
    {
        $nama = $method->nama;
        $method->delete();
        Log::record($request->user()?->id, "Menghapus metode kursus: {$nama}");
        return redirect()->route('admin.methods.index')->with('success', 'Metode kursus berhasil dihapus.');
    }

    // Validasi metode kursus
    private function validateMethod(Request $request, ?CourseMethod $method = null): array
    {
        $unique = Rule::unique('course_methods', 'nama');
        if ($method !== null) {
            $unique->ignore($method->getKey());
        }

        return $request->validate([
            'nama' => ['required', 'string', 'max:100', $unique],
            'status' => ['required', Rule::in(['aktif', 'nonaktif'])],
        ], [
            'nama.required' => 'Nama metode wajib diisi.',
            'nama.unique' => 'Nama metode sudah digunakan.',
            'status.required' => 'Status metode wajib dipilih.',
        ]);
    }
}
