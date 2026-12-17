<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Ando Herb</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/andoherb-admin.css') }}">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="ad-body">
<div class="ad-shell">

    <!-- ============ SIDEBAR ============ -->
    <aside class="ad-sidebar" id="adSidebar">
        <div class="ad-brand">
            <img src="{{ asset('images/logo.svg') }}" alt="Logo Ando Herb" class="ad-brand-img">
            <div class="ad-brand-text">
                <strong>ANDO HERB</strong>
                <span class="ad-badge">ADMIN PANEL</span>
            </div>
        </div>

        <nav class="ad-menu">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i data-lucide="layout-grid"></i> Dashboard
            </a>
            <a href="{{ route('admin.profil.index') }}" class="{{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
                <i data-lucide="building-2"></i> Kelola Profil Desa
            </a>
            <a href="{{ route('admin.tanaman.index') }}" class="{{ request()->routeIs('admin.tanaman.*') ? 'active' : '' }}">
                <i data-lucide="leaf"></i> Kelola Tanaman Obat
            </a>
            <a href="{{ route('admin.resep.index') }}" class="{{ request()->routeIs('admin.resep.*') ? 'active' : '' }}">
                <i data-lucide="soup"></i> Kelola Resep Herbal
            </a>
            <a href="{{ route('admin.dana.index') }}" class="{{ request()->routeIs('admin.dana.*') ? 'active' : '' }}">
                <i data-lucide="banknote"></i> Kelola Dana Desa
            </a>
        </nav>

        <div class="ad-sidebar-bottom">
            <div class="ad-usercard">
                <span class="ad-avatar"><i data-lucide="user"></i></span>
                <div class="ad-usercard-text">
                    <strong>Admin Desa</strong>
                    <small>Super Admin</small>
                </div>
                <i data-lucide="chevrons-up-down" class="ad-usercard-icon"></i>
            </div>

            <a href="{{ route('home') }}" class="ad-logout">
                <i data-lucide="log-out"></i> Logout
            </a>
        </div>
    </aside>

    <div class="ad-overlay" id="adOverlay"></div>

    <!-- ============ MAIN ============ -->
    <div class="ad-main">
        <header class="ad-topbar">
            <button type="button" class="ad-menu-btn" id="adMenuBtn" aria-label="Buka menu">
                <i data-lucide="menu"></i>
            </button>

            <div class="ad-crumb">
                <small>Admin / @yield('breadcrumb')</small>
                <h1>@yield('page_title')</h1>
            </div>

            <div class="ad-top-actions">
                <form method="GET" action="{{ route('admin.profil.index') }}" class="ad-search">
                    <i data-lucide="search"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari informasi desa...">
                </form>

                <button type="button" class="ad-icon-btn" aria-label="Notifikasi">
                    <i data-lucide="bell"></i>
                </button>

                <div class="ad-date">
                    <i data-lucide="calendar"></i>
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('d M Y') }}
                </div>

                <div class="ad-user">
                    <span class="ad-avatar"><i data-lucide="user"></i></span>
                    <div class="ad-user-text">
                        <strong>Admin Desa</strong>
                        <small>Super Admin</small>
                    </div>
                </div>
            </div>
        </header>

        <main class="ad-content">
            @yield('content')
        </main>
    </div>
</div>

<script>
    if (typeof lucide !== 'undefined') { lucide.createIcons(); }

    const adSidebar = document.getElementById('adSidebar');
    const adOverlay = document.getElementById('adOverlay');
    const adMenuBtn = document.getElementById('adMenuBtn');

    function toggleSidebar(open) {
        adSidebar.classList.toggle('open', open);
        adOverlay.classList.toggle('show', open);
    }
    adMenuBtn?.addEventListener('click', () => toggleSidebar(!adSidebar.classList.contains('open')));
    adOverlay?.addEventListener('click', () => toggleSidebar(false));
</script>
@stack('scripts')
</body>
</html>