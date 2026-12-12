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
                <span class="status-pill status-info">Hari ini</span>
            </div>
            <div class="next-class-content">
                <span class="class-icon">▶</span>
                <div><h3>{{ $nextClass['title'] }}</h3><p>{{ $nextClass['schedule'] }}</p><span>{{ $nextClass['instructor'] }}</span></div>
            </div>
            <a class="button button-primary" href="{{ route('courses.index') }}">Buka kursus <span aria-hidden="true">→</span></a>
        </article>
        <article class="panel progress-panel">
            <div class="panel-heading"><div><p class="eyebrow">Target mingguan</p><h2>Progres belajar</h2></div><span class="progress-value">72%</span></div>
            <p class="muted-copy">Kamu sudah belajar 5 dari target 7 jam minggu ini.</p>
            <div class="progress-track progress-large"><span style="width: 72%"></span></div>
            <div class="progress-meta"><span>0 jam</span><span>Target 7 jam</span></div>
            <div class="streak-note"><span>✦</span> Pertahankan ritme belajarmu!</div>
        </article>
    </section>

    <section class="section-block">
        <div class="section-title-row"><div><p class="eyebrow">Belajar lagi</p><h2>Kursus yang sedang kamu ikuti</h2></div><a class="text-link" href="{{ route('courses.index') }}">Lihat semua <span>→</span></a></div>
        <div class="course-grid course-grid-compact">
            @foreach ($courses as $course)
                <x-course-card :course="$course" />
            @endforeach
        </div>
    </section>
@endsection
