@extends('layouts.admin')

@section('title', 'Kelola Kursus')

@section('content')
    @php
        $oldCourseId = old('_course_id');
        $isEditing = $editingCourse !== null || ($oldCourseId !== null && $oldCourseId !== '');
        $activeFormId = $editingCourse?->id ?? ($oldCourseId ?: null);
        $formAction = $isEditing && $activeFormId
            ? route('admin.courses.update', $activeFormId)
            : route('admin.courses.store');

        $formNama = old('nama', $editingCourse?->nama ?? '');
        $formKategori = old('kategori', $editingCourse?->kategori ?? '');
        $formHarga = old('harga', $editingCourse ? (int) $editingCourse->harga : '');
        $formDurasi = old('durasi', $editingCourse?->durasi ?? '');
        $storedLevel = strtolower((string) ($editingCourse?->level ?? 'Dasar')) === 'pemula'
            ? 'Dasar'
            : ($editingCourse?->level ?? 'Dasar');
        $formLevel = old('level', $storedLevel);
        $formClassFormat = old('metode_kelas', $editingCourse?->metode_kelas ?? 'Online');
        $formDeskripsi = old('deskripsi', $editingCourse?->deskripsi ?? '');
        $formStatus = old('status', $editingCourse?->status ?? 'aktif');
        $filterQuery = [
            'q' => $search !== '' ? $search : null,
            'status' => $statusFilter !== 'semua' ? $statusFilter : null,
            'level' => $levelFilter !== 'semua' ? $levelFilter : null,
            'format' => $formatFilter !== 'semua' ? $formatFilter : null,
        ];
    @endphp

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Kelola Kursus</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Tambah, ubah, dan hapus data kursus yang tersedia.</p>
        </div>
        <button
            type="button"
            class="inline-flex h-10 items-center justify-center rounded-md bg-[#365EF4] px-5 text-[13px] font-semibold !text-white shadow-sm transition hover:bg-[#2448D8]"
            data-course-add-trigger
        >
            + Tambah Kursus
        </button>
    </div>

    @if (session('success'))
        <div class="mt-5 flex items-center justify-between gap-3 rounded-lg border border-[#C6EBD5] bg-[#EDF9F2] px-4 py-3 text-[13px] font-medium text-[#1D7A46]" role="status">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mt-5 rounded-lg border border-[#F5C6C6] bg-[#FEF2F2] px-4 py-3 text-[13px] text-[#B44141]" role="alert">
            <p class="m-0 font-semibold">Periksa kembali data yang dimasukkan:</p>
            <ul class="mt-1.5 list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-3" aria-label="Ringkasan kursus">
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Kursus</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalKursus }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Semua kursus terdaftar</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Kursus Aktif</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $kursusAktif }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Siap ditampilkan</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Batch</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalBatch }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Batch tersedia</p>
        </div>
    </section>

    <div class="mt-7 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_310px]">
        <section class="min-w-0" aria-label="Daftar kursus">
            <form method="GET" action="{{ route('admin.courses.index') }}" class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Daftar Kursus</h2>

                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-[#9AA0AD]" aria-hidden="true">⌕</span>
                        <input
                            type="search"
                            name="q"
                            value="{{ $search }}"
                            placeholder="Cari nama kursus..."
                            aria-label="Cari nama kursus"
                            class="h-9 w-[210px] rounded-md border border-[#E1E4EB] bg-white pl-8 pr-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                        >
                    </div>
                    <input type="hidden" name="level" value="{{ $levelFilter }}">
                    <input type="hidden" name="format" value="{{ $formatFilter }}">

                    <select
                        name="status"
                        aria-label="Filter status kursus"
                        onchange="this.form.submit()"
                        class="h-9 rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] font-medium text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="semua" {{ $statusFilter === 'semua' ? 'selected' : '' }}>Status: Semua</option>
                        <option value="aktif" {{ $statusFilter === 'aktif' ? 'selected' : '' }}>Status: Aktif</option>
                        <option value="nonaktif" {{ $statusFilter === 'nonaktif' ? 'selected' : '' }}>Status: Nonaktif</option>
                    </select>
                </div>
            </form>

            <div class="filter-list mt-4" role="group" aria-label="Filter tingkat dan metode kursus">
                <a
                    href="{{ route('admin.courses.index', array_filter(array_merge($filterQuery, ['level' => null, 'format' => null]), fn ($value) => $value !== null && $value !== '')) }}"
                    class="filter-chip inline-flex items-center justify-center no-underline {{ $levelFilter === 'semua' ? 'is-selected' : '' }}"
                    aria-current="{{ $levelFilter === 'semua' ? 'true' : 'false' }}"
                >Semua</a>
                @foreach ($levels as $level)
                    @php $levelValue = strtolower($level); @endphp
                    <a
                        href="{{ route('admin.courses.index', array_filter(array_merge($filterQuery, ['level' => $levelValue]), fn ($value) => $value !== null && $value !== '')) }}"
                        class="filter-chip inline-flex items-center justify-center no-underline {{ $levelFilter === $levelValue ? 'is-selected' : '' }}"
                        aria-current="{{ $levelFilter === $levelValue ? 'true' : 'false' }}"
                    >{{ $level }}</a>
                @endforeach
                <span class="filter-divider"></span>
                @foreach ($classFormats as $classFormat)
                    @php $formatValue = strtolower($classFormat); @endphp
                    <a
                        href="{{ route('admin.courses.index', array_filter(array_merge($filterQuery, ['format' => $formatValue]), fn ($value) => $value !== null && $value !== '')) }}"
                        class="filter-chip inline-flex items-center justify-center no-underline {{ $formatFilter === $formatValue ? 'is-selected' : '' }}"
                        aria-current="{{ $formatFilter === $formatValue ? 'true' : 'false' }}"
                    >{{ $classFormat }}</a>
                @endforeach
            </div>

            <div class="mt-4 overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="bg-[#EFEFF1] text-[10px] font-semibold uppercase tracking-[0.06em] text-[#7D8494]">
                                <th class="px-5 py-3">Kursus</th>
                                <th class="px-4 py-3">Harga</th>
                                <th class="px-4 py-3">Batch</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-5 py-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#ECEEF2]">
                            @forelse ($courses as $course)
                                @php
                                    $isActive = strtolower((string) ($course->status ?? 'aktif')) === 'aktif';
                                @endphp
                                <tr class="transition hover:bg-[#FAFBFE]">
                                    <td class="px-5 py-4">
                                        <p class="m-0 text-[13px] font-bold text-[#1D2232]">{{ $course->nama }}</p>
                                        <p class="mt-0.5 text-[11px] text-[#8B91A0]">{{ $course->kategori ?: 'Umum' }} · {{ strtolower((string) $course->level) === 'pemula' ? 'Dasar' : $course->level }} · {{ $course->metode_kelas }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-[13px] font-bold text-[#1D2232] tabular-nums">
                                        Rp {{ number_format((float) $course->harga, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-[12px] text-[#626A7A]">
                                        {{ $course->jadwal_kursus_count }} batch
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4">
                                        @if ($isActive)
                                            <span class="inline-flex items-center rounded-md bg-[#E7F6EC] px-2.5 py-1 text-[11px] font-semibold text-[#1D7A46]">Aktif</span>
                                        @else
                                            <span class="inline-flex items-center rounded-md bg-[#FDECEC] px-2.5 py-1 text-[11px] font-semibold text-[#B44141]">Nonaktif</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-3 text-[12px] font-semibold">
                                            <a
                                                href="{{ route('admin.courses.index', array_filter(array_merge($filterQuery, ['page' => $courses->currentPage(), 'edit' => $course->id]), fn ($value) => $value !== null && $value !== '')) }}"
                                                class="!text-[#365EF4] hover:underline"
                                                data-course-edit
                                                data-id="{{ $course->id }}"
                                                data-action="{{ route('admin.courses.update', $course->id) }}"
                                                data-nama="{{ $course->nama }}"
                                                data-kategori="{{ $course->kategori }}"
                                                data-harga="{{ (int) $course->harga }}"
                                                data-durasi="{{ $course->durasi }}"
                                                data-level="{{ strtolower((string) $course->level) === 'pemula' ? 'Dasar' : $course->level }}"
                                                data-format="{{ $course->metode_kelas }}"
                                                data-deskripsi="{{ $course->deskripsi }}"
                                                data-status="{{ strtolower((string) ($course->status ?? 'aktif')) }}"
                                            >
                                                Edit
                                            </a>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.courses.destroy', $course->id) }}"
                                                class="inline"
                                                onsubmit="return confirm('Hapus kursus {{ addslashes($course->nama) }}?');"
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
                                        <p class="m-0 text-[14px] font-semibold text-[#1D2232]">Belum ada data kursus</p>
                                        <p class="mt-1 text-[12px] text-[#8B91A0]">Tambahkan kursus baru melalui form di samping kanan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#ECEEF2] bg-[#FBFBFD] px-5 py-3 text-[11px] text-[#7D8494]">
                    <p class="m-0">
                        Menampilkan {{ $courses->firstItem() ?? 0 }}–{{ $courses->lastItem() ?? 0 }} dari {{ $courses->total() }} kursus
                    </p>

                    @if ($courses->hasPages())
                        <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
                            @if ($courses->onFirstPage())
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">‹</span>
                            @else
                                <a href="{{ $courses->previousPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">‹</a>
                            @endif

                            @foreach ($courses->getUrlRange(1, $courses->lastPage()) as $page => $url)
                                @if ($page === $courses->currentPage())
                                    <span class="inline-flex h-6 min-w-6 items-center justify-center rounded bg-[#EEF1FF] px-1.5 font-semibold text-[#365EF4]">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}" class="inline-flex h-6 min-w-6 items-center justify-center rounded px-1.5 !text-[#4B5563] hover:bg-[#ECEEF2]">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if ($courses->hasMorePages())
                                <a href="{{ $courses->nextPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">›</a>
                            @else
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">›</span>
                            @endif
                        </nav>
                    @endif
                </div>
            </div>
        </section>

        <aside class="rounded-lg border border-[#E8EAF0] bg-white p-6 xl:sticky xl:top-[90px]" aria-label="Form Kursus">
            <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Form Kursus</h2>
            <p class="mt-1 text-[12px] text-[#7D8494]">Tambah atau edit informasi kursus.</p>

            <p
                class="mt-3 rounded-md bg-[#EEF1FF] px-3 py-1.5 text-[11px] font-semibold text-[#365EF4] {{ $isEditing ? '' : 'hidden' }}"
                data-course-form-mode
            >
                @if ($isEditing)
                    Mode Edit: {{ $formNama ?: 'Kursus #' . $activeFormId }}
                @endif
            </p>

            <form
                method="POST"
                action="{{ $formAction }}"
                class="mt-4 space-y-3.5"
                data-course-form
                data-store-action="{{ route('admin.courses.store') }}"
            >
                @csrf
                <input type="hidden" name="_method" value="{{ $isEditing ? 'PUT' : 'POST' }}" data-course-form-method>
                <input type="hidden" name="_course_id" value="{{ $isEditing ? $activeFormId : '' }}" data-course-form-id>

                <div>
                    <label for="course-nama" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Nama Kursus</label>
                    <input
                        id="course-nama"
                        name="nama"
                        type="text"
                        value="{{ $formNama }}"
                        placeholder="Contoh: Fullstack Laravel 12"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div>
                    <label for="course-kategori" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Kategori</label>
                    <select
                        id="course-kategori"
                        name="kategori"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category }}" {{ $formKategori === $category ? 'selected' : '' }}>{{ $category }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="course-level" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Tingkat</label>
                    <select
                        id="course-level"
                        name="level"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        @foreach ($levels as $level)
                            <option value="{{ $level }}" {{ $formLevel === $level ? 'selected' : '' }}>{{ $level }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="course-format" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Metode Kelas</label>
                    <select
                        id="course-format"
                        name="metode_kelas"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                        @foreach ($classFormats as $classFormat)
                            <option value="{{ $classFormat }}" {{ $formClassFormat === $classFormat ? 'selected' : '' }}>{{ $classFormat }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="course-harga" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Harga Kursus</label>
                    <input
                        id="course-harga"
                        name="harga"
                        type="number"
                        min="0"
                        step="1"
                        value="{{ $formHarga }}"
                        placeholder="Rp 0"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div>
                    <label for="course-durasi" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Durasi</label>
                    <input
                        id="course-durasi"
                        name="durasi"
                        type="text"
                        value="{{ $formDurasi }}"
                        placeholder="Contoh: 8 pertemuan"
                        required
                        class="h-10 w-full rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <div>
                    <label for="course-deskripsi" class="mb-1.5 block text-[12px] font-semibold text-[#343A49]">Deskripsi</label>
                    <textarea
                        id="course-deskripsi"
                        name="deskripsi"
                        rows="2"
                        placeholder="Tulis deskripsi kursus..."
                        class="w-full resize-y rounded-md border border-[#E1E4EB] bg-white px-3 py-2.5 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >{{ $formDeskripsi }}</textarea>
                </div>

                <div>
                    <p class="mb-2 text-[12px] font-semibold text-[#343A49]">Status Kursus</p>
                    <input type="hidden" name="status" value="{{ $formStatus }}" data-course-status-input>
                    <div class="flex items-center gap-2" role="group" aria-label="Status kursus">
                        <button
                            type="button"
                            data-course-status-btn="aktif"
                            class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition {{ $formStatus === 'aktif' ? 'bg-[#E7F6EC] text-[#1D7A46] ring-1 ring-[#1D7A46]/30' : 'bg-[#F3F4F6] text-[#6B7280]' }}"
                        >
                            Aktif
                        </button>
                        <button
                            type="button"
                            data-course-status-btn="nonaktif"
                            class="rounded-md px-3 py-1.5 text-[11px] font-semibold transition {{ $formStatus === 'nonaktif' ? 'bg-[#FDECEC] text-[#B44141] ring-1 ring-[#B44141]/30' : 'bg-[#F3F4F6] text-[#6B7280]' }}"
                        >
                            Nonaktif
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 pt-2">
                    <button
                        type="submit"
                        class="inline-flex h-10 flex-1 items-center justify-center rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white transition hover:bg-[#2448D8]"
                    >
                        Simpan Kursus
                    </button>
                    <button
                        type="button"
                        data-course-reset
                        class="inline-flex h-10 items-center justify-center rounded-md bg-[#EFEFF1] px-4 text-[12px] font-semibold text-[#343A49] transition hover:bg-[#E2E4E9]"
                    >
                        Reset
                    </button>
                </div>

                <p class="m-0 pt-1 text-[10px] text-[#8B91A0]">Aksi Hapus tersedia pada setiap baris kursus.</p>
            </form>
        </aside>
    </div>
@endsection
