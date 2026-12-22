<header class="site-navbar">
    <div class="container-app navbar-inner">
        <a href="{{ route('home') }}" class="navbar-logo">
            <span class="logo-icon-box">
                <i data-lucide="sprout"></i>
            </span>
            <span class="logo-text-group">
                <span class="logo-title">andoherb</span>
                <span class="logo-subtitle">Sistem Informasi Edukasi Tanaman Obat</span>
            </span>
        </a>

        <nav class="navbar-links" id="visitorNavLinks">
            <a href="{{ route('home') }}" class="nav-link-item {{ ($activeTab ?? '') === 'home' ? 'active' : '' }}">Home</a>
            <a href="{{ route('pengunjung.profil') }}" class="nav-link-item {{ ($activeTab ?? '') === 'profil' ? 'active' : '' }}">Profil Desa</a>
            <a href="{{ route('pengunjung.tanaman') }}" class="nav-link-item {{ ($activeTab ?? '') === 'tanaman' ? 'active' : '' }}">Tanaman Obat</a>
            <a href="{{ route('pengunjung.resep') }}" class="nav-link-item {{ ($activeTab ?? '') === 'resep' ? 'active' : '' }}">Resep Herbal</a>
            <a href="{{ route('pengunjung.dana') }}" class="nav-link-item {{ ($activeTab ?? '') === 'dana' ? 'active' : '' }}">Dana Desa</a>
        </nav>

        <div class="navbar-actions">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn-outline-forest">
                    <i data-lucide="shield-check"></i>
                    <span>Dashboard Admin</span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline-forest">
                        <i data-lucide="log-out"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-outline-forest">
                    <i data-lucide="shield-check"></i>
                    <span>Login Pengelola</span>
                </a>
            @endauth
            <button type="button" class="mobile-menu-btn" id="mobileMenuToggle" aria-label="Buka Menu">
                <i data-lucide="menu"></i>
            </button>
        </div>
    </div>
</header>
