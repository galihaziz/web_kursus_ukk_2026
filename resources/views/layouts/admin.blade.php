<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F8FA">
    <title>@yield('title', 'Admin') · CourseHub</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="m-0 min-h-screen bg-[#F5F6F8] text-[#1D2232]">
    <div class="app-shell">
        <aside class="sidebar" id="app-sidebar">
            <a class="brand !text-[#193CAE]" href="{{ route('admin.dashboard') }}" aria-label="CourseHub admin">
                <span class="brand-logo" aria-hidden="true">
                    <svg viewBox="0 0 42 38" fill="none">
                        <path d="M21 2 2 11l19 9 19-9L21 2Z" fill="currentColor"/>
                        <path d="M8 16v9l13 7 13-7v-9l-13 7-13-7Z" fill="currentColor" opacity=".8"/>
                        <path d="M38 13v13" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <strong>CourseHub</strong>
                    <small>BELAJAR · BERKEMBANG · BERPRESTASI</small>
                </span>
            </a>

            <nav class="side-navigation" aria-label="Navigasi admin">
                <p class="nav-label">Menu</p>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <span class="nav-icon">D</span><span>Dashboard</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.courses.*') ? 'is-active' : '' }}" href="{{ route('admin.courses.index') }}">
                    <span class="nav-icon">K</span><span>Kursus</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'is-active' : '' }}" href="{{ route('admin.users.index') }}">
                    <span class="nav-icon">U</span><span>Pengguna</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">
                    <span class="nav-icon">K</span><span>Kategori Kursus</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.levels.*') ? 'is-active' : '' }}" href="{{ route('admin.levels.index') }}">
                    <span class="nav-icon">T</span><span>Tingkat Kursus</span>
                </a>
                <a class="nav-link {{ request()->routeIs('admin.methods.*') ? 'is-active' : '' }}" href="{{ route('admin.methods.index') }}">
                    <span class="nav-icon">M</span><span>Metode Kursus</span>
                </a>
                <a class="nav-link" href="#" aria-disabled="true">
                    <span class="nav-icon">T</span><span>Transaksi</span>
                </a>

                <p class="nav-label nav-label-account">Preferensi</p>
                <a class="nav-link" href="#" aria-disabled="true">
                    <span class="nav-icon">S</span><span>Pengaturan</span>
                </a>
            </nav>
        </aside>

        <div class="app-main">
            <header class="sticky top-0 z-10 flex h-[68px] items-center justify-between gap-4 border-b border-[#E8EAF0] bg-white px-6 lg:px-8">
                <div class="flex items-center gap-3">
                    <button class="icon-button mobile-menu-button" type="button" aria-label="Buka menu" data-menu-toggle>
                        <span class="menu-lines"></span>
                    </button>
                    <a class="text-[16px] font-bold tracking-tight !text-[#1D2232]" href="{{ route('admin.dashboard') }}">EduKursus</a>
                </div>

                <nav class="hidden items-center gap-2 md:flex" aria-label="Navigasi modul admin">
                    <a class="rounded-md px-3.5 py-2 text-[12px] font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#365EF4] !text-white' : 'bg-[#F1F2F4] !text-[#4B5563] hover:bg-[#E7E9EE]' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="rounded-md bg-[#F1F2F4] px-3.5 py-2 text-[12px] font-medium !text-[#4B5563] transition hover:bg-[#E7E9EE]" href="#">Kasir Tunai</a>
                    <a class="rounded-md px-3.5 py-2 text-[12px] font-semibold transition {{ request()->routeIs('admin.courses.*') ? 'bg-[#365EF4] !text-white' : 'bg-[#F1F2F4] !text-[#4B5563] hover:bg-[#E7E9EE]' }}" href="{{ route('admin.courses.index') }}">Kelola Kursus</a>
                    <a class="rounded-md px-3.5 py-2 text-[12px] font-semibold transition {{ request()->routeIs('admin.batches.*') ? 'bg-[#365EF4] !text-white' : 'bg-[#F1F2F4] !text-[#4B5563] hover:bg-[#E7E9EE]' }}" href="{{ route('admin.batches.index') }}">Jadwal Batch</a>
                    <a class="rounded-md px-3.5 py-2 text-[12px] font-semibold transition {{ request()->routeIs('admin.audit-logs.*') ? 'bg-[#365EF4] !text-white' : 'bg-[#F1F2F4] !text-[#4B5563] hover:bg-[#E7E9EE]' }}" href="{{ route('admin.audit-logs.index') }}">Log Audit</a>
                    <a class="rounded-md px-3.5 py-2 text-[12px] font-semibold transition {{ request()->routeIs('admin.users.*') ? 'bg-[#365EF4] !text-white' : 'bg-[#F1F2F4] !text-[#4B5563] hover:bg-[#E7E9EE]' }}" href="{{ route('admin.users.index') }}">Pengguna</a>
                </nav>

                <div class="flex items-center gap-3">
                    <span class="text-[12px] font-semibold text-[#1D2232]">{{ auth()->user()->nama ?? 'Admin Utama' }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="rounded-md bg-[#F1F2F4] px-3 py-1.5 text-[11px] font-semibold text-[#4B5563] transition hover:bg-[#E7E9EE]">Keluar</button>
                    </form>
                </div>
            </header>

            <main class="mx-auto w-full max-w-[1440px] px-5 py-7 sm:px-7 lg:px-9">
                @yield('content')
            </main>
        </div>
    </div>
    <div class="mobile-backdrop" data-menu-close></div>
</body>
</html>
