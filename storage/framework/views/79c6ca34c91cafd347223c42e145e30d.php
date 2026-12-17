<?php $__env->startSection('title', 'andoherb'); ?>

<?php $__env->startSection('content'); ?>

<?php if(($activeTab ?? 'home') === 'home'): ?>
    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="hero-bg">
            <img src="https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1800&q=80" alt="Perkebunan Tanaman Herbal Desa Wisata">
            <div class="hero-overlay"></div>
        </div>

        <div class="container-app hero-content-wrap">
            <div class="hero-text-box">
                <span class="hero-badge">
                    <i data-lucide="leaf"></i>
                    Agrowisata &amp; Konservasi Biofarmaka
                </span>
                <h1 class="hero-title">Jelajahi Desa Wisata Edukasi Tanaman Herbal</h1>
                <p class="hero-subtitle">
                    Temukan kekayaan ratusan spesies tanaman obat nusantara, pelajari teknik budidaya organik serta pengolahan jamu tradisional langsung dari petani dan peramu lokal.
                </p>
                <div class="hero-actions">
                    <a href="<?php echo e(route('pengunjung.tanaman')); ?>" class="btn-sage-solid">
                        <i data-lucide="search"></i>
                        <span>Jelajahi Tanaman Herbal</span>
                    </a>
                    <a href="<?php echo e(route('pengunjung.profil')); ?>" class="btn-glass-light">
                        <span>Kenali Desa Kami</span>
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Statistik Ringkas dari Database -->
            <div class="hero-stats-grid">
                <div class="hero-stat-card">
                    <span class="hero-stat-value"><?php echo e($totalTanaman); ?> Jenis</span>
                    <span class="hero-stat-label">Koleksi Tanaman Obat Terdata</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value"><?php echo e($totalResep); ?> Resep</span>
                    <span class="hero-stat-label">Ramuan Herbal Terstandar</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value"><?php echo e($profilUtama->luas_wilayah ?? '4,5 Ha'); ?></span>
                    <span class="hero-stat-label">Luas Kebun Edukasi Organik</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value">100%</span>
                    <span class="hero-stat-label">Transparansi Dana Desa</span>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN PROFIL & SEJARAH DESA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Tentang Kami</span>
                    <h2 class="section-heading">Profil &amp; Sejarah Desa Wisata</h2>
                </div>
                <a href="<?php echo e(route('pengunjung.profil')); ?>" class="link-arrow-forest">
                    <span>Lihat Profil Selengkapnya</span>
                    <i data-lucide="arrow-up-right"></i>
                </a>
            </div>

            <?php if($profils->isEmpty()): ?>
                <div class="empty-state-card">
                    <p class="empty-state-title">Belum ada data profil desa</p>
                    <p class="empty-state-sub">Silakan tambahkan informasi profil desa melalui Panel Admin.</p>
                </div>
            <?php else: ?>
                <div class="grid-2-col">
                    <?php $__currentLoopData = $profils->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="card-editorial">
                            <div class="card-editorial-img">
                                <img src="<?php echo e($profil->foto_url); ?>" alt="<?php echo e($profil->nama_desa); ?>">
                            </div>
                            <div class="card-editorial-body">
                                <div>
                                    <h3 class="card-editorial-title"><?php echo e($profil->nama_desa); ?></h3>
                                    <p class="card-editorial-text"><?php echo e(\Illuminate\Support\Str::limit($profil->deskripsi_desa, 220)); ?></p>
                                </div>
                                <div class="card-editorial-meta">
                                    <div class="meta-line">
                                        <i data-lucide="map-pin"></i>
                                        <span><?php echo e($profil->alamat); ?></span>
                                    </div>
                                    <div class="meta-line meta-strong">
                                        <i data-lucide="navigation"></i>
                                        <span>Jarak Tempuh: <?php echo e($profil->jarak_tempuh); ?></span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- INFORMASI LOKASI, ALAMAT & JARAK TEMPUH -->
    <?php $utama = $profils->first(); ?>
    <section class="section-sage-tinted">
        <div class="container-app">
            <div class="location-highlight-box">
                <div class="location-info-col">
                    <span class="badge-sage">
                        <i data-lucide="compass"></i> Akses &amp; Lokasi Kunjungan
                    </span>
                    <h2 class="section-heading">Kunjungi Kebun Edukasi Kami</h2>
                    <p class="section-desc">
                        <?php echo e($utama->informasi_wisata ?? 'Kawasan agrowisata tanaman biofarmaka berhawa sejuk yang dilengkapi kebun percontohan, laboratorium simplisia, dan pendopo edukasi masyarakat.'); ?>

                    </p>
                    <div class="location-detail-cards">
                        <div class="info-tile">
                            <i data-lucide="map-pin"></i>
                            <div>
                                <span class="info-tile-label">Alamat Lengkap</span>
                                <p class="info-tile-value"><?php echo e($utama->alamat ?? 'Jl. Raya Wisata Herbal Km. 12, Desa Edukasi Asri'); ?></p>
                                <?php if($utama && $utama->maps_url): ?>
                                    <a href="<?php echo e($utama->maps_url); ?>" target="_blank" rel="noopener" class="link-arrow-forest">
                                        <span>Buka di Google Maps</span>
                                        <i data-lucide="external-link"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="grid-2-col-tight">
                            <div class="info-tile">
                                <i data-lucide="car"></i>
                                <div>
                                    <span class="info-tile-label">Jarak Tempuh</span>
                                    <p class="info-tile-value"><?php echo e($utama->jarak_tempuh ?? '± 45 Menit dari Pusat Kota'); ?></p>
                                </div>
                            </div>
                            <div class="info-tile">
                                <i data-lucide="clock"></i>
                                <div>
                                    <span class="info-tile-label">Jam Operasional</span>
                                    <p class="info-tile-value"><?php echo e($utama->jam_operasional ?? 'Setiap Hari, 07.30 – 16.30 WIB'); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="location-visual-col">
                    <div class="location-banner-card" style="background-image: linear-gradient(to top, rgba(15,36,25,0.88), rgba(22,51,36,0.35)), url('<?php echo e($utama ? $utama->foto_url : 'https://images.unsplash.com/photo-1501854140801-50d01698950b?auto=format&fit=crop&w=1000&q=80'); ?>');">
                        <span class="coord-pill">
                            <i data-lucide="navigation-2"></i>
                            Desa Wisata Edukasi Tanaman Herbal
                        </span>
                        <div>
                            <h3 class="location-banner-title">Rute Wisatawan &amp; Rombongan</h3>
                            <p class="location-banner-sub">Tersedia area parkir luas, pendopo pertemuan edukasi, kebun pembibitan organik, dan pemandu lokal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI FOTO DESA WISATA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="section-header-center">
                <span class="section-eyebrow">Dokumentasi Kegiatan</span>
                <h2 class="section-heading">Galeri Desa Wisata Herbal</h2>
                <p class="section-desc">Suasana kebun biofarmaka, praktik panen rimpang, dan lokakarya pengolahan jamu tradisional bersama warga desa.</p>
            </div>

            <div class="gallery-grid">
                <div class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=700&q=80" alt="Pembibitan Tanaman TOGA">
                    <div class="gallery-caption">
                        <h4>Pembibitan Tanaman TOGA</h4>
                        <span>Kebun Pembibitan Blok A</span>
                    </div>
                </div>
                <div class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=700&q=80" alt="Edukasi Racik Wedang Herbal">
                    <div class="gallery-caption">
                        <h4>Edukasi Racik Wedang Herbal</h4>
                        <span>Pendopo Kelompok Tani</span>
                    </div>
                </div>
                <div class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1615485290382-441e4d049cb5?auto=format&fit=crop&w=700&q=80" alt="Panen Raya Rimpang">
                    <div class="gallery-caption">
                        <h4>Panen Raya Rimpang</h4>
                        <span>Lahan Organik Desa</span>
                    </div>
                </div>
                <div class="gallery-card">
                    <img src="https://images.unsplash.com/photo-1515586000433-45406d8e6662?auto=format&fit=crop&w=700&q=80" alt="Sortasi Daun Herbal Segar">
                    <div class="gallery-caption">
                        <h4>Sortasi Daun Herbal Segar</h4>
                        <span>Rumah Produksi Simplisia</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

<?php elseif($activeTab === 'profil'): ?>
    <!-- HALAMAN PROFIL DESA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Profil Wilayah &amp; Sejarah</span>
                <h1 class="page-main-title">Profil Desa Wisata Edukasi Tanaman Herbal</h1>
                <p class="section-desc">Mengenal sejarah berdirinya sentra konservasi tanaman biofarmaka, lokasi wilayah, estimasi jarak tempuh, dan fasilitas wisata edukasi.</p>
            </div>

            <?php if($profils->isEmpty()): ?>
                <div class="empty-state-card">
                    <p class="empty-state-title">Data profil desa belum tersedia</p>
                    <p class="empty-state-sub">Silakan tambahkan informasi melalui menu Kelola Profil Desa pada Panel Admin.</p>
                </div>
            <?php else: ?>
                <div class="stack-lg">
                    <?php $__currentLoopData = $profils; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $profil): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="profile-horizontal-card">
                            <div class="profile-horizontal-img">
                                <img src="<?php echo e($profil->foto_url); ?>" alt="<?php echo e($profil->nama_desa); ?>">
                            </div>
                            <div class="profile-horizontal-body">
                                <div>
                                    <span class="badge-sage">Profil #<?php echo e($index + 1); ?></span>
                                    <h2 class="card-editorial-title mt-2"><?php echo e($profil->nama_desa); ?></h2>
                                    <p class="card-editorial-text"><?php echo nl2br(e($profil->deskripsi_desa)); ?></p>

                                    <?php if($profil->informasi_wisata): ?>
                                        <div class="highlight-box-sage mt-4">
                                            <span class="info-tile-label">Informasi Wisata &amp; Fasilitas</span>
                                            <p class="info-tile-value"><?php echo nl2br(e($profil->informasi_wisata)); ?></p>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="grid-2-col-tight pt-4 border-top-cream">
                                    <div class="info-tile">
                                        <i data-lucide="map-pin"></i>
                                        <div>
                                            <span class="info-tile-label">Alamat / Lokasi</span>
                                            <p class="info-tile-value"><?php echo e($profil->alamat); ?></p>
                                        </div>
                                    </div>
                                    <div class="info-tile">
                                        <i data-lucide="navigation"></i>
                                        <div>
                                            <span class="info-tile-label">Jarak Tempuh</span>
                                            <p class="info-tile-value"><?php echo e($profil->jarak_tempuh); ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php elseif($activeTab === 'tanaman'): ?>
    <!-- HALAMAN TANAMAN OBAT -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Katalog Biofarmaka</span>
                <h1 class="page-main-title">Katalog Tanaman Obat Desa</h1>
                <p class="section-desc">Telusuri koleksi tanaman herbal berdasarkan nama tanaman, nama ilmiah, maupun kategori bagian yang dimanfaatkan.</p>
            </div>

            <form method="GET" action="<?php echo e(route('pengunjung.tanaman')); ?>" class="filter-bar-card">
                <div class="filter-input-group">
                    <i data-lucide="search"></i>
                    <input type="text" name="q" value="<?php echo e($searchQuery ?? ''); ?>" placeholder="Cari nama tanaman, nama ilmiah, atau manfaat...">
                </div>
                <select name="kategori" class="filter-select">
                    <option value="">Semua Kategori</option>
                    <?php $__currentLoopData = ['Rimpang', 'Daun', 'Buah', 'Bunga', 'Lainnya']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($kat); ?>" <?php echo e(($filterKategori ?? '') === $kat ? 'selected' : ''); ?>>Kategori: <?php echo e($kat); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <button type="submit" class="btn-forest-solid">Terapkan Filter</button>
                <?php if(!empty($searchQuery) || !empty($filterKategori)): ?>
                    <a href="<?php echo e(route('pengunjung.tanaman')); ?>" class="btn-outline-cream">Reset</a>
                <?php endif; ?>
            </form>

            <?php if($tanamans->isEmpty()): ?>
                <div class="empty-state-card">
                    <p class="empty-state-title">Tanaman obat tidak ditemukan</p>
                    <p class="empty-state-sub">Ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                </div>
            <?php else: ?>
                <div class="grid-3-col">
                    <?php $__currentLoopData = $tanamans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tanaman): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="catalog-card">
                            <div class="catalog-card-img">
                                <img src="<?php echo e($tanaman->foto_url); ?>" alt="<?php echo e($tanaman->nama_tanaman); ?>">
                                <span class="catalog-badge-dark"><?php echo e($tanaman->kategori); ?></span>
                            </div>
                            <div class="catalog-card-body">
                                <div>
                                    <h3 class="catalog-card-title"><?php echo e($tanaman->nama_tanaman); ?></h3>
                                    <p class="catalog-card-latin"><?php echo e($tanaman->nama_ilmiah); ?></p>
                                    <p class="catalog-card-desc"><?php echo e(\Illuminate\Support\Str::limit($tanaman->deskripsi, 120)); ?></p>
                                    <div class="highlight-box-sage">
                                        <span class="info-tile-label">Kegunaan Tradisional</span>
                                        <p class="catalog-card-benefit"><?php echo e(\Illuminate\Support\Str::limit($tanaman->manfaat, 110)); ?></p>
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn-forest-solid w-full mt-4"
                                    data-nama="<?php echo e($tanaman->nama_tanaman); ?>"
                                    data-ilmiah="<?php echo e($tanaman->nama_ilmiah); ?>"
                                    data-kategori="<?php echo e($tanaman->kategori); ?>"
                                    data-deskripsi="<?php echo e($tanaman->deskripsi); ?>"
                                    data-manfaat="<?php echo e($tanaman->manfaat); ?>"
                                    data-penggunaan="<?php echo e($tanaman->cara_penggunaan ?? 'Dapat direbus sebagai wedang herbal atau dikeringkan menjadi simplisia sesuai takaran wajar.'); ?>"
                                    data-foto="<?php echo e($tanaman->foto_url); ?>"
                                    onclick="openVisitorTanamanModal(this)">
                                    <span>Lihat Detail</span>
                                    <i data-lucide="arrow-right"></i>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php elseif($activeTab === 'resep'): ?>
    <!-- HALAMAN RESEP HERBAL -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Racikan Tradisional</span>
                <h1 class="page-main-title">Katalog Resep &amp; Olahan Herbal</h1>
                <p class="section-desc">Panduan meracik olahan herbal khas desa wisata lengkap dengan bahan utama, langkah pembuatan, dan informasi keamanan penggunaan.</p>
            </div>

            <?php if($reseps->isEmpty()): ?>
                <div class="empty-state-card">
                    <p class="empty-state-title">Belum ada data resep herbal</p>
                    <p class="empty-state-sub">Silakan tambahkan resep olahan herbal melalui Panel Admin.</p>
                </div>
            <?php else: ?>
                <div class="grid-3-col">
                    <?php $__currentLoopData = $reseps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resep): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="catalog-card">
                            <div class="catalog-card-img">
                                <img src="<?php echo e($resep->foto_url); ?>" alt="<?php echo e($resep->nama_resep); ?>">
                                <span class="catalog-badge-cream">
                                    Bahan Utama: <?php echo e($resep->tanaman->nama_tanaman ?? 'Herbal Pilihan'); ?>

                                </span>
                            </div>
                            <div class="catalog-card-body">
                                <div>
                                    <h3 class="catalog-card-title"><?php echo e($resep->nama_resep); ?></h3>
                                    <?php if($resep->deskripsi): ?>
                                        <p class="catalog-card-desc"><?php echo e(\Illuminate\Support\Str::limit($resep->deskripsi, 100)); ?></p>
                                    <?php endif; ?>
                                    <div class="mt-2">
                                        <span class="info-tile-label">Komposisi Bahan:</span>
                                        <p class="catalog-card-pre"><?php echo e(\Illuminate\Support\Str::limit($resep->bahan, 120)); ?></p>
                                    </div>
                                    <div class="highlight-box-amber mt-3">
                                        <span class="amber-label"><i data-lucide="alert-circle"></i> Kegunaan &amp; Keamanan:</span>
                                        <p class="amber-text"><?php echo e(\Illuminate\Support\Str::limit($resep->manfaat_keamanan, 110)); ?></p>
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn-forest-solid w-full mt-4"
                                    data-nama="<?php echo e($resep->nama_resep); ?>"
                                    data-tanaman="<?php echo e($resep->tanaman->nama_tanaman ?? 'Herbal Pilihan'); ?>"
                                    data-deskripsi="<?php echo e($resep->deskripsi ?? ''); ?>"
                                    data-bahan="<?php echo e($resep->bahan); ?>"
                                    data-langkah="<?php echo e($resep->cara_pembuatan); ?>"
                                    data-keamanan="<?php echo e($resep->manfaat_keamanan); ?>"
                                    data-foto="<?php echo e($resep->foto_url); ?>"
                                    onclick="openVisitorResepModal(this)">
                                    <i data-lucide="book-open"></i>
                                    <span>Lihat Resep</span>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </section>

<?php elseif($activeTab === 'dana'): ?>
    <!-- HALAMAN DANA DESA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Akuntabilitas Publik</span>
                <h1 class="page-main-title">Transparansi Pengelolaan Dana Desa Wisata</h1>
                <p class="section-desc">Laporan terbuka realisasi pemasukan, pengeluaran, dan sisa anggaran pengembangan desa wisata edukasi tanaman herbal.</p>
            </div>

            <div class="grid-3-col mb-6">
                <div class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-label">Total Anggaran Masuk</span>
                        <span class="metric-icon emerald"><i data-lucide="arrow-down-left"></i></span>
                    </div>
                    <div class="metric-value">Rp <?php echo e(number_format($totalPemasukan ?? 0, 0, ',', '.')); ?></div>
                    <span class="metric-sub emerald">Dana Desa, Retribusi &amp; Hibah</span>
                </div>

                <div class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-label">Total Anggaran Keluar</span>
                        <span class="metric-icon amber"><i data-lucide="arrow-up-right"></i></span>
                    </div>
                    <div class="metric-value">Rp <?php echo e(number_format($totalPengeluaran ?? 0, 0, ',', '.')); ?></div>
                    <span class="metric-sub amber">Belanja Bibit, Sarana &amp; Pelatihan</span>
                </div>

                <div class="metric-card forest-solid">
                    <div class="metric-card-top">
                        <span class="metric-label">Sisa Anggaran</span>
                        <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
                    </div>
                    <div class="metric-value">Rp <?php echo e(number_format($saldoAkhir ?? 0, 0, ',', '.')); ?></div>
                    <span class="metric-sub">Saldo Kas Aktif Desa Wisata</span>
                </div>
            </div>

            <!-- Grafik Ringkasan -->
            <div class="panel-card mb-6">
                <h3 class="panel-card-title">Grafik Ringkasan Pemasukan &amp; Pengeluaran (Dalam Juta Rupiah)</h3>
                <div class="chart-canvas-wrap">
                    <canvas id="visitorDanaChart"></canvas>
                </div>
            </div>

            <!-- Tabel Transaksi + Filter Bulan & Tahun -->
            <div class="panel-card no-pad">
                <div class="panel-card-header">
                    <h3 class="panel-card-title">Tabel Pemasukan dan Pengeluaran</h3>
                    <form method="GET" action="<?php echo e(route('pengunjung.dana')); ?>" class="inline-filter-form">
                        <select name="bulan" class="filter-select-sm">
                            <option value="">Semua Bulan</option>
                            <?php $__currentLoopData = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $namaBln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($num); ?>" <?php echo e((string)($filterBulan ?? '') === (string)$num ? 'selected' : ''); ?>><?php echo e($namaBln); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select name="tahun" class="filter-select-sm">
                            <option value="">Semua Tahun</option>
                            <?php for($yr = date('Y'); $yr >= 2024; $yr--): ?>
                                <option value="<?php echo e($yr); ?>" <?php echo e((string)($filterTahun ?? '') === (string)$yr ? 'selected' : ''); ?>><?php echo e($yr); ?></option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="btn-forest-sm">Filter</button>
                        <?php if(!empty($filterBulan) || !empty($filterTahun)): ?>
                            <a href="<?php echo e(route('pengunjung.dana')); ?>" class="btn-outline-sm">Reset</a>
                        <?php endif; ?>
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal Transaksi</th>
                                <th>Jenis</th>
                                <th>Keterangan Transaksi</th>
                                <th class="text-right">Jumlah Dana</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $transaksis ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="whitespace-nowrap"><?php echo e($trx->tanggal_transaksi->format('d M Y')); ?></td>
                                    <td>
                                        <?php if($trx->jenis_transaksi === 'pemasukan'): ?>
                                            <span class="pill-emerald">Pemasukan</span>
                                        <?php else: ?>
                                            <span class="pill-amber">Pengeluaran</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-medium"><?php echo e($trx->keterangan); ?></td>
                                    <td class="text-right whitespace-nowrap font-bold <?php echo e($trx->jenis_transaksi === 'pemasukan' ? 'text-emerald' : 'text-amber'); ?>">
                                        <?php echo e($trx->jenis_transaksi === 'pemasukan' ? '+' : '-'); ?> Rp <?php echo e(number_format($trx->jumlah_dana, 0, ',', '.')); ?>

                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-8 text-muted">Belum ada catatan transaksi pada periode yang dipilih.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<!-- MODAL DETAIL TANAMAN OBAT -->
<div class="modal-backdrop hidden" id="visitorTanamanModal">
    <div class="modal-dialog">
        <div class="modal-hero">
            <img id="vtmFoto" src="" alt="">
            <button type="button" class="modal-close-btn" onclick="closeModal('visitorTanamanModal')">
                <i data-lucide="x"></i>
            </button>
            <span class="catalog-badge-dark bottom-left" id="vtmKategori"></span>
        </div>
        <div class="modal-body">
            <h3 class="catalog-card-title" id="vtmNama"></h3>
            <p class="catalog-card-latin" id="vtmIlmiah"></p>

            <div class="modal-section">
                <span class="info-tile-label">Deskripsi Tanaman</span>
                <p class="catalog-card-desc" id="vtmDeskripsi"></p>
            </div>
            <div class="highlight-box-sage">
                <span class="info-tile-label">Kegunaan &amp; Manfaat Tradisional</span>
                <p class="catalog-card-benefit" id="vtmManfaat"></p>
            </div>
            <div class="modal-section mt-3">
                <span class="info-tile-label">Informasi Penggunaan</span>
                <p class="catalog-card-desc" id="vtmPenggunaan"></p>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL RESEP HERBAL -->
<div class="modal-backdrop hidden" id="visitorResepModal">
    <div class="modal-dialog">
        <div class="modal-hero">
            <img id="vrmFoto" src="" alt="">
            <button type="button" class="modal-close-btn" onclick="closeModal('visitorResepModal')">
                <i data-lucide="x"></i>
            </button>
            <span class="catalog-badge-cream bottom-left" id="vrmTanaman"></span>
        </div>
        <div class="modal-body">
            <h3 class="catalog-card-title" id="vrmNama"></h3>
            <p class="catalog-card-desc" id="vrmDeskripsi"></p>

            <div class="highlight-box-sage mt-3">
                <span class="info-tile-label">Daftar Bahan yang Digunakan</span>
                <p class="catalog-card-pre" id="vrmBahan"></p>
            </div>

            <div class="modal-section mt-3">
                <span class="info-tile-label">Langkah-Langkah Pembuatan</span>
                <p class="catalog-card-pre" id="vrmLangkah"></p>
            </div>

            <div class="highlight-box-amber mt-3">
                <span class="amber-label"><i data-lucide="shield-alert"></i> Kegunaan Tradisional &amp; Keamanan Penggunaan</span>
                <p class="amber-text" id="vrmKeamanan"></p>
            </div>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if(($activeTab ?? '') === 'dana' && isset($chartData)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('visitorDanaChart');
        if (ctx && typeof Chart !== 'undefined') {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: <?php echo json_encode($chartData['labels'], 15, 512) ?>,
                    datasets: [
                        {
                            label: 'Pemasukan (Juta Rp)',
                            data: <?php echo json_encode($chartData['pemasukan'], 15, 512) ?>,
                            backgroundColor: '#1E4631',
                            borderRadius: 6
                        },
                        {
                            label: 'Pengeluaran (Juta Rp)',
                            data: <?php echo json_encode($chartData['pengeluaran'], 15, 512) ?>,
                            backgroundColor: '#9FC0AC',
                            borderRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true, grid: { color: '#EFE9DC' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\home\index.blade.php ENDPATH**/ ?>