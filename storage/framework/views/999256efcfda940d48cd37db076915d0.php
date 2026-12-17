<aside class="admin-sidebar" id="adminSidebar">
    <div>
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i data-lucide="sprout"></i>
            </div>
            <div>
                <div class="sidebar-brand-title">Admin Desa Herbal</div>
                <div class="sidebar-brand-sub">Kelola Data &amp; Anggaran</div>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i data-lucide="layout-dashboard"></i>
                <span>Dashboard</span>
            </a>
            <a href="<?php echo e(route('admin.profil.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.profil.*') ? 'active' : ''); ?>">
                <i data-lucide="map-pinned"></i>
                <span>Kelola Profil Desa</span>
            </a>
            <a href="<?php echo e(route('admin.tanaman.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.tanaman.*') ? 'active' : ''); ?>">
                <i data-lucide="leaf"></i>
                <span>Kelola Tanaman Herbal</span>
            </a>
            <a href="<?php echo e(route('admin.resep.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.resep.*') ? 'active' : ''); ?>">
                <i data-lucide="book-open"></i>
                <span>Kelola Resep Herbal</span>
            </a>
            <a href="<?php echo e(route('admin.dana.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dana.*') ? 'active' : ''); ?>">
                <i data-lucide="wallet"></i>
                <span>Kelola Dana Desa</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <a href="<?php echo e(route('home')); ?>" class="sidebar-logout-btn">
            <i data-lucide="log-out"></i>
            <span>Keluar ke Halaman Utama</span>
        </a>
    </div>
</aside>
<?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\layouts\sidebar.blade.php ENDPATH**/ ?>