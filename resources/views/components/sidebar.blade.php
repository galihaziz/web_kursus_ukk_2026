<aside class="sidebar" id="app-sidebar">
    <a class="brand" href="{{ route('catalog') }}" aria-label="CourseHub beranda">
        <span class="brand-logo" aria-hidden="true">
            <svg viewBox="0 0 42 38" fill="none">
                <path d="M21 2 2 11l19 9 19-9L21 2Z" fill="currentColor"/>
                <path d="M8 16v9l13 7 13-7v-9l-13 7-13-7Z" fill="currentColor" opacity=".8"/>
                <path d="M38 13v13" stroke="currentColor" stroke-width="3" stroke-linecap="round"/>
            </svg>
        </span>
        <span class="brand-copy"><strong>CourseHub</strong><small>BELAJAR · BERKEMBANG · BERPRESTASI</small></span>
    </a>

    <nav class="side-navigation" aria-label="Navigasi utama">
        <p class="nav-label">Menu</p>
        <a class="nav-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}" href="{{ route('dashboard') }}">
            <span class="nav-icon">D</span><span>Dashboard</span>
        </a>
        <a class="nav-link {{ request()->routeIs('catalog', 'home') ? 'is-active' : '' }}" href="{{ route('catalog') }}">
            <span class="nav-icon">K</span><span>Katalog</span>
        </a>

        @auth
            <a class="nav-link {{ request()->routeIs('courses.*') ? 'is-active' : '' }}" href="{{ route('courses.index') }}">
                <span class="nav-icon">S</span><span>Kursus Saya</span>
            </a>
            <a class="nav-link {{ request()->routeIs('orders.*') ? 'is-active' : '' }}" href="{{ route('orders.index') }}">
                <span class="nav-icon">P</span><span>Pesanan</span>
            </a>
            <a class="nav-link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}" href="{{ route('notifications.index') }}">
                <span class="nav-icon">N</span><span>Notifikasi</span><span class="nav-count">2</span>
            </a>

            <p class="nav-label nav-label-account">Akun</p>
            <a class="nav-link {{ request()->routeIs('profile') ? 'is-active' : '' }}" href="{{ route('profile') }}">
                <span class="nav-icon">P</span><span>Profil</span>
            </a>
        @endauth
    </nav>

    <div class="sidebar-help">
        <span class="help-icon">?</span>
        <div><strong>Butuh bantuan?</strong><span>Hubungi tim CourseHub</span></div>
        <a href="mailto:bantuan@coursehub.id" aria-label="Hubungi bantuan">→</a>
    </div>
</aside>
