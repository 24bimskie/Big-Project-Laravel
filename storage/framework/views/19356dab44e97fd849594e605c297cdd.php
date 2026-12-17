<?php $__env->startSection('title', 'Edit Transaksi Dana Desa - andoherb'); ?>
<?php $__env->startSection('page-title', 'Edit Transaksi Dana Desa'); ?>
<?php $__env->startSection('page-subtitle', 'Perbarui catatan tanggal, jenis, keterangan, atau nominal transaksi'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Transaksi #<?php echo e($dana->id); ?></h2>
                <p class="panel-card-sub">Perubahan akan langsung memperbarui perhitungan saldo akhir</p>
            </div>
            <a href="<?php echo e(route('admin.dana.index')); ?>" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="<?php echo e(route('admin.dana.update', $dana)); ?>" method="POST" class="app-form">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" value="<?php echo e(old('tanggal_transaksi', $dana->tanggal_transaksi->format('Y-m-d'))); ?>" class="form-control <?php $__errorArgs = ['tanggal_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['tanggal_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="form-error"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label for="jenis_transaksi" class="form-label">Jenis Transaksi <span class="req">*</span></label>
                    <select id="jenis_transaksi" name="jenis_transaksi" class="form-control <?php $__errorArgs = ['jenis_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="pemasukan" <?php echo e(old('jenis_transaksi', $dana->jenis_transaksi) === 'pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                        <option value="pengeluaran" <?php echo e(old('jenis_transaksi', $dana->jenis_transaksi) === 'pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
                    </select>
                    <?php $__errorArgs = ['jenis_transaksi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <span class="form-error"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="keterangan" class="form-label">Keterangan Transaksi <span class="req">*</span></label>
                <input type="text" id="keterangan" name="keterangan" value="<?php echo e(old('keterangan', $dana->keterangan)); ?>" class="form-control <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="form-error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="jumlah_dana" class="form-label">Jumlah Dana (Rp) <span class="req">*</span></label>
                <input type="number" id="jumlah_dana" name="jumlah_dana" value="<?php echo e(old('jumlah_dana', (float) $dana->jumlah_dana)); ?>" min="1" step="0.01" class="form-control <?php $__errorArgs = ['jumlah_dana'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <?php $__errorArgs = ['jumlah_dana'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="form-error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('admin.dana.index')); ?>" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\dana\edit.blade.php ENDPATH**/ ?>