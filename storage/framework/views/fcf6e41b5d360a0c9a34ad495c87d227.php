<?php $__env->startSection('title', 'Kelola Tanaman Herbal - andoherb'); ?>
<?php $__env->startSection('page-title', 'Kelola Tanaman Herbal'); ?>
<?php $__env->startSection('page-subtitle', 'Kelola katalog tanaman obat, nama ilmiah, kategori, manfaat, dan foto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Tanaman Herbal</h2>
                <p class="panel-card-sub">Total <?php echo e($tanamans->count()); ?> tanaman obat tercatat di database</p>
            </div>
            <a href="<?php echo e(route('admin.tanaman.create')); ?>" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Tanaman</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama &amp; Nama Ilmiah</th>
                        <th>Kategori</th>
                        <th>Manfaat &amp; Penggunaan</th>
                        <th>Resep Terkait</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $tanamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanaman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td>
                                <img src="<?php echo e($tanaman->foto_url); ?>" alt="<?php echo e($tanaman->nama_tanaman); ?>" class="table-thumb">
                            </td>
                            <td>
                                <div class="font-bold text-forest"><?php echo e($tanaman->nama_tanaman); ?></div>
                                <div class="italic text-muted text-sm"><?php echo e($tanaman->nama_ilmiah); ?></div>
                            </td>
                            <td>
                                <span class="badge-sage"><?php echo e($tanaman->kategori); ?></span>
                            </td>
                            <td class="cell-wide">
                                <p class="cell-clamp-2"><?php echo e($tanaman->manfaat); ?></p>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="pill-neutral"><?php echo e($tanaman->reseps_count); ?> Resep</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="<?php echo e(route('admin.tanaman.show', $tanaman)); ?>" class="btn-outline-sm" title="Detail">
                                        <i data-lucide="eye"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="<?php echo e(route('admin.tanaman.edit', $tanaman)); ?>" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="<?php echo e(route('admin.tanaman.destroy', $tanaman)); ?>" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus tanaman <?php echo e($tanaman->nama_tanaman); ?>? Resep terkait akan tetap aman.')">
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
                            <td colspan="6" class="text-center py-8 text-muted">
                                Belum ada data tanaman herbal. Klik tombol <strong>Tambah Tanaman</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views/admin/tanaman/index.blade.php ENDPATH**/ ?>