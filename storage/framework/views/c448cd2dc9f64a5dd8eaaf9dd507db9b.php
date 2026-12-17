<div class="top-utility-bar">
    <div class="container-app top-utility-inner">
        <div class="top-utility-brand">
            <span class="status-dot"></span>
            <span>Desa Wisata Edukasi Tanaman Herbal • Pusat Konservasi Biofarmaka</span>
        </div>
        <div class="top-utility-actions">
            <a href="<?php echo e(route('home')); ?>" class="utility-pill <?php echo e(!request()->is('admin*') ? 'is-active' : ''); ?>">
                Halaman Pengunjung
            </a>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="utility-pill <?php echo e(request()->is('admin*') ? 'is-active' : ''); ?>">
                Panel Admin
            </a>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views/layouts/header.blade.php ENDPATH**/ ?>