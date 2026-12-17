<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'andoherb'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php echo $__env->make('layouts.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <?php if(request()->is('admin*')): ?>
        <div class="admin-shell">
            <?php echo $__env->make('layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <div class="admin-main-area">
                <header class="admin-topbar">
                    <div class="admin-topbar-left">
                        <button type="button" class="sidebar-toggle-btn" id="adminSidebarToggle" aria-label="Toggle Sidebar">
                            <i data-lucide="panel-left"></i>
                        </button>
                        <div>
                            <h1 class="admin-page-title"><?php echo $__env->yieldContent('page-title', 'Dashboard Admin'); ?></h1>
                            <p class="admin-page-sub"><?php echo $__env->yieldContent('page-subtitle', 'Pengelolaan data desa wisata & transparansi keuangan'); ?></p>
                        </div>
                    </div>
                    <div class="admin-topbar-right">
                        <span class="badge-sage">Mode Pengelola Desa</span>
                    </div>
                </header>

                <main class="admin-content">
                    <?php if(session('success')): ?>
                        <div class="alert-success" role="alert">
                            <i data-lucide="check-circle-2"></i>
                            <span><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>

                    <?php if($errors->any()): ?>
                        <div class="alert-error" role="alert">
                            <div class="alert-error-title">
                                <i data-lucide="alert-triangle"></i>
                                <span>Periksa kembali isian formulir berikut:</span>
                            </div>
                            <ul>
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php echo $__env->yieldContent('content'); ?>
                </main>
            </div>
        </div>
    <?php else: ?>
        <?php echo $__env->make('layouts.navbar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <main class="visitor-main">
            <?php if(session('success')): ?>
                <div class="container-app mt-4">
                    <div class="alert-success" role="alert">
                        <i data-lucide="check-circle-2"></i>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php echo $__env->make('layouts.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    <script src="<?php echo e(asset('js/script.js')); ?>"></script>
    <script>
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\layouts\app.blade.php ENDPATH**/ ?>