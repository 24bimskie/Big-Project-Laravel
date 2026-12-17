<?php $__env->startSection('title', 'Detail Resep - ' . $resep->nama_resep); ?>
<?php $__env->startSection('page-title', 'Detail Resep Herbal'); ?>
<?php $__env->startSection('page-subtitle', 'Panduan lengkap bahan, cara pembuatan, dan keamanan penggunaan resep'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card">
        <div class="panel-card-header-simple mb-6">
            <div>
                <span class="badge-sage">
                    Tanaman Terkait: <?php echo e($resep->tanaman->nama_tanaman ?? 'Herbal Pilihan / Umum'); ?>

                </span>
                <h2 class="panel-card-title mt-2"><?php echo e($resep->nama_resep); ?></h2>
            </div>
            <div class="action-btn-group">
                <a href="<?php echo e(route('admin.resep.edit', $resep)); ?>" class="btn-outline-sm">
                    <i data-lucide="pencil"></i>
                    <span>Edit</span>
                </a>
                <a href="<?php echo e(route('admin.resep.index')); ?>" class="btn-outline-cream">
                    <i data-lucide="arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="detail-split-grid">
            <div>
                <img src="<?php echo e($resep->foto_url); ?>" alt="<?php echo e($resep->nama_resep); ?>" class="detail-photo">
            </div>
            <div class="stack-md">
                <?php if($resep->deskripsi): ?>
                    <div>
                        <span class="info-tile-label">Deskripsi Resep</span>
                        <p class="catalog-card-desc mt-1"><?php echo nl2br(e($resep->deskripsi)); ?></p>
                    </div>
                <?php endif; ?>

                <div class="highlight-box-sage">
                    <span class="info-tile-label">Daftar Bahan</span>
                    <p class="catalog-card-pre mt-1"><?php echo nl2br(e($resep->bahan)); ?></p>
                </div>

                <div>
                    <span class="info-tile-label">Cara Pembuatan</span>
                    <p class="catalog-card-pre mt-1"><?php echo nl2br(e($resep->cara_pembuatan)); ?></p>
                </div>

                <div class="highlight-box-amber">
                    <span class="amber-label"><i data-lucide="shield-alert"></i> Manfaat / Penggunaan Tradisional &amp; Keamanan</span>
                    <p class="amber-text mt-1"><?php echo nl2br(e($resep->manfaat_keamanan)); ?></p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\resep\show.blade.php ENDPATH**/ ?>