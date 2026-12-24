@extends('layouts.app')

@section('title', 'Kursus Saya')

@section('content')
    <x-page-heading eyebrow="Ruang belajar" title="Kursus Saya" description="Semua kelas yang sudah kamu daftarkan, dalam satu tempat." />
    <div class="tabs-row" role="tablist" aria-label="Status kursus">
        <button class="tab-button is-active" type="button">Sedang berjalan <span>2</span></button>
        <button class="tab-button" type="button">Selesai <span>1</span></button>
    </div>
    <section class="course-grid" aria-label="Kursus yang sedang berjalan">
        @foreach ($courses as $course)
            <article class="learning-card">
                <div class="course-art course-art-{{ $course['accent'] }}" aria-hidden="true"><span class="art-symbol">&lt;/&gt;</span></div>
                <div class="learning-card-body">
                    <div class="learning-meta"><span class="tag tag-primary">{{ $course['format'] }}</span><span class="status-pill status-info">Sedang berjalan</span></div>
                    <h2>{{ $course['title'] }}</h2>
                    <p>{{ $course['duration'] }}</p>
                    <div class="learning-progress"><div class="progress-meta"><span>Progres kursus</span><strong>40%</strong></div><div class="progress-track"><span style="width: 40%"></span></div></div>
                    <a class="button button-primary button-block" href="{{ route('dashboard') }}">Lanjutkan belajar <span>→</span></a>
                </div>
            </article>
        @endforeach
    </section>
@endsection
