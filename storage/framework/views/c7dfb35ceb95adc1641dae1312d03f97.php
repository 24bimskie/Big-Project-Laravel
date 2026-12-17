<?php $__env->startSection('title', 'Kelola Resep Herbal - andoherb'); ?>
<?php $__env->startSection('page-title', 'Kelola Resep Herbal'); ?>
<?php $__env->startSection('page-subtitle', 'Kelola resep olahan tradisional, bahan, cara pembuatan, keamanan, dan foto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Resep Herbal</h2>
                <p class="panel-card-sub">Total <?php echo e($reseps->count()); ?> resep olahan herbal tercatat di database</p>
            </div>
            <a href="<?php echo e(route('admin.resep.create')); ?>" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Resep</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Resep</th>
                        <th>Tanaman Herbal Utama</th>
                        <th>Manfaat / Keamanan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $reseps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <img src="<?php echo e($resep->foto_url); ?>" alt="<?php echo e($resep->nama_resep); ?>" class="table-thumb">
                            </td>
                            <td>
                                <div class="font-bold text-forest"><?php echo e($resep->nama_resep); ?></div>
                                <?php if($resep->deskripsi): ?>
                                    <p class="cell-clamp-2 text-sm text-muted mt-1"><?php echo e($resep->deskripsi); ?></p>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($resep->tanaman): ?>
                                    <span class="badge-sage"><?php echo e($resep->tanaman->nama_tanaman); ?></span>
                                <?php else: ?>
                                    <span class="pill-neutral">Tanaman Terhapus / Umum</span>
                                <?php endif; ?>
                            </td>
                            <td class="cell-wide">
                                <p class="cell-clamp-2"><?php echo e($resep->manfaat_keamanan); ?></p>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="<?php echo e(route('admin.resep.show', $resep)); ?>" class="btn-outline-sm" title="Detail">
                                        <i data-lucide="eye"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="<?php echo e(route('admin.resep.edit', $resep)); ?>" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="<?php echo e(route('admin.resep.destroy', $resep)); ?>" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus resep <?php echo e($resep->nama_resep); ?>?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn-danger-sm" title="Hapus">
                                            <i data-lucide="trash-2"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Belum ada data resep herbal. Klik tombol <strong>Tambah Resep</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\resep\index.blade.php ENDPATH**/ ?>