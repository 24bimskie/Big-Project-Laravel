<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'andoherb - Desa Wisata Edukasi Tanaman Herbal'); ?></title>
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/logo.svg')); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/sidewi.css')); ?>">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="sd-body">

    <!-- NAVBAR -->
    <header class="sd-navbar">
        <div class="sd-container sd-navbar-inner">
            <a href="<?php echo e(route('home')); ?>" class="sd-logo">
                <img src="<?php echo e(asset('images/logo.svg')); ?>" alt="Logo andoherb" class="sd-logo-img">
                <span class="sd-logo-text">ANDOHERB</span>
            </a>

            <nav class="sd-nav-links" id="sdNavLinks">
                <a href="<?php echo e(route('home')); ?>" class="<?php echo e(($activeTab ?? '') === 'home' ? 'active' : ''); ?>">Beranda</a>
                <a href="<?php echo e(route('pengunjung.profil')); ?>" class="<?php echo e(($activeTab ?? '') === 'profil' ? 'active' : ''); ?>">Profil Desa</a>
                <a href="<?php echo e(route('pengunjung.tanaman')); ?>" class="<?php echo e(($activeTab ?? '') === 'tanaman' ? 'active' : ''); ?>">Tanaman Obat</a>
                <a href="<?php echo e(route('pengunjung.resep')); ?>" class="<?php echo e(($activeTab ?? '') === 'resep' ? 'active' : ''); ?>">Resep Herbal</a>
                <a href="<?php echo e(route('pengunjung.dana')); ?>" class="<?php echo e(($activeTab ?? '') === 'dana' ? 'active' : ''); ?>">Dana Desa</a>
                <a href="<?php echo e(route('home')); ?>#profil">Galeri Wisata</a>
                <a href="<?php echo e(route('home')); ?>#lokasi">Kontak</a>

                <!-- Tombol versi mobile -->
                <div class="sd-nav-actions-mobile">
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="sd-btn sd-btn-green">Masuk Admin</a>
                    <a href="<?php echo e(route('home')); ?>#lokasi" class="sd-btn sd-btn-outline">Hubungi Kami</a>
                </div>
            </nav>

            <div class="sd-nav-actions">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="sd-btn sd-btn-green">Masuk Admin</a>
                <a href="<?php echo e(route('home')); ?>#lokasi" class="sd-btn sd-btn-outline">Hubungi Kami</a>
            </div>

            <button type="button" class="sd-menu-btn" id="sdMenuBtn" aria-label="Buka menu">
                <i data-lucide="menu"></i>
            </button>
        </div>
    </header>

    <main>
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="sd-footer">
        <div class="sd-container">
            &copy; <?php echo e(date('Y')); ?> Desa Wisata Herbal Mandiri. Hak Cipta Dilindungi
        </div>
    </footer>

    <script>
        if (typeof lucide !== 'undefined') { lucide.createIcons(); }

        const sdMenuBtn = document.getElementById('sdMenuBtn');
        const sdNavLinks = document.getElementById('sdNavLinks');
        if (sdMenuBtn && sdNavLinks) {
            sdMenuBtn.addEventListener('click', () => sdNavLinks.classList.toggle('open'));
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\layouts\sidewi.blade.php ENDPATH**/ ?>