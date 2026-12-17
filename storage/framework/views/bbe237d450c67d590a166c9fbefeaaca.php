<?php $__env->startSection('title', 'Tambah Transaksi Dana Desa - andoherb'); ?>
<?php $__env->startSection('page-title', 'Tambah Transaksi Dana Desa'); ?>
<?php $__env->startSection('page-subtitle', 'Catat transaksi pemasukan atau pengeluaran anggaran desa wisata'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Formulir Transaksi Dana Desa</h2>
                <p class="panel-card-sub">Total pemasukan, pengeluaran, dan saldo akhir akan diperbarui otomatis</p>
            </div>
            <a href="<?php echo e(route('admin.dana.index')); ?>" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="<?php echo e(route('admin.dana.store')); ?>" method="POST" class="app-form">
            <?php echo csrf_field(); ?>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" value="<?php echo e(old('tanggal_transaksi', date('Y-m-d'))); ?>" class="form-control <?php $__errorArgs = ['tanggal_transaksi'];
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
                        <option value="pemasukan" <?php echo e(old('jenis_transaksi') === 'pemasukan' ? 'selected' : ''); ?>>Pemasukan</option>
                        <option value="pengeluaran" <?php echo e(old('jenis_transaksi') === 'pengeluaran' ? 'selected' : ''); ?>>Pengeluaran</option>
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
                <input type="text" id="keterangan" name="keterangan" value="<?php echo e(old('keterangan')); ?>" class="form-control <?php $__errorArgs = ['keterangan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: Alokasi Dana Desa Tahap I atau Pembelian Bibit Temulawak & Jahe" required>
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
                <input type="number" id="jumlah_dana" name="jumlah_dana" value="<?php echo e(old('jumlah_dana')); ?>" min="1" step="0.01" class="form-control <?php $__errorArgs = ['jumlah_dana'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="Contoh: 15000000" required>
                <span class="form-hint">Masukkan nominal angka rupiah tanpa titik atau koma pemisah ribuan.</span>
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
                    <span>Simpan Transaksi</span>
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\dana\create.blade.php ENDPATH**/ ?>