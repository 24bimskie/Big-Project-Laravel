<?php $__env->startSection('title', 'Edit Profil Desa - andoherb'); ?>
<?php $__env->startSection('page-title', 'Edit Profil Desa'); ?>
<?php $__env->startSection('page-subtitle', 'Perbarui informasi desa wisata, lokasi, jarak tempuh, dan foto'); ?>

<?php $__env->startSection('content'); ?>
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Data: <?php echo e($profil->nama_desa); ?></h2>
                <p class="panel-card-sub">Perubahan akan langsung tampil pada halaman pengunjung</p>
            </div>
            <a href="<?php echo e(route('admin.profil.index')); ?>" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="<?php echo e(route('admin.profil.update', $profil)); ?>" method="POST" enctype="multipart/form-data" class="app-form">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <div class="form-group">
                <label for="nama_desa" class="form-label">Nama Desa Wisata <span class="req">*</span></label>
                <input type="text" id="nama_desa" name="nama_desa" value="<?php echo e(old('nama_desa', $profil->nama_desa)); ?>" class="form-control <?php $__errorArgs = ['nama_desa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                <?php $__errorArgs = ['nama_desa'];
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

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat / Lokasi <span class="req">*</span></label>
                    <input type="text" id="alamat" name="alamat" value="<?php echo e(old('alamat', $profil->alamat)); ?>" class="form-control <?php $__errorArgs = ['alamat'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['alamat'];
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
                    <label for="jarak_tempuh" class="form-label">Jarak Tempuh <span class="req">*</span></label>
                    <input type="text" id="jarak_tempuh" name="jarak_tempuh" value="<?php echo e(old('jarak_tempuh', $profil->jarak_tempuh)); ?>" class="form-control <?php $__errorArgs = ['jarak_tempuh'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                    <?php $__errorArgs = ['jarak_tempuh'];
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

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jam_operasional" class="form-label">Jam Operasional</label>
                    <input type="text" id="jam_operasional" name="jam_operasional" value="<?php echo e(old('jam_operasional', $profil->jam_operasional)); ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="maps_url" class="form-label">Link Google Maps</label>
                    <input type="url" id="maps_url" name="maps_url" value="<?php echo e(old('maps_url', $profil->maps_url)); ?>" class="form-control">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                    <input type="text" id="nomor_telepon" name="nomor_telepon" value="<?php echo e(old('nomor_telepon', $profil->nomor_telepon)); ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Desa</label>
                    <input type="email" id="email" name="email" value="<?php echo e(old('email', $profil->email)); ?>" class="form-control">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="luas_wilayah" class="form-label">Luas Wilayah</label>
                    <input type="text" id="luas_wilayah" name="luas_wilayah" value="<?php echo e(old('luas_wilayah', $profil->luas_wilayah)); ?>" class="form-control">
                </div>
                <div class="form-group">
                    <label for="jumlah_penduduk" class="form-label">Jumlah Penduduk</label>
                    <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" value="<?php echo e(old('jumlah_penduduk', $profil->jumlah_penduduk)); ?>" class="form-control" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="visi_misi" class="form-label">Visi &amp; Misi</label>
                <textarea id="visi_misi" name="visi_misi" rows="3" class="form-control"><?php echo e(old('visi_misi', $profil->visi_misi)); ?></textarea>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="is_utama" value="1" <?php echo e(old('is_utama', $profil->is_utama) ? 'checked' : ''); ?>>
                    Jadikan profil utama
                </label>
            </div>

            <div class="form-group">
                <label for="deskripsi_desa" class="form-label">Deskripsi Desa <span class="req">*</span></label>
                <textarea id="deskripsi_desa" name="deskripsi_desa" rows="4" class="form-control <?php $__errorArgs = ['deskripsi_desa'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('deskripsi_desa', $profil->deskripsi_desa)); ?></textarea>
                <?php $__errorArgs = ['deskripsi_desa'];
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
                <label for="informasi_wisata" class="form-label">Informasi Wisata &amp; Fasilitas</label>
                <textarea id="informasi_wisata" name="informasi_wisata" rows="3" class="form-control <?php $__errorArgs = ['informasi_wisata'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"><?php echo e(old('informasi_wisata', $profil->informasi_wisata)); ?></textarea>
                <?php $__errorArgs = ['informasi_wisata'];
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
                <label for="foto" class="form-label">Ganti Foto Desa Wisata</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" onchange="previewImage(this, 'editProfilPreview')">
                <span class="form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 2 MB.</span>
                <?php $__errorArgs = ['foto'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="form-error"><?php echo e($message); ?></span>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                <div class="mt-3 flex-gap-md">
                    <div>
                        <span class="form-hint block mb-1">Foto Saat Ini:</span>
                        <img src="<?php echo e($profil->foto_url); ?>" alt="<?php echo e($profil->nama_desa); ?>" class="upload-preview">
                    </div>
                    <div>
                        <span class="form-hint block mb-1">Pratinjau Foto Baru:</span>
                        <img id="editProfilPreview" src="#" alt="Pratinjau Foto Baru" class="upload-preview hidden">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?php echo e(route('admin.profil.index')); ?>" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\profil\edit.blade.php ENDPATH**/ ?>