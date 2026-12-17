<header class="site-navbar">
    <div class="container-app navbar-inner">
        <a href="<?php echo e(route('home')); ?>" class="navbar-logo">
            <span class="logo-icon-box">
                <i data-lucide="sprout"></i>
            </span>
            <span class="logo-text-group">
                <span class="logo-title">andoherb</span>
                <span class="logo-subtitle">Sistem Informasi Edukasi Tanaman Obat</span>
            </span>
        </a>

        <nav class="navbar-links" id="visitorNavLinks">
            <a href="<?php echo e(route('home')); ?>" class="nav-link-item <?php echo e(($activeTab ?? '') === 'home' ? 'active' : ''); ?>">Home</a>
            <a href="<?php echo e(route('pengunjung.profil')); ?>" class="nav-link-item <?php echo e(($activeTab ?? '') === 'profil' ? 'active' : ''); ?>">Profil Desa</a>
            <a href="<?php echo e(route('pengunjung.tanaman')); ?>" class="nav-link-item <?php echo e(($activeTab ?? '') === 'tanaman' ? 'active' : ''); ?>">Tanaman Obat</a>
            <a href="<?php echo e(route('pengunjung.resep')); ?>" class="nav-link-item <?php echo e(($activeTab ?? '') === 'resep' ? 'active' : ''); ?>">Resep Herbal</a>
            <a href="<?php echo e(route('pengunjung.dana')); ?>" class="nav-link-item <?php echo e(($activeTab ?? '') === 'dana' ? 'active' : ''); ?>">Dana Desa</a>
        </nav>

        <div class="navbar-actions">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="btn-outline-forest">
                <i data-lucide="shield-check"></i>
                <span>Dashboard Admin</span>
            </a>
            <button type="button" class="mobile-menu-btn" id="mobileMenuToggle" aria-label="Buka Menu">
                <i data-lucide="menu"></i>
            </button>
        </div>
    </div>
</header>
<?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views/layouts/navbar.blade.php ENDPATH**/ ?>