@extends('layouts.app')

@section('title', 'Kursus Saya')

@section('content')
    <x-page-heading eyebrow="Ruang belajar" title="Kursus Saya" description="Semua kelas yang sudah kamu daftarkan, dalam satu tempat." />
    <div class="tabs-row" aria-label="Ringkasan status kursus">
        <span class="tab-button is-active">Sedang berjalan <span>{{ $activeCount }}</span></span>
        <span class="tab-button">Selesai <span>{{ $completedCount }}</span></span>
    </div>
    <section class="course-grid" aria-label="Kursus yang sedang berjalan">
        @forelse ($courses as $course)
            <article class="learning-card">
                <div class="course-art course-art-{{ $course['accent'] }}" aria-hidden="true"><span class="art-symbol">&lt;/&gt;</span></div>
                <div class="learning-card-body">
                    <div class="learning-meta"><span class="tag tag-primary">{{ $course['format'] }}</span><span class="status-pill {{ $course['status'] === 'Selesai' ? 'status-success' : 'status-info' }}">{{ $course['status'] }}</span></div>
                    <h2>{{ $course['title'] }}</h2>
                    <p>{{ $course['duration'] }}</p>
                    <p class="muted-copy">Jadwal: {{ $course['schedule'] }} · {{ $course['hours'] }}</p>
                    <a class="button button-primary button-block" href="{{ route('courses.show', $course['id']) }}">Lihat kursus <span>→</span></a>
                </div>
            </article>
        @empty
            <p class="muted-copy">Belum ada kursus yang sudah dibayar.</p>
        @endforelse
    </section>
@endsection
