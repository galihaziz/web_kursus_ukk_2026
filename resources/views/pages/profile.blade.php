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
                <div class="avatar avatar-large">BP</div>
                <div><h2>Budi Pratama</h2><p>Peserta sejak Desember 2026</p></div>
                <button class="button button-quiet" type="button">Ubah foto</button>
            </div>
            <div class="form-grid">
                <label class="field"><span>Nama lengkap</span><input type="text" value="Budi Pratama"></label>
                <label class="field"><span>Email</span><input type="email" value="budi@example.com"></label>
                <label class="field"><span>Nomor telepon</span><input type="tel" value="+62 812 3456 7890"></label>
                <label class="field"><span>Peran</span><input type="text" value="Peserta" readonly></label>
            </div>
            <div class="profile-actions"><button class="button button-primary" type="button">Simpan perubahan</button></div>
        </section>
    </div>
@endsection
