@extends('layouts.app')

@section('title', 'Ringkasan Pemesanan')

@section('content')
    <a class="text-link detail-back-link" href="{{ route('courses.show', $course['id']) }}">← Kembali ke detail kursus</a>

    <x-page-heading
        eyebrow="Pemesanan kursus"
        title="Ringkasan pilihan Anda"
        description="Pastikan kursus dan jadwal yang dipilih sudah sesuai."
    />

    <section class="panel checkout-panel">
        <div class="panel-heading">
            <div>
                <p class="eyebrow">{{ $batch['name'] }}</p>
                <h2>{{ $course['title'] }}</h2>
            </div>
            <span class="status-pill status-success">{{ $batch['status'] }}</span>
        </div>

        <dl class="course-facts checkout-facts">
            <div><dt>Tanggal</dt><dd>{{ $batch['date_range'] }}</dd></div>
            <div><dt>Hari &amp; jam</dt><dd>{{ $batch['days'] }} · {{ $batch['hours'] }}</dd></div>
            <div><dt>Lokasi</dt><dd>{{ $batch['location'] }}</dd></div>
            <div><dt>Sisa kuota</dt><dd>{{ $batch['remaining'] }} / {{ $batch['capacity'] }}</dd></div>
            <div><dt>Total biaya</dt><dd>Rp {{ number_format($course['price'], 0, ',', '.') }}</dd></div>
        </dl>

        @auth
            <div class="form-grid" aria-label="Data pemesan">
                <label class="field">
                    <span>Nama lengkap</span>
                    <input type="text" value="{{ auth()->user()->nama }}" readonly>
                </label>
                <label class="field">
                    <span>Username</span>
                    <input type="text" value="{{ auth()->user()->username }}" readonly>
                </label>
                <label class="field">
                    <span>Email (Gmail)</span>
                    <input type="email" value="{{ auth()->user()->gmail }}" readonly>
                </label>
                <label class="field">
                    <span>Nomor WhatsApp</span>
                    <input type="text" value="{{ auth()->user()->no_wa }}" readonly>
                </label>
            </div>
        @endauth

        <p class="muted-copy mt-4">Anda sudah masuk dan dapat melanjutkan dari halaman pemesanan ini.</p>
    </section>
@endsection
