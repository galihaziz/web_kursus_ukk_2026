@extends('layouts.admin')

@section('title', 'Jadwal Batch')

@section('content')
    @php
        $oldBatchId = old('_batch_id');
        $isEditing = $editingBatch !== null || ($oldBatchId !== null && $oldBatchId !== '');
        $activeFormId = $editingBatch?->id ?? ($oldBatchId ?: null);
        $formAction = $isEditing && $activeFormId
            ? route('admin.batches.update', $activeFormId)
            : route('admin.batches.store');

        $formProduk = old('id_produk', $editingBatch?->id_produk ?? '');
        $formInstruktur = old('id_instruktur', $editingBatch?->id_instruktur ?? '');
        $formNamaBatch = old('nama_batch', $editingBatch?->nama_batch ?? '');
        $formTanggalMulai = old('tanggal_mulai', $editingBatch?->tanggal_mulai?->format('Y-m-d') ?? '');
        $formTanggalSelesai = old('tanggal_selesai', $editingBatch?->tanggal_selesai?->format('Y-m-d') ?? '');
        $formHari = old('hari_kursus', $editingBatch?->hari_kursus ?? '');
        $formJamMulai = old('jam_mulai', $editingBatch ? substr((string) $editingBatch->jam_mulai, 0, 5) : '');
        $formJamSelesai = old('jam_selesai', $editingBatch ? substr((string) $editingBatch->jam_selesai, 0, 5) : '');
        $formLokasi = old('lokasi_kelas', $editingBatch?->lokasi_kelas ?? '');
        $formKuotaMax = old('kuota_maksimal', $editingBatch?->kuota_maksimal ?? 20);
        $formKuotaTerisi = old('kuota_terisi', $editingBatch?->kuota_terisi ?? 0);
        $formStatus = strtoupper((string) old('status_jadwal', $editingBatch?->status_jadwal ?? 'BUKA'));
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Jadwal Batch</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Atur batch kelas, tanggal, instruktur, lokasi, dan kuota peserta.</p>
        </div>
        <button
            type="button"
            class="inline-flex h-10 items-center justify-center rounded-md bg-[#365EF4] px-5 text-[13px] font-semibold !text-white shadow-sm transition hover:bg-[#2448D8]"
            data-batch-add-trigger
        >
            + Tambah Batch
        </button>
    </div>

    @if (session('success'))
        <div class="mt-5 rounded-lg border border-[#C6EBD5] bg-[#EDF9F2] px-4 py-3 text-[13px] font-medium text-[#1D7A46]" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-[#F5C6C6] bg-[#FEF2F2] px-4 py-3 text-[13px] text-[#B44141]" role="alert">
            <p class="m-0 font-semibold">Periksa kembali data batch yang dimasukkan:</p>
            <ul class="mt-1.5 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-3" aria-label="Ringkasan batch">
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Batch</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalBatch }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Semua jadwal terdaftar</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Batch Buka</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $batchBuka }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Siap menerima peserta</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Kuota Terisi</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalTerisi }} / {{ $totalKuota }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Akumulasi seluruh batch</p>
        </div>
    </section>

    <div class="mt-7 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
        <section class="min-w-0" aria-label="Daftar jadwal batch">
            <form method="GET" action="{{ route('admin.batches.index') }}" class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Daftar Batch</h2>

                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-[#9AA0AD]" aria-hidden="true">⌕</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari batch atau kursus..."
                            aria-label="Cari jadwal batch"
                            class="h-9 w-[200px] rounded-md border border-[#E1E4EB] bg-white pl-8 pr-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>

                    <select
                        name="produk"
                        aria-label="Filter kursus"
                        onchange="this.form.submit()"
                        class="h-9 max-w-[165px] rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] font-medium text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="">Kursus: Semua</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ (string) $produkFilter === (string) $product->id ? 'selected' : '' }}>{{ $product->nama }}</option>
                        @endforeach
                    </select>

                    <select
                        name="status"
                        aria-label="Filter status jadwal"
                        onchange="this.form.submit()"
                        class="h-9 rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] font-medium text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="SEMUA" {{ $statusFilter === 'SEMUA' ? 'selected' : '' }}>Status: Semua</option>
                        <option value="BUKA" {{ $statusFilter === 'BUKA' ? 'selected' : '' }}>Status: Buka</option>
                        <option value="PENUH" {{ $statusFilter === 'PENUH' ? 'selected' : '' }}>Status: Penuh</option>
                        <option value="TUTUP" {{ $statusFilter === 'TUTUP' ? 'selected' : '' }}>Status: Tutup</option>
                    </select>
                </div>
            </form>

            <div class="mt-4 overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-[#EFEFF1] text-[10px] font-semibold uppercase tracking-[0.06em] text-[#7D8494]">
                                <th class="px-5 py-3">Batch &amp; Kursus</th>
                                <th class="px-4 py-3">Jadwal</th>
                                <th class="px-4 py-3">Kuota</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECEEF2]">
                            @forelse ($batches as $batch)
                                @php
                                    $status = strtoupper((string) $batch->status_jadwal);
                                    $badgeClass = match ($status) {
                                        'BUKA' => 'bg-[#E7F6EC] text-[#1D7A46]',
                                        'PENUH' => 'bg-[#FFF3DC] text-[#A76B07]',
                                        default => 'bg-[#FDECEC] text-[#B44141]',
                                    };
                                    $percent = min(100, (int) round(($batch->kuota_terisi / max(1, $batch->kuota_maksimal)) * 100));
                                    $jamMulai = substr((string) $batch->jam_mulai, 0, 5);
                                    $jamSelesai = substr((string) $batch->jam_selesai, 0, 5);
                                @endphp
                                <tr class="transition hover:bg-[#FAFBFE]">
                                    <td class="px-5 py-4">
                                        <p class="m-0 text-[13px] font-bold text-[#1D2232]">{{ $batch->nama_batch }}</p>
                                        <p class="mt-0.5 text-[11px] text-[#365EF4]">{{ $batch->product?->nama ?? '-' }}</p>
                                        <p class="mt-0.5 text-[10px] text-[#8B91A0]">{{ $batch->instruktur?->nama ?? 'Belum ditentukan' }} · {{ $batch->lokasi_kelas }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="m-0 text-[12px] font-semibold text-[#1D2232]">{{ $batch->tanggal_mulai?->format('d M Y') }} - {{ $batch->tanggal_selesai?->format('d M Y') }}</p>
                                        <p class="mt-0.5 text-[11px] text-[#626A7A]">{{ $batch->hari_kursus }}</p>
                                        <p class="mt-0.5 text-[10px] text-[#8B91A0]">{{ $jamMulai }} - {{ $jamSelesai }} WIB</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <p class="m-0 text-[12px] font-bold text-[#1D2232] tabular-nums">{{ $batch->kuota_terisi }} / {{ $batch->kuota_maksimal }}</p>
                                        <div class="mt-1.5 h-1.5 w-24 overflow-hidden rounded-full bg-[#E8E9ED]">
                                            <div class="h-full rounded-full {{ $status === 'BUKA' ? 'bg-[#365EF4]' : 'bg-[#9DA2AD]' }}" style="width: {{ $percent }}%"></div>
                                        </div>
                                        <p class="mt-1 text-[10px] text-[#8B91A0]">Sisa {{ $batch->sisaKuota() }} kursi</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span class="inline-flex items-center rounded-md px-2.5 py-1 text-[11px] font-semibold {{ $badgeClass }}">{{ $status }}</span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-3 text-[12px] font-semibold">
                                            <a
                                                href="{{ route('admin.batches.index', array_filter(['q' => $search, 'status' => $statusFilter, 'produk' => $produkFilter, 'page' => $batches->currentPage(), 'edit' => $batch->id])) }}"
                                                class="!text-[#365EF4] hover:underline"
                                                data-batch-edit
                                                data-id="{{ $batch->id }}"
                                                data-action="{{ route('admin.batches.update', $batch->id) }}"
                                                data-produk="{{ $batch->id_produk }}"
                                                data-instruktur="{{ $batch->id_instruktur ?? '' }}"
                                                data-nama-batch="{{ $batch->nama_batch }}"
                                                data-tanggal-mulai="{{ $batch->tanggal_mulai?->format('Y-m-d') }}"
                                                data-tanggal-selesai="{{ $batch->tanggal_selesai?->format('Y-m-d') }}"
                                                data-hari="{{ $batch->hari_kursus }}"
                                                data-jam-mulai="{{ $jamMulai }}"
                                                data-jam-selesai="{{ $jamSelesai }}"
                                                data-lokasi="{{ $batch->lokasi_kelas }}"
                                                data-kuota-max="{{ $batch->kuota_maksimal }}"
                                                data-kuota-terisi="{{ $batch->kuota_terisi }}"
                                                data-status="{{ $status }}"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.batches.destroy', $batch->id) }}"
                                                class="inline"
                                                onsubmit="return confirm('Hapus jadwal batch {{ addslashes($batch->nama_batch) }}?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="border-0 bg-transparent p-0 text-[12px] font-semibold text-[#B44141] hover:underline">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center">
                                        <p class="m-0 text-[14px] font-semibold text-[#1D2232]">Belum ada jadwal batch</p>
                                        <p class="mt-1 text-[12px] text-[#8B91A0]">Tambahkan jadwal batch baru melalui form di samping kanan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#ECEEF2] bg-[#FBFBFD] px-5 py-3 text-[11px] text-[#7D8494]">
                    <p class="m-0">
                        Menampilkan {{ $batches->firstItem() ?? 0 }}–{{ $batches->lastItem() ?? 0 }} dari {{ $batches->total() }} batch
                    </p>

                    @if ($batches->hasPages())
                        <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
                            @if ($batches->onFirstPage())
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">‹</span>
                            @else
                                <a href="{{ $batches->previousPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">‹</a>
                            @endif

                            @foreach ($batches->getUrlRange(1, $batches->lastPage()) as $page => $url)
                                @if ($page === $batches->currentPage())
                                    <span class="inline-flex h-6 min-w-6 items-center justify-center rounded bg-[#EEF1FF] px-1.5 font-semibold text-[#365EF4]">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex h-6 min-w-6 items-center justify-center rounded px-1.5 !text-[#4B5563] hover:bg-[#ECEEF2]">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($batches->hasMorePages())
                                <a href="{{ $batches->nextPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">›</a>
                            @else
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">›</span>
                            @endif
                        </nav>
                    @endif
                </div>
            </div>
        </section>

        <aside class="rounded-lg border border-[#E8EAF0] bg-white p-6 xl:sticky xl:top-[90px]" aria-label="Form Jadwal Batch">
            <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Form Batch</h2>
            <p class="mt-1 text-[12px] text-[#7D8494]">Tambah atau ubah jadwal pelaksanaan kursus.</p>

            <p
                class="mt-3 rounded-md bg-[#EEF1FF] px-3 py-1.5 text-[11px] font-semibold text-[#365EF4] {{ $isEditing ? '' : 'hidden' }}"
                data-batch-form-mode
            >
                @if ($isEditing)
                    Mode Edit: {{ $formNamaBatch ?: 'Batch #' . $activeFormId }}
                @endif
            </p>

            <form
                method="POST"
                action="{{ $formAction }}"
                class="mt-4 space-y-3"
                data-batch-form
                data-store-action="{{ route('admin.batches.store') }}"
            >
                @csrf
                <input type="hidden" name="_method" value="{{ $isEditing ? 'PUT' : 'POST' }}" data-batch-form-method>
                <input type="hidden" name="_batch_id" value="{{ $isEditing ? $activeFormId : '' }}" data-batch-form-id>

                <div>
                    <label for="batch-produk" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Kursus</label>
                    <select
                        id="batch-produk"
                        name="id_produk"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="">Pilih kursus</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}" {{ (string) $formProduk === (string) $product->id ? 'selected' : '' }}>{{ $product->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="batch-instruktur" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Instruktur (Opsional)</label>
                    <select
                        id="batch-instruktur"
                        name="id_instruktur"
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="">Belum ditentukan</option>
                        @foreach ($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ (string) $formInstruktur === (string) $instructor->id ? 'selected' : '' }}>{{ $instructor->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="batch-nama" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Nama Batch</label>
                    <input
                        id="batch-nama"
                        name="nama_batch"
                        type="text"
                        value="{{ $formNamaBatch }}"
                        placeholder="Contoh: Batch 01 • Pagi"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="batch-tgl-mulai" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Mulai</label>
                        <input
                            id="batch-tgl-mulai"
                            name="tanggal_mulai"
                            type="date"
                            value="{{ $formTanggalMulai }}"
                            required
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                    <div>
                        <label for="batch-tgl-selesai" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Selesai</label>
                        <input
                            id="batch-tgl-selesai"
                            name="tanggal_selesai"
                            type="date"
                            value="{{ $formTanggalSelesai }}"
                            required
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                </div>

                <div>
                    <label for="batch-hari" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Hari Kursus</label>
                    <input
                        id="batch-hari"
                        name="hari_kursus"
                        type="text"
                        value="{{ $formHari }}"
                        placeholder="Contoh: Senin, Rabu, Jumat"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="batch-jam-mulai" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Jam Mulai</label>
                        <input
                            id="batch-jam-mulai"
                            name="jam_mulai"
                            type="time"
                            value="{{ $formJamMulai }}"
                            required
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                    <div>
                        <label for="batch-jam-selesai" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Jam Selesai</label>
                        <input
                            id="batch-jam-selesai"
                            name="jam_selesai"
                            type="time"
                            value="{{ $formJamSelesai }}"
                            required
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                </div>

                <div>
                    <label for="batch-lokasi" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Lokasi / Tautan Kelas</label>
                    <input
                        id="batch-lokasi"
                        name="lokasi_kelas"
                        type="text"
                        value="{{ $formLokasi }}"
                        placeholder="Contoh: Lab Komputer Lt. 2 / Zoom"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label for="batch-kuota-max" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Kuota Maks</label>
                        <input
                            id="batch-kuota-max"
                            name="kuota_maksimal"
                            type="number"
                            min="1"
                            max="1000"
                            value="{{ $formKuotaMax }}"
                            required
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                    <div>
                        <label for="batch-kuota-terisi" class="mb-1 block text-[12px] font-semibold text-[#343A49]">Terisi</label>
                        <input
                            id="batch-kuota-terisi"
                            name="kuota_terisi"
                            type="number"
                            min="0"
                            value="{{ $formKuotaTerisi }}"
                            class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                </div>

                <div>
                    <p class="mb-1.5 text-[12px] font-semibold text-[#343A49]">Status Jadwal</p>
                    <input type="hidden" name="status_jadwal" value="{{ $formStatus }}" data-batch-status-input>
                    <div class="flex items-center gap-2" role="group" aria-label="Status jadwal">
                        <button
                            type="button"
                            data-batch-status-btn="BUKA"
                            class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition {{ $formStatus === 'BUKA' ? 'bg-[#E7F6EC] text-[#1D7A46] ring-1 ring-[#1D7A46]/30' : 'bg-[#F3F4F6] text-[#6B7280]' }}"
                        >
                            BUKA
                        </button>
                        <button
                            type="button"
                            data-batch-status-btn="PENUH"
                            class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition {{ $formStatus === 'PENUH' ? 'bg-[#FFF3DC] text-[#A76B07] ring-1 ring-[#A76B07]/30' : 'bg-[#F3F4F6] text-[#6B7280]' }}"
                        >
                            PENUH
                        </button>
                        <button
                            type="button"
                            data-batch-status-btn="TUTUP"
                            class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition {{ $formStatus === 'TUTUP' ? 'bg-[#FDECEC] text-[#B44141] ring-1 ring-[#B44141]/30' : 'bg-[#F3F4F6] text-[#6B7280]' }}"
                        >
                            TUTUP
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 pt-2">
                    <button
                        type="submit"
                        class="inline-flex h-10 flex-1 items-center justify-center rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white transition hover:bg-[#2448D8]"
                    >
                        Simpan Batch
                    </button>
                    <button
                        type="button"
                        data-batch-reset
                        class="inline-flex h-10 items-center justify-center rounded-md bg-[#EFEFF1] px-4 text-[12px] font-semibold text-[#343A49] transition hover:bg-[#E2E4E9]"
                    >
                        Reset
                    </button>
                </div>

                <p class="m-0 pt-1 text-[10px] text-[#8B91A0]">Status otomatis menjadi PENUH jika kuota terisi mencapai maksimal.</p>
            </form>
        </aside>
    </div>
@endsection
