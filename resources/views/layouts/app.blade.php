<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f8fc">
    <title>@yield('title', 'CourseHub') · CourseHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="app-shell">
        <x-sidebar />
        <div class="app-main">
            <header class="topbar">
                <button class="icon-button mobile-menu-button" type="button" aria-label="Buka menu" data-menu-toggle>
                    <span class="menu-lines"></span>
                </button>
                <div class="topbar-brand">
                    <span class="brand-mark" aria-hidden="true">C</span>
                    <span>EduKursus</span>
                </div>
                <form class="topbar-search" action="{{ route('catalog') }}" method="GET" role="search">
                    <label class="sr-only" for="top-search">Cari paket kursus</label>
                    <input id="top-search" name="q" type="search" value="{{ request('q') }}" placeholder="Cari paket kursus...">
                    <button class="sr-only" type="submit">Cari</button>
                </form>
                <div class="topbar-actions">
                    <a class="button button-quiet" href="{{ route('login') }}">Masuk</a>
                    <a class="button button-primary" href="{{ route('register') }}">Daftar Akun</a>
                </div>
            </header>
            <main class="page-content">
                @yield('content')
            </main>
        </div>
    </div>
    <div class="mobile-backdrop" data-menu-close></div>
</body>
</html>
