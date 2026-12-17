<?php $__env->startSection('title', 'Kelola Profil Desa'); ?>
<?php $__env->startSection('page-title', 'Kelola Profil Desa'); ?>
<?php $__env->startSection('page-subtitle', 'Kelola sejarah, deskripsi, lokasi, dan informasi penting Desa Wisata Herbal'); ?>

<?php $__env->startPush('styles'); ?>
    <link rel="stylesheet" href="<?php echo e(asset('css/andoherb-admin.css')); ?>">
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>

<!-- ======== HEADER HALAMAN ======== -->
<div class="ad-page-head">
    <div>
        <h2>Data Informasi Profil Desa - Ando Herb</h2>
        <p>Kelola sejarah, deskripsi, lokasi, dan informasi penting Desa Wisata Herbal</p>
    </div>
    <a href="<?php echo e(route('admin.profil.index', request()->except('edit'))); ?>#formProfil" class="ad-btn ad-btn-primary">
        <i data-lucide="plus"></i> Tambah Informasi
    </a>
</div>

<!-- ======== NOTIFIKASI ======== -->
<?php if(session('success')): ?>
    <div class="ad-alert ad-alert-success">
        <i data-lucide="circle-check"></i> <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="ad-alert ad-alert-error">
        <i data-lucide="circle-alert"></i>
        <div>
            <strong>Data belum bisa disimpan:</strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<!-- ======== FORM ======== -->
<section class="ad-card" id="formProfil">
    <div class="ad-card-head">
        <h3><?php echo e($editing ? 'Ubah Informasi Profil Desa' : 'Form Informasi Profil Desa'); ?></h3>
        <div class="ad-card-icons">
            <i data-lucide="square-pen"></i>
            <i data-lucide="plus"></i>
        </div>
    </div>

    <form method="POST"
          action="<?php echo e($editing ? route('admin.profil.update', $editing) : route('admin.profil.store')); ?>"
          enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php if($editing): ?>
            <?php echo method_field('PUT'); ?>
        <?php endif; ?>

        <div class="ad-form-grid">
            <div class="ad-field ad-area-nama">
                <label for="nama_desa">Nama Informasi</label>
                <input type="text" id="nama_desa" name="nama_desa" maxlength="150" required
                       placeholder="Contoh: Sejarah &amp; Asal-Usul Desa"
                       value="<?php echo e(old('nama_desa', $editing?->nama_desa)); ?>">
            </div>

            <div class="ad-field ad-area-desk">
                <label for="deskripsi_desa">Deskripsi</label>
                <textarea id="deskripsi_desa" name="deskripsi_desa" rows="1" required
                          placeholder="Tulis deskripsi singkat..."><?php echo e(old('deskripsi_desa', $editing?->deskripsi_desa)); ?></textarea>
            </div>

            <div class="ad-field ad-area-informasi">
                <label for="informasi_wisata">Informasi Wisata &amp; Fasilitas</label>
                <textarea id="informasi_wisata" name="informasi_wisata" rows="2"
                          placeholder="Tur kebun, workshop jamu, fasilitas, tiket, dan paket wisata..."><?php echo e(old('informasi_wisata', $editing?->informasi_wisata)); ?></textarea>
            </div>

            <div class="ad-field ad-area-foto">
                <label>Upload Foto Informasi</label>
                <label class="ad-upload" id="uploadZone" for="fotoInput">
                    <span class="ad-upload-preview" id="fotoPreview">
                        <?php if($editing && $editing->foto): ?>
                            <img src="<?php echo e($editing->foto_url); ?>" alt="Foto saat ini">
                        <?php else: ?>
                            <i data-lucide="image-plus"></i>
                        <?php endif; ?>
                    </span>
                    <span class="ad-upload-text">
                        <strong>Upload Foto Informasi</strong>
                        <small>Klik atau seret foto di sini<br>(JPG/PNG, maks 2MB)</small>
                    </span>
                </label>
                <input type="file" id="fotoInput" name="foto" accept="image/png,image/jpeg,image/webp" hidden>
            </div>

            <div class="ad-field ad-area-alamat">
                <label for="alamat">Lokasi / Alamat</label>
                <input type="text" id="alamat" name="alamat" maxlength="255" required
                       placeholder="Contoh: Dusun Krajan, RT 02 / RW 04"
                       value="<?php echo e(old('alamat', $editing?->alamat)); ?>">
            </div>

            <div class="ad-field ad-area-jarak">
                <label for="jarak_tempuh">Jarak Tempuh</label>
                <input type="text" id="jarak_tempuh" name="jarak_tempuh" maxlength="150" required
                       placeholder="Contoh: 45 Menit dari Pusat Kota / 22 km"
                       value="<?php echo e(old('jarak_tempuh', $editing?->jarak_tempuh)); ?>">
            </div>

            <div class="ad-field ad-area-jam">
                <label for="jam_operasional">Jam Operasional</label>
                <input type="text" id="jam_operasional" name="jam_operasional" maxlength="150"
                       placeholder="Contoh: Setiap hari, 07.30–16.30 WIB"
                       value="<?php echo e(old('jam_operasional', $editing?->jam_operasional)); ?>">
            </div>

            <div class="ad-field ad-area-maps">
                <label for="maps_url">Link Google Maps</label>
                <input type="url" id="maps_url" name="maps_url" maxlength="2048"
                       placeholder="https://maps.google.com/..."
                       value="<?php echo e(old('maps_url', $editing?->maps_url)); ?>">
            </div>

            <div class="ad-field ad-area-telepon">
                <label for="nomor_telepon">Nomor Telepon</label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" maxlength="30"
                       value="<?php echo e(old('nomor_telepon', $editing?->nomor_telepon)); ?>">
            </div>

            <div class="ad-field ad-area-email">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150"
                       value="<?php echo e(old('email', $editing?->email)); ?>">
            </div>

            <div class="ad-field ad-area-luas">
                <label for="luas_wilayah">Luas Wilayah</label>
                <input type="text" id="luas_wilayah" name="luas_wilayah" maxlength="100"
                       placeholder="Contoh: 4,5 Ha"
                       value="<?php echo e(old('luas_wilayah', $editing?->luas_wilayah)); ?>">
            </div>

            <div class="ad-field ad-area-penduduk">
                <label for="jumlah_penduduk">Jumlah Penduduk</label>
                <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" min="0"
                       value="<?php echo e(old('jumlah_penduduk', $editing?->jumlah_penduduk)); ?>">
            </div>

            <div class="ad-field ad-area-visi">
                <label for="visi_misi">Visi &amp; Misi</label>
                <textarea id="visi_misi" name="visi_misi" rows="2"
                          placeholder="Tuliskan visi dan misi pengelolaan desa wisata"><?php echo e(old('visi_misi', $editing?->visi_misi)); ?></textarea>
            </div>

            <div class="ad-field ad-area-utama">
                <label>
                    <input type="checkbox" name="is_utama" value="1"
                           <?php echo e(old('is_utama', $editing?->is_utama) ? 'checked' : ''); ?>>
                    Jadikan profil utama
                </label>
            </div>
        </div>

        <div class="ad-form-actions">
            <a href="<?php echo e(route('admin.profil.index', request()->except('edit'))); ?>" class="ad-btn ad-btn-light">Batal</a>
            <button type="submit" class="ad-btn ad-btn-primary">Simpan Data</button>
        </div>
    </form>
</section>

<!-- ======== TABEL ======== -->
<section class="ad-card ad-card-table">
    <div class="ad-card-head">
        <h3>Tabel Informasi Desa</h3>
    </div>

    <div class="ad-table-wrap">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Informasi</th>
                    <th>Deskripsi</th>
                    <th>Lokasi</th>
                    <th>Jarak Tempuh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $profils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="<?php echo e($editing && $editing->id === $p->id ? 'is-editing' : ''); ?>">
                        <td><?php echo e($profils->firstItem() + $loop->index); ?></td>
                        <td><img src="<?php echo e($p->foto_url); ?>" alt="<?php echo e($p->nama_desa); ?>" class="ad-thumb"></td>
                        <td><div class="ad-ellipsis ad-w-name"><?php echo e($p->nama_desa); ?></div></td>
                        <td><div class="ad-ellipsis ad-w-desc"><?php echo e($p->deskripsi_desa); ?></div></td>
                        <td><div class="ad-ellipsis ad-w-loc"><?php echo e($p->alamat); ?></div></td>
                        <td><div class="ad-ellipsis ad-w-dist"><?php echo e($p->jarak_tempuh ?: '-'); ?></div></td>
                        <td>
                            <div class="ad-actions">
                                <a href="<?php echo e(route('admin.profil.index', array_merge(request()->except('edit'), ['edit' => $p->id]))); ?>#formProfil"
                                   class="ad-btn-sm ad-btn-edit">
                                    <i data-lucide="pencil"></i> Edit
                                </a>

                                <form method="POST" action="<?php echo e(route('admin.profil.destroy', $p)); ?>"
                                      onsubmit="return confirm('Hapus data &quot;<?php echo e(addslashes($p->nama_desa)); ?>&quot;?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="ad-btn-sm ad-btn-delete">
                                        <i data-lucide="trash-2"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="ad-empty">Belum ada data informasi desa.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="ad-table-foot">
        <span>Menampilkan <?php echo e($profils->firstItem() ?? 0); ?>-<?php echo e($profils->lastItem() ?? 0); ?> dari <?php echo e($profils->total()); ?> data</span>

        <div class="ad-pagination">
            <?php if($profils->onFirstPage()): ?>
                <span class="ad-page ad-page-disabled"><i data-lucide="chevron-left"></i></span>
            <?php else: ?>
                <a href="<?php echo e($profils->previousPageUrl()); ?>" class="ad-page"><i data-lucide="chevron-left"></i></a>
            <?php endif; ?>

            <?php $__currentLoopData = $profils->getUrlRange(1, $profils->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($url); ?>" class="ad-page <?php echo e($page == $profils->currentPage() ? 'active' : ''); ?>"><?php echo e($page); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($profils->hasMorePages()): ?>
                <a href="<?php echo e($profils->nextPageUrl()); ?>" class="ad-page ad-page-next">Next <i data-lucide="chevron-right"></i></a>
            <?php else: ?>
                <span class="ad-page ad-page-next ad-page-disabled">Next <i data-lucide="chevron-right"></i></span>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    const fotoInput = document.getElementById('fotoInput');
    const fotoPreview = document.getElementById('fotoPreview');
    const uploadZone = document.getElementById('uploadZone');

    function tampilkanPreview() {
        const file = fotoInput.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2MB.');
            fotoInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            fotoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview foto">';
        };
        reader.readAsDataURL(file);
    }

    fotoInput.addEventListener('change', tampilkanPreview);

    ['dragenter', 'dragover'].forEach(evt =>
        uploadZone.addEventListener(evt, (e) => { e.preventDefault(); uploadZone.classList.add('dragover'); })
    );
    ['dragleave', 'drop'].forEach(evt =>
        uploadZone.addEventListener(evt, (e) => { e.preventDefault(); uploadZone.classList.remove('dragover'); })
    );
    uploadZone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files.length) {
            fotoInput.files = e.dataTransfer.files;
            tampilkanPreview();
        }
    });
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views/admin/profil/index.blade.php ENDPATH**/ ?>