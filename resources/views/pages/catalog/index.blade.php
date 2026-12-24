@extends('layouts.app')

@section('title', 'Katalog Kursus')

@section('content')
    <div class="catalog-toolbar">
        <p class="eyebrow">01 / Katalog publik</p>
        <span class="toolbar-rule"></span>
    </div>
    <x-page-heading
        title="Pilih Paket Kursus Terbaik Sesuai Jadwal Anda"
        description="Lihat silabus, jam mulai/selesai kelas, dan sisa kuota secara langsung tanpa perlu login."
    />

    <div class="catalog-controls">
        <div class="filter-list" role="group" aria-label="Filter kursus">
            <button type="button" class="filter-chip is-selected" data-course-filter="all">Semua</button>
            <button type="button" class="filter-chip" data-course-filter="dasar">Dasar</button>
            <button type="button" class="filter-chip" data-course-filter="menengah">Menengah</button>
            <button type="button" class="filter-chip" data-course-filter="lanjutan">Lanjutan</button>
            <span class="filter-divider"></span>
            <button type="button" class="filter-chip" data-course-filter="online">Online</button>
            <button type="button" class="filter-chip" data-course-filter="offline">Offline</button>
            <button type="button" class="filter-chip" data-course-filter="hybrid">Hybrid</button>
        </div>
        @if ($search)
            <p class="search-summary">Hasil pencarian untuk <strong>“{{ $search }}”</strong> <a href="{{ route('catalog') }}">Hapus</a></p>
        @endif
    </div>

    <section class="course-grid" aria-label="Daftar paket kursus">
        @forelse ($courses as $course)
            <x-course-card :course="$course" />
        @empty
            <div class="empty-state">
                <span class="empty-icon">⌕</span>
                <h2>Kursus tidak ditemukan</h2>
                <p>Coba kata kunci lain atau lihat semua paket kursus.</p>
                <a class="button button-primary" href="{{ route('catalog') }}">Lihat semua kursus</a>
            </div>
        @endforelse
    </section>
@endsection
