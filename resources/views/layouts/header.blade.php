<div class="top-utility-bar">
    <div class="container-app top-utility-inner">
        <div class="top-utility-actions">
            <a href="{{ route('home') }}" class="utility-pill {{ !request()->is('admin*') ? 'is-active' : '' }}">
                Halaman Pengunjung
            </a>
            <a href="{{ route('admin.dashboard') }}" class="utility-pill {{ request()->is('admin*') ? 'is-active' : '' }}">
                Halaman Pengelola
            </a>
        </div>
    </div>
</div>
