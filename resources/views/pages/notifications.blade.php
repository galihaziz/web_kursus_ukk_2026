@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="section-title-row notification-heading">
        <x-page-heading eyebrow="Pusat informasi" title="Notifikasi" description="Info terbaru tentang kelas dan aktivitas akunmu." />
        <button class="text-button" type="button">Tandai semua dibaca</button>
    </div>
    <section class="panel notification-list" aria-label="Daftar notifikasi">
        @foreach ($notifications as $notification)
            <article class="notification-item">
                <span class="notification-icon notification-icon-{{ $notification['type'] }}" aria-hidden="true">
                    @if ($notification['type'] === 'calendar') ◷ @elseif ($notification['type'] === 'check') ✓ @else ▤ @endif
                </span>
                <div class="notification-copy"><h2>{{ $notification['title'] }} <span class="unread-dot"></span></h2><p>{{ $notification['body'] }}</p><span>{{ $notification['time'] }}</span></div>
                <button class="icon-button notification-more" type="button" aria-label="Opsi notifikasi">•••</button>
            </article>
        @endforeach
    </section>
@endsection
