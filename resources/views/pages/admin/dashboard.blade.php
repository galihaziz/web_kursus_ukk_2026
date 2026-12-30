@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-wrap items-start justify-between gap-4">
        <div>
            <h1 class="m-0 text-[30px] font-bold leading-tight tracking-[-0.03em] text-[#1D2232] sm:text-[34px]">Dashboard Admin</h1>
            <p class="mt-1.5 text-[14px] text-[#7D8494]">Ringkasan pengelolaan kursus, pengguna, dan jadwal batch.</p>
        </div>
        <a href="{{ route('admin.courses.index') }}" class="inline-flex h-10 items-center justify-center rounded-md bg-[#365EF4] px-5 text-[13px] font-semibold !text-white shadow-sm transition hover:bg-[#2448D8]">
            Kelola Kursus
        </a>
    </div>

    <section class="mt-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4" aria-label="Ringkasan admin">
        <a href="{{ route('admin.users.index') }}" class="rounded-lg border border-[#E8EAF0] bg-white p-5 transition hover:border-[#C8D2FF]">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Pengguna</p>
            <p class="mt-2 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalUsers }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Lihat dan kelola akun →</p>
        </a>
        <a href="{{ route('admin.courses.index') }}" class="rounded-lg border border-[#E8EAF0] bg-white p-5 transition hover:border-[#C8D2FF]">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Total Kursus</p>
            <p class="mt-2 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $totalCourses }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Semua kursus terdaftar</p>
        </a>
        <a href="{{ route('admin.courses.index', ['status' => 'aktif']) }}" class="rounded-lg border border-[#E8EAF0] bg-white p-5 transition hover:border-[#C8D2FF]">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Kursus Aktif</p>
            <p class="mt-2 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $activeCourses }}</p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Tersedia di katalog publik</p>
        </a>
        <a href="{{ route('admin.batches.index', ['status' => 'BUKA']) }}" class="rounded-lg border border-[#E8EAF0] bg-white p-5 transition hover:border-[#C8D2FF]">
            <p class="m-0 text-[12px] font-medium text-[#7D8494]">Batch Buka</p>
            <p class="mt-2 text-[30px] font-bold leading-none tracking-tight text-[#1D2232] tabular-nums">{{ $openBatches }}<span class="ml-1 text-[16px] font-medium text-[#7D8494]">/ {{ $totalBatches }}</span></p>
            <p class="mt-2 text-[11px] text-[#8B91A0]">Jadwal menerima peserta</p>
        </a>
    </section>

    <section class="mt-8 grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1.4fr)_minmax(280px,0.6fr)]">
        <div class="overflow-hidden rounded-lg border border-[#E8EAF0] bg-white">
            <div class="flex items-center justify-between border-b border-[#ECEEF2] px-5 py-4">
                <div>
                    <h2 class="m-0 text-[17px] font-bold text-[#1D2232]">Aktivitas Terbaru</h2>
                    <p class="mt-1 text-[11px] text-[#8B91A0]">Aktivitas yang tercatat di sistem.</p>
                </div>
                <a href="{{ route('admin.audit-logs.index') }}" class="text-[12px] font-semibold !text-[#365EF4]">Lihat Log</a>
            </div>
            <div class="divide-y divide-[#ECEEF2]">
                @forelse ($recentActivities as $activity)
                    <div class="flex flex-wrap items-center justify-between gap-3 px-5 py-4">
                        <div>
                            <p class="m-0 text-[13px] font-semibold text-[#1D2232]">{{ $activity->activity }}</p>
                            <p class="mt-1 text-[11px] text-[#8B91A0]">{{ $activity->user?->nama ?? 'Pengguna dihapus' }}</p>
                        </div>
                        <time class="text-[11px] text-[#8B91A0]" datetime="{{ $activity->created_at?->toIso8601String() }}">
                            {{ $activity->created_at?->format('d M Y, H:i') }}
                        </time>
                    </div>
                @empty
                    <p class="m-0 px-5 py-10 text-center text-[13px] text-[#7D8494]">Belum ada aktivitas tercatat.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-lg border border-[#E8EAF0] bg-white p-5">
            <h2 class="m-0 text-[17px] font-bold text-[#1D2232]">Akses Cepat</h2>
            <div class="mt-4 grid gap-2">
                <a href="{{ route('admin.courses.index') }}" class="rounded-md bg-[#F5F6F8] px-4 py-3 text-[12px] font-semibold !text-[#343A49] transition hover:bg-[#EEF1FF]">Kelola Kursus <span class="float-right">→</span></a>
                <a href="{{ route('admin.batches.index') }}" class="rounded-md bg-[#F5F6F8] px-4 py-3 text-[12px] font-semibold !text-[#343A49] transition hover:bg-[#EEF1FF]">Kelola Jadwal Batch <span class="float-right">→</span></a>
                <a href="{{ route('admin.users.index') }}" class="rounded-md bg-[#F5F6F8] px-4 py-3 text-[12px] font-semibold !text-[#343A49] transition hover:bg-[#EEF1FF]">Kelola Pengguna <span class="float-right">→</span></a>
            </div>
        </div>
    </section>
@endsection
