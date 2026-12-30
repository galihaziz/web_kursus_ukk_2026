@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <x-page-heading eyebrow="Pengaturan akun" title="Profil Saya" description="Kelola informasi pribadi yang digunakan di CourseHub." />
    <div class="profile-layout">
        <aside class="panel profile-menu">
            <a class="profile-menu-link is-active" href="#informasi">Informasi pribadi</a>
            <a class="profile-menu-link" href="#keamanan">Keamanan</a>
            <a class="profile-menu-link" href="#preferensi">Preferensi notifikasi</a>
        </aside>
        <section class="panel profile-panel" id="informasi">
            <div class="profile-summary">
                <div class="avatar avatar-large">{{ strtoupper(substr(auth()->user()->nama, 0, 1)) }}</div>
                <div><h2>{{ auth()->user()->nama }}</h2><p>{{ ucfirst(auth()->user()->role) }} sejak {{ auth()->user()->created_at?->translatedFormat('F Y') }}</p></div>
                <button class="button button-quiet" type="button">Ubah foto</button>
            </div>
            <div class="form-grid">
                <label class="field"><span>Nama lengkap</span><input type="text" value="{{ auth()->user()->nama }}" readonly></label>
                <label class="field"><span>Email</span><input type="email" value="{{ auth()->user()->gmail }}" readonly></label>
                <label class="field"><span>Nomor telepon</span><input type="tel" value="{{ auth()->user()->no_wa }}" readonly></label>
                <label class="field"><span>Peran</span><input type="text" value="{{ ucfirst(auth()->user()->role) }}" readonly></label>
            </div>
        </section>
    </div>
@endsection
