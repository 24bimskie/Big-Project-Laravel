<div class="top-utility-bar">
    <div class="container-app top-utility-inner">
        <div class="top-utility-brand">
            <span class="status-dot"></span>
            <span>Desa Wisata Edukasi Tanaman Herbal • Pusat Konservasi Biofarmaka</span>
        </div>
        <div class="top-utility-actions">
            <a href="{{ route('home') }}" class="utility-pill {{ !request()->is('admin*') ? 'is-active' : '' }}">
                Halaman Pengunjung
            </a>
            <a href="{{ route('admin.dashboard') }}" class="utility-pill {{ request()->is('admin*') ? 'is-active' : '' }}">
                Panel Admin
            </a>
        </div>
    </div>
</div>
