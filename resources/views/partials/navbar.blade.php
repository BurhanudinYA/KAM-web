<header class="home-navbar">
    <div class="home-navbar-inner">
        <a href="{{ route('home') }}" class="home-brand">
            <span class="home-brand-icon">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25" />
                </svg>
            </span>
            <span>Kos Aki Maman</span>
        </a>

        <nav class="home-nav-links">
            <a href="{{ route('home') }}#beranda" class="home-nav-link {{ request()->routeIs('home') ? 'home-nav-link-active' : '' }}">Beranda</a>
            <a href="{{ route('kamar.index') }}" class="home-nav-link {{ request()->routeIs('kamar.*') ? 'home-nav-link-active' : '' }}">Kamar</a>
            <a href="{{ route('home') }}#fasilitas" class="home-nav-link">Fasilitas</a>
            <a href="{{ route('home') }}#aturan" class="home-nav-link">Aturan Kos</a>
            <a href="{{ route('lokasi') }}" class="home-nav-link {{ request()->routeIs('lokasi') ? 'home-nav-link-active' : '' }}">Lokasi</a>
        </nav>

        <div class="home-nav-actions">
            <a href="{{ route('login') }}" class="home-btn-login">Masuk</a>
            <a href="{{ route('register') }}" class="home-btn-register">Daftar</a>
        </div>
    </div>
</header>
