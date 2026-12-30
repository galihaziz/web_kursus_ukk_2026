@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <x-page-heading
        eyebrow="Ringkasan belajar"
        title="Selamat datang kembali!"
        description="Lanjutkan progres belajarmu dan temukan kelas berikutnya."
    />

    <section class="stat-grid" aria-label="Ringkasan akun">
        @foreach ($stats as $stat)
            <x-stat-card :label="$stat['label']" :value="$stat['value']" :note="$stat['note']" :icon="$stat['icon']" />
        @endforeach
    </section>

    <section class="dashboard-grid">
        <article class="panel next-class-panel">
            <div class="panel-heading">
                <div><p class="eyebrow">Jadwal terdekat</p><h2>Kelas berikutnya</h2></div>
                <span class="status-pill status-info">Kelas aktif</span>
            </div>
            @if ($nextClass)
                <div class="next-class-content">
                    <span class="class-icon">▶</span>
                    <div><h3>{{ $nextClass['title'] }}</h3><p>{{ $nextClass['schedule'] }}</p><span>{{ $nextClass['instructor'] }}</span></div>
                </div>
                <a class="button button-primary" href="{{ route('courses.index') }}">Buka kursus <span aria-hidden="true">→</span></a>
            @else
                <p class="muted-copy">Belum ada jadwal kelas dari kursus yang sudah dibayar.</p>
                <a class="button button-primary" href="{{ route('catalog') }}">Jelajahi kursus <span aria-hidden="true">→</span></a>
            @endif
        </article>
        <article class="panel progress-panel">
            <div class="panel-heading"><div><p class="eyebrow">Target mingguan</p><h2>Progres belajar</h2></div></div>
            <p class="muted-copy">Data aktivitas belajar belum tersedia.</p>
        </article>
    </section>

    <section class="section-block">
        <div class="section-title-row"><div><p class="eyebrow">Belajar lagi</p><h2>Kursus yang sedang kamu ikuti</h2></div><a class="text-link" href="{{ route('courses.index') }}">Lihat semua <span>→</span></a></div>
        <div class="course-grid course-grid-compact">
            @foreach ($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
        @if (count($courses) === 0)
            <p class="muted-copy">Kamu belum memiliki kursus yang sudah dibayar.</p>
        @endif
    </section>
@endsection
