<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instruktur;
use App\Models\JadwalKursus;
use App\Models\Log;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminBatchController extends Controller
{
    // Tampilkan jadwal batch
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = strtoupper(trim((string) $request->query('status', 'SEMUA')));
        $produkFilter = trim((string) $request->query('produk', ''));
        $editId = $request->query('edit');

        $query = JadwalKursus::query()
            ->with(['product', 'instruktur'])
            ->latest('id');

        if ($search !== '') {
            // Saring pencarian batch
            $query->where(function ($builder) use ($search) {
                $builder->where('nama_batch', 'like', "%{$search}%")
                    ->orWhere('hari_kursus', 'like', "%{$search}%")
                    ->orWhere('lokasi_kelas', 'like', "%{$search}%")
                    // Saring nama kursus
                    ->orWhereHas('product', function ($productQuery) use ($search) {
                        $productQuery->where('nama', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($statusFilter, ['BUKA', 'PENUH', 'TUTUP'], true)) {
            $query->where('status_jadwal', $statusFilter);
        }

        if ($produkFilter !== '' && ctype_digit($produkFilter)) {
            $query->where('id_produk', (int) $produkFilter);
        }

        $batches = $query->paginate(5)->withQueryString();
        $products = Product::orderBy('nama')->get(['id', 'nama']);
        $instructors = Instruktur::aktif()->orderBy('nama')->get(['id', 'nama']);

        $editingBatch = null;
        if ($editId !== null && ctype_digit((string) $editId)) {
            $editingBatch = JadwalKursus::find((int) $editId);
        }

        return view('pages.admin.batches.index', [
            'batches' => $batches,
            'products' => $products,
            'instructors' => $instructors,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'produkFilter' => $produkFilter,
            'totalBatch' => JadwalKursus::count(),
            'batchBuka' => JadwalKursus::where('status_jadwal', 'BUKA')->count(),
            'totalTerisi' => (int) JadwalKursus::sum('kuota_terisi'),
            'totalKuota' => (int) JadwalKursus::sum('kuota_maksimal'),
            'editingBatch' => $editingBatch,
        ]);
    }

    // Simpan batch baru
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBatch($request);
        $status = $this->resolveStatus(
            $validated['status_jadwal'],
            (int) $validated['kuota_terisi'],
            (int) $validated['kuota_maksimal']
        );

        $batch = JadwalKursus::create([
            'id_produk' => $validated['id_produk'],
            'id_instruktur' => $validated['id_instruktur'] ?: null,
            'nama_batch' => $validated['nama_batch'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'hari_kursus' => $validated['hari_kursus'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'lokasi_kelas' => $validated['lokasi_kelas'],
            'kuota_maksimal' => $validated['kuota_maksimal'],
            'kuota_terisi' => $validated['kuota_terisi'],
            'status_jadwal' => $status,
        ]);

        Log::record($request->user()?->id, "Menambah jadwal batch: {$batch->nama_batch}");

        return redirect()
            ->route('admin.batches.index')
            ->with('success', 'Jadwal batch baru berhasil ditambahkan.');
    }

    // Perbarui jadwal batch
    public function update(Request $request, JadwalKursus $batch): RedirectResponse
    {
        $validated = $this->validateBatch($request);
        $status = $this->resolveStatus(
            $validated['status_jadwal'],
            (int) $validated['kuota_terisi'],
            (int) $validated['kuota_maksimal']
        );

        $batch->update([
            'id_produk' => $validated['id_produk'],
            'id_instruktur' => $validated['id_instruktur'] ?: null,
            'nama_batch' => $validated['nama_batch'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'hari_kursus' => $validated['hari_kursus'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'lokasi_kelas' => $validated['lokasi_kelas'],
            'kuota_maksimal' => $validated['kuota_maksimal'],
            'kuota_terisi' => $validated['kuota_terisi'],
            'status_jadwal' => $status,
        ]);

        Log::record($request->user()?->id, "Memperbarui jadwal batch: {$batch->nama_batch}");

        return redirect()
            ->route('admin.batches.index', array_filter([
                'q' => $request->query('q'),
                'status' => $request->query('status'),
                'produk' => $request->query('produk'),
                'page' => $request->query('page'),
                // Hapus parameter kosong
            ], fn ($value) => $value !== null && $value !== ''))
            ->with('success', 'Perubahan jadwal batch berhasil disimpan.');
    }

    // Hapus jadwal batch
    public function destroy(Request $request, JadwalKursus $batch): RedirectResponse
    {
        $nama = $batch->nama_batch;
        $batch->delete();

        Log::record($request->user()?->id, "Menghapus jadwal batch: {$nama}");

        return redirect()
            ->route('admin.batches.index')
            ->with('success', 'Jadwal batch berhasil dihapus.');
    }

    // Validasi input batch
    private function validateBatch(Request $request): array
    {
        $request->merge([
            'kuota_terisi' => $request->input('kuota_terisi') === null || $request->input('kuota_terisi') === ''
                ? 0
                : $request->input('kuota_terisi'),
            'status_jadwal' => strtoupper((string) $request->input('status_jadwal', 'BUKA')),
        ]);

        return $request->validate([
            'id_produk' => ['required', 'exists:products,id'],
            'id_instruktur' => ['nullable', 'exists:instruktur,id'],
            'nama_batch' => ['required', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'hari_kursus' => ['required', 'string', 'max:150'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'lokasi_kelas' => ['required', 'string', 'max:255'],
            'kuota_maksimal' => ['required', 'integer', 'min:1', 'max:1000'],
            'kuota_terisi' => ['required', 'integer', 'min:0', 'lte:kuota_maksimal'],
            'status_jadwal' => ['required', Rule::in(['BUKA', 'PENUH', 'TUTUP'])],
        ], [
            'id_produk.required' => 'Kursus wajib dipilih.',
            'id_produk.exists' => 'Kursus tidak ditemukan.',
            'id_instruktur.exists' => 'Instruktur tidak ditemukan.',
            'nama_batch.required' => 'Nama batch wajib diisi.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'hari_kursus.required' => 'Hari kursus wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
            'lokasi_kelas.required' => 'Lokasi kelas wajib diisi.',
            'kuota_maksimal.required' => 'Kuota maksimal wajib diisi.',
            'kuota_maksimal.min' => 'Kuota maksimal minimal 1.',
            'kuota_terisi.lte' => 'Kuota terisi tidak boleh melebihi kuota maksimal.',
            'status_jadwal.in' => 'Status jadwal tidak valid.',
        ]);
    }

    // Tentukan status jadwal
    private function resolveStatus(string $status, int $terisi, int $maksimal): string
    {
        if ($status === 'BUKA' && $terisi >= $maksimal) {
            return 'PENUH';
        }

        return $status;
    }
}
