<aside class="admin-sidebar" id="adminSidebar">
    <div>
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i data-lucide="sprout"></i>
            </div>
            <div>
                <div class="sidebar-brand-title">Pengelola Desa</div>
                <div class="sidebar-brand-sub">Kelola Data &amp; Anggaran</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('admin.profil.index') }}" class="sidebar-link {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                <i data-lucide="map-pinned"></i>
                <span>Kelola Profil Desa</span>
            </a>
            <a href="{{ route('admin.galeri.index') }}" class="sidebar-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}">
                <i data-lucide="images"></i>
                <span>Kelola Galeri Desa</span>
            </a>
            <a href="{{ route('admin.tanaman.index') }}" class="sidebar-link {{ request()->routeIs('admin.tanaman.*') ? 'active' : '' }}">
                <i data-lucide="leaf"></i>
                <span>Kelola Tanaman Herbal</span>
            </a>
            <a href="{{ route('admin.resep.index') }}" class="sidebar-link {{ request()->routeIs('admin.resep.*') ? 'active' : '' }}">
                <i data-lucide="book-open"></i>
                <span>Kelola Resep Herbal</span>
            </a>
            <a href="{{ route('admin.dana.index') }}" class="sidebar-link {{ request()->routeIs('admin.dana.*') ? 'active' : '' }}">
                <i data-lucide="wallet"></i>
                <span>Kelola Dana Desa</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <i data-lucide="log-out"></i>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
