<?php $__env->startSection('title', 'Dashboard Admin - andoherb'); ?>
<?php $__env->startSection('page-title', 'Dashboard Utama'); ?>
<?php $__env->startSection('page-subtitle', 'Ringkasan data wisata herbal, katalog biofarmaka, dan transparansi anggaran desa'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Kartu Statistik Utama -->
    <div class="dashboard-metrics-grid">
        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Informasi Profil Desa</span>
                <span class="metric-icon sage"><i data-lucide="map-pinned"></i></span>
            </div>
            <div class="metric-value"><?php echo e($jumlahProfil); ?> Data</div>
            <a href="<?php echo e(route('admin.profil.index')); ?>" class="metric-link">Kelola Profil Desa &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Tanaman Herbal</span>
                <span class="metric-icon sage"><i data-lucide="leaf"></i></span>
            </div>
            <div class="metric-value"><?php echo e($jumlahTanaman); ?> Spesies</div>
            <a href="<?php echo e(route('admin.tanaman.index')); ?>" class="metric-link">Kelola Tanaman &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Resep Herbal</span>
                <span class="metric-icon sage"><i data-lucide="book-open"></i></span>
            </div>
            <div class="metric-value"><?php echo e($jumlahResep); ?> Resep</div>
            <a href="<?php echo e(route('admin.resep.index')); ?>" class="metric-link">Kelola Resep &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pemasukan</span>
                <span class="metric-icon emerald"><i data-lucide="arrow-down-left"></i></span>
            </div>
            <div class="metric-value text-emerald">Rp <?php echo e(number_format($totalPemasukan, 0, ',', '.')); ?></div>
            <span class="metric-sub emerald">Akumulasi Dana Masuk</span>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pengeluaran</span>
                <span class="metric-icon amber"><i data-lucide="arrow-up-right"></i></span>
            </div>
            <div class="metric-value text-amber">Rp <?php echo e(number_format($totalPengeluaran, 0, ',', '.')); ?></div>
            <span class="metric-sub amber">Akumulasi Belanja Desa</span>
        </div>

        <div class="metric-card forest-solid">
            <div class="metric-card-top">
                <span class="metric-label">Saldo Akhir Kas</span>
                <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
            </div>
            <div class="metric-value">Rp <?php echo e(number_format($saldoAkhir, 0, ',', '.')); ?></div>
            <span class="metric-sub">Selisih Pemasukan &amp; Pengeluaran</span>
        </div>
    </div>

    <!-- Grafik Ringkasan Dana Desa & Akses Cepat -->
    <div class="dashboard-split-grid mt-6">
        <div class="panel-card">
            <div class="panel-card-header-simple">
                <div>
                    <h3 class="panel-card-title">Grafik Pemasukan &amp; Pengeluaran Dana Desa</h3>
                    <p class="panel-card-sub">Perbandingan arus kas bulanan (dalam Juta Rupiah)</p>
                </div>
                <a href="<?php echo e(route('admin.dana.create')); ?>" class="btn-forest-sm">
                    <i data-lucide="plus"></i>
                    <span>Catat Transaksi</span>
                </a>
            </div>
            <div class="chart-canvas-wrap">
                <canvas id="adminDashboardDanaChart"></canvas>
            </div>
        </div>

        <div class="panel-card flex-between-col">
            <div>
                <h3 class="panel-card-title">Pintasan Pengelolaan Konten</h3>
                <p class="panel-card-sub mb-4">Tambah atau perbarui informasi desa wisata secara cepat</p>

                <div class="quick-action-list">
                    <a href="<?php echo e(route('admin.profil.create')); ?>" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="plus-circle"></i></span>
                        <div>
                            <div class="qa-title">Tambah Profil &amp; Lokasi Desa</div>
                            <div class="qa-sub">Perbarui sejarah, alamat, jarak tempuh, dan foto</div>
                        </div>
                    </a>
                    <a href="<?php echo e(route('admin.tanaman.create')); ?>" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="sprout"></i></span>
                        <div>
                            <div class="qa-title">Tambah Tanaman Herbal Baru</div>
                            <div class="qa-sub">Input nama ilmiah, manfaat, dan cara penggunaan</div>
                        </div>
                    </a>
                    <a href="<?php echo e(route('admin.resep.create')); ?>" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="file-plus-2"></i></span>
                        <div>
                            <div class="qa-title">Tambah Resep Olahan Herbal</div>
                            <div class="qa-sub">Hubungkan resep dengan tanaman obat terkait</div>
                        </div>
                    </a>
                </div>
            </div>

            <a href="<?php echo e(route('home')); ?>" class="btn-outline-forest w-full mt-4">
                <i data-lucide="external-link"></i>
                <span>Pratinjau Halaman Pengunjung</span>
            </a>
        </div>
    </div>

    <!-- Daftar Transaksi Terbaru -->
    <div class="panel-card no-pad mt-6">
        <div class="panel-card-header">
            <div>
                <h3 class="panel-card-title">Daftar Transaksi Dana Desa Terbaru</h3>
                <p class="panel-card-sub">6 catatan mutasi anggaran terakhir dari database</p>
            </div>
            <a href="<?php echo e(route('admin.dana.index')); ?>" class="btn-outline-cream">Lihat Semua Transaksi</a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jenis Transaksi</th>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah Dana</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transaksiTerbaru; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                            <td colspan="4" class="text-center py-8 text-muted">Belum ada data transaksi dana desa di database.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('adminDashboardDanaChart');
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>