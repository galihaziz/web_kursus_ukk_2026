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

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-[#F5C6C6] bg-[#FEF2F2] px-3.5 py-2.5 text-[12px] text-[#B44141]" role="alert">
                    @foreach ($errors->all() as $error)
                        <p class="m-0">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route($isLogin ? 'login.attempt' : 'register.store') }}">
                @csrf

                @if (!$isLogin)
                    <label class="field">
                        <span>Nama lengkap</span>
                        <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama kamu" required autocomplete="name">
                    </label>
                    <label class="field">
                        <span>Username</span>
                        <input type="text" name="username" value="{{ old('username') }}" placeholder="contoh_user" required autocomplete="username">
                    </label>
                    <label class="field">
                        <span>Nomor WhatsApp</span>
                        <input type="text" name="no_wa" value="{{ old('no_wa') }}" placeholder="0812xxxxxxxx" required autocomplete="tel">
                    </label>
                @endif

                <label class="field">
                    <span>Email</span>
                    <input type="email" name="gmail" value="{{ old('gmail') }}" placeholder="nama@email.com" required autocomplete="email" autofocus>
                </label>

                <label class="field">
                    <span>Kata sandi</span>
                    <input type="password" name="password" placeholder="Masukkan kata sandi" required autocomplete="{{ $isLogin ? 'current-password' : 'new-password' }}">
                </label>

                @if ($isLogin)
                    <label class="mt-3 flex items-center gap-2 text-[11px] text-[#697184]">
                        <input type="checkbox" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>
                @endif

                <button class="button button-primary button-block auth-submit" type="submit">
                    {{ $isLogin ? 'Masuk' : 'Buat Akun' }}
                </button>
            </form>

            <p class="auth-switch">
                {{ $isLogin ? 'Belum punya akun?' : 'Sudah punya akun?' }}
                <a href="{{ route($isLogin ? 'register' : 'login') }}">{{ $isLogin ? 'Daftar sekarang' : 'Masuk' }}</a>
            </p>
        </section>
    </div>
@endsection
