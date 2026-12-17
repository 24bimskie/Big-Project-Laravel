<?php $__env->startSection('title', 'Detail Tanaman - ' . $tanaman->nama_tanaman); ?>
<?php $__env->startSection('page-title', 'Detail Tanaman Herbal'); ?>
<?php $__env->startSection('page-subtitle', 'Informasi lengkap tanaman obat dan daftar resep herbal terkait'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card">
        <div class="panel-card-header-simple mb-6">
            <div class="flex-gap-sm align-center">
                <span class="badge-sage"><?php echo e($tanaman->kategori); ?></span>
                <h2 class="panel-card-title"><?php echo e($tanaman->nama_tanaman); ?></h2>
                <span class="italic text-muted">(<?php echo e($tanaman->nama_ilmiah); ?>)</span>
            </div>
            <div class="action-btn-group">
                <a href="<?php echo e(route('admin.tanaman.edit', $tanaman)); ?>" class="btn-outline-sm">
                    <i data-lucide="pencil"></i>
                    <span>Edit</span>
                </a>
                <a href="<?php echo e(route('admin.tanaman.index')); ?>" class="btn-outline-cream">
                    <i data-lucide="arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="detail-split-grid">
            <div>
                <img src="<?php echo e($tanaman->foto_url); ?>" alt="<?php echo e($tanaman->nama_tanaman); ?>" class="detail-photo">
            </div>
            <div class="stack-md">
                <div>
                    <span class="info-tile-label">Deskripsi Tanaman</span>
                    <p class="catalog-card-desc mt-1"><?php echo nl2br(e($tanaman->deskripsi)); ?></p>
                </div>

                <div class="highlight-box-sage">
                    <span class="info-tile-label">Manfaat &amp; Khasiat Tradisional</span>
                    <p class="catalog-card-benefit mt-1"><?php echo nl2br(e($tanaman->manfaat)); ?></p>
                </div>

                <div>
                    <span class="info-tile-label">Cara Penggunaan</span>
                    <p class="catalog-card-desc mt-1"><?php echo nl2br(e($tanaman->cara_penggunaan ?? 'Belum dicantumkan petunjuk penggunaan khusus.')); ?></p>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-top-cream">
            <h3 class="panel-card-title mb-3">Resep Herbal Terkait (<?php echo e($tanaman->reseps->count()); ?>)</h3>
            <?php if($tanaman->reseps->isEmpty()): ?>
                <p class="text-muted text-sm">Belum ada resep herbal yang dihubungkan dengan tanaman ini.</p>
            <?php else: ?>
                <div class="related-list">
                    <?php $__currentLoopData = $tanaman->reseps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resepItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('admin.resep.show', $resepItem)); ?>" class="related-chip-link">
                            <i data-lucide="book-open"></i>
                            <span><?php echo e($resepItem->nama_resep); ?></span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\tanaman\show.blade.php ENDPATH**/ ?>