@extends('layouts.app')

@php($isLogin = $mode === 'login')

@section('title', $isLogin ? 'Masuk' : 'Daftar Akun')

@section('content')
    <div class="auth-wrap">
        <section class="auth-card">
            <span class="brand-mark auth-mark" aria-hidden="true">C</span>
            <p class="eyebrow">{{ $isLogin ? 'Selamat datang kembali' : 'Mulai perjalananmu' }}</p>
            <h1>{{ $isLogin ? 'Masuk ke CourseHub' : 'Buat akun CourseHub' }}</h1>
            <p class="auth-description">{{ $isLogin ? 'Masuk untuk melanjutkan kelas dan melihat progres belajar.' : 'Daftar untuk menemukan kelas yang sesuai dengan tujuanmu.' }}</p>
            @if (!$isLogin)
                <label class="field"><span>Nama lengkap</span><input type="text" placeholder="Nama kamu"></label>
            @endif
            <label class="field"><span>Email</span><input type="email" placeholder="nama@email.com"></label>
            <label class="field"><span>Kata sandi</span><input type="password" placeholder="Masukkan kata sandi"></label>
            <button class="button button-primary button-block auth-submit" type="button">{{ $isLogin ? 'Masuk' : 'Buat Akun' }}</button>
            <p class="auth-switch">
                {{ $isLogin ? 'Belum punya akun?' : 'Sudah punya akun?' }}
                <a href="{{ route($isLogin ? 'register' : 'login') }}">{{ $isLogin ? 'Daftar sekarang' : 'Masuk' }}</a>
            </p>
        </section>
    </div>
@endsection
