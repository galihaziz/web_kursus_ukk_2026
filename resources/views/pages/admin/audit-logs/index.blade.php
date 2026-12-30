@extends('layouts.admin')

@section('title', 'Log Audit')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Log Audit</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Pantau riwayat aktivitas admin, instruktur, dan pengguna sistem.</p>
        </div>
        @if ($search !== '' || $roleFilter !== 'semua' || $dateFrom !== '' || $dateTo !== '')
            <a
                href="{{ route('admin.audit-logs.index') }}"
                class="inline-flex h-10 items-center justify-center rounded-md border border-[#E1E4EB] bg-white px-4 text-[12px] font-semibold !text-[#343A49] transition hover:bg-[#F3F4F6]"
            >
                Reset Filter
            </a>
        @endif
    </div>

    <section class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-3" aria-label="Ringkasan log audit">
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Log</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalLog }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Semua aktivitas tercatat</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Aktivitas Hari Ini</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $logHariIni }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Tercatat pada {{ today()->format('d M Y') }}</p>
        </div>
        <div class="border-t border-[#DCDFE6] pt-3.5">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Pengguna Tercatat</p>
            <p class="mt-1.5 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $penggunaAktif }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Akun unik dalam riwayat</p>
        </div>
    </section>

    <section class="mt-7" aria-label="Daftar log audit">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="m-0 text-[20px] font-bold tracking-tight text-[#1D2232]">Riwayat Aktivitas</h2>

            <div class="flex flex-wrap items-center gap-2">
                <div class="relative">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-[12px] text-[#9AA0AD]" aria-hidden="true">⌕</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari aktivitas atau user..."
                        aria-label="Cari aktivitas atau pengguna"
                        class="h-9 w-[220px] rounded-md border border-[#E1E4EB] bg-white pl-8 pr-3 text-[12px] text-[#1D2232] outline-none transition placeholder:text-[#9AA0AD] focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                    >
                </div>

                <select
                    name="role"
                    aria-label="Filter role pengguna"
                    onchange="this.form.submit()"
                    class="h-9 rounded-md border border-[#E1E4EB] bg-white px-3 text-[12px] font-medium text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                >
                    <option value="semua" {{ $roleFilter === 'semua' ? 'selected' : '' }}>Role: Semua</option>
                    <option value="admin" {{ $roleFilter === 'admin' ? 'selected' : '' }}>Role: Admin</option>
                    <option value="owner" {{ $roleFilter === 'owner' ? 'selected' : '' }}>Role: Owner</option>
                    <option value="kasir" {{ $roleFilter === 'kasir' ? 'selected' : '' }}>Role: Kasir</option>
                    <option value="instruktur" {{ $roleFilter === 'instruktur' ? 'selected' : '' }}>Role: Instruktur</option>
                    <option value="user" {{ $roleFilter === 'user' ? 'selected' : '' }}>Role: User</option>
                    <option value="peserta" {{ $roleFilter === 'peserta' ? 'selected' : '' }}>Role: Peserta</option>
                </select>

                <input
                    type="date"
                    name="dari"
                    value="{{ $dateFrom }}"
                    aria-label="Tanggal mulai"
                    class="h-9 rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                >

                <input
                    type="date"
                    name="sampai"
                    value="{{ $dateTo }}"
                    aria-label="Tanggal akhir"
                    class="h-9 rounded-md border border-[#E1E4EB] bg-white px-2.5 text-[12px] text-[#343A49] outline-none transition focus:border-[#9BAEFF] focus:ring-2 focus:ring-[#365EF4]/15"
                >

                <button
                    type="submit"
                    class="inline-flex h-9 items-center justify-center rounded-md bg-[#365EF4] px-4 text-[12px] font-semibold text-white transition hover:bg-[#2448D8]"
                >
                    Terapkan
                </button>
            </div>
        </form>

        <div class="mt-4 overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead>
                        <tr class="bg-[#EFEFF1] text-[10px] font-semibold uppercase tracking-[0.06em] text-[#7D8494]">
                            <th class="px-5 py-3">Waktu</th>
                            <th class="px-4 py-3">Pengguna</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-5 py-3">Aktivitas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#ECEEF2]">
                        @forelse ($logs as $log)
                            @php
                                $role = strtolower((string) ($log->user?->role ?? 'user'));
                                $roleClass = match ($role) {
                                    'admin' => 'bg-[#EEF1FF] text-[#365EF4]',
                                    'owner' => 'bg-[#FFF3DC] text-[#A76B07]',
                                    'kasir' => 'bg-[#E7F6EC] text-[#1D7A46]',
                                    'instruktur' => 'bg-[#F3ECFF] text-[#6B46C1]',
                                    default => 'bg-[#F1F2F4] text-[#4B5563]',
                                };
                            @endphp
                            <tr class="transition hover:bg-[#FAFBFE]">
                                <td class="whitespace-nowrap px-5 py-4 text-[12px] text-[#626A7A] tabular-nums">
                                    <p class="m-0 font-semibold text-[#1D2232]">{{ $log->created_at?->format('d M Y') }}</p>
                                    <p class="mt-0.5 text-[11px] text-[#8B91A0]">{{ $log->created_at?->format('H:i:s') }} WIB</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="m-0 text-[13px] font-bold text-[#1D2232]">{{ $log->user?->nama ?? 'Pengguna Dihapus' }}</p>
                                    <p class="mt-0.5 text-[11px] text-[#8B91A0]">{{ $log->user ? '@' . $log->user->username . ' · ' . $log->user->gmail : '-' }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <span class="inline-flex items-center rounded-md px-2.5 py-1 text-[11px] font-semibold uppercase {{ $roleClass }}">{{ $role }}</span>
                                </td>
                                <td class="px-5 py-4 text-[13px] text-[#343A49]">
                                    {{ $log->activity }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center">
                                    <p class="m-0 text-[14px] font-semibold text-[#1D2232]">Belum ada catatan log audit</p>
                                    <p class="mt-1 text-[12px] text-[#8B91A0]">Aktivitas login, registrasi, dan perubahan kursus/batch akan tampil di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#ECEEF2] bg-[#FBFBFD] px-5 py-3 text-[11px] text-[#7D8494]">
                <p class="m-0">
                    Menampilkan {{ $logs->firstItem() ?? 0 }}–{{ $logs->lastItem() ?? 0 }} dari {{ $logs->total() }} log
                </p>

                @if ($logs->hasPages())
                    <nav class="flex items-center gap-1" aria-label="Navigasi halaman">
                        @if ($logs->onFirstPage())
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">‹</span>
                        @else
                            <a href="{{ $logs->previousPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">‹</a>
                        @endif

                        @foreach ($logs->getUrlRange(1, $logs->lastPage()) as $page => $url)
                            @if ($page === $logs->currentPage())
                                <span class="inline-flex h-6 min-w-6 items-center justify-center rounded bg-[#EEF1FF] px-1.5 font-semibold text-[#365EF4]">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="inline-flex h-6 min-w-6 items-center justify-center rounded px-1.5 !text-[#4B5563] hover:bg-[#ECEEF2]">{{ $page }}</a>
                            @endif
                        @endforeach

                        @if ($logs->hasMorePages())
                            <a href="{{ $logs->nextPageUrl() }}" class="inline-flex h-6 w-6 items-center justify-center rounded !text-[#4B5563] hover:bg-[#ECEEF2]">›</a>
                        @else
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded text-[#C5C9D3]">›</span>
                        @endif
                    </nav>
                @endif
            </div>
        </div>
    </section>
@endsection
