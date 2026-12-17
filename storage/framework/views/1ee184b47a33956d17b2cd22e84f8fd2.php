<?php $__env->startSection('title', 'Kelola Dana Desa - andoherb'); ?>
<?php $__env->startSection('page-title', 'Kelola Pengelolaan Dana Desa'); ?>
<?php $__env->startSection('page-subtitle', 'Catat pemasukan dan pengeluaran dana desa wisata serta pantau saldo akhir secara otomatis'); ?>

<?php $__env->startSection('content'); ?>
    <!-- Ringkasan Otomatis dari Database -->
    <div class="grid-3-col mb-6">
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
                <span class="metric-label">Saldo Akhir</span>
                <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
            </div>
            <div class="metric-value">Rp <?php echo e(number_format($saldoAkhir, 0, ',', '.')); ?></div>
            <span class="metric-sub">Otomatis: Pemasukan - Pengeluaran</span>
        </div>
    </div>

    <!-- Grafik Bulanan -->
    <div class="panel-card mb-6">
        <h3 class="panel-card-title">Grafik Pemasukan &amp; Pengeluaran (Dalam Juta Rupiah)</h3>
        <div class="chart-canvas-wrap">
            <canvas id="adminDanaIndexChart"></canvas>
        </div>
    </div>

    <!-- Tabel Transaksi -->
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Transaksi Dana Desa</h2>
                <p class="panel-card-sub">Menampilkan <?php echo e($transaksis->count()); ?> catatan transaksi</p>
            </div>
            <div class="action-btn-group">
                <form method="GET" action="<?php echo e(route('admin.dana.index')); ?>" class="inline-filter-form">
                    <select name="bulan" class="filter-select-sm">
                        <option value="">Semua Bulan</option>
                        <?php $__currentLoopData = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $num => $namaBln): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($num); ?>" <?php echo e((string) request('bulan') === (string) $num ? 'selected' : ''); ?>><?php echo e($namaBln); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <select name="tahun" class="filter-select-sm">
                        <option value="">Semua Tahun</option>
                        <?php for($yr = date('Y'); $yr >= 2024; $yr--): ?>
                            <option value="<?php echo e($yr); ?>" <?php echo e((string) request('tahun') === (string) $yr ? 'selected' : ''); ?>><?php echo e($yr); ?></option>
                        <?php endfor; ?>
                    </select>
                    <button type="submit" class="btn-outline-sm">Filter</button>
                    <?php if(request()->filled('bulan') || request()->filled('tahun')): ?>
                        <a href="<?php echo e(route('admin.dana.index')); ?>" class="btn-outline-sm">Reset</a>
                    <?php endif; ?>
                </form>

                <a href="<?php echo e(route('admin.dana.create')); ?>" class="btn-forest-solid">
                    <i data-lucide="plus"></i>
                    <span>Tambah Transaksi</span>
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Tanggal Transaksi</th>
                        <th>Jenis Transaksi</th>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah Dana</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $transaksis; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $trx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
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
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="<?php echo e(route('admin.dana.edit', $trx)); ?>" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="<?php echo e(route('admin.dana.destroy', $trx)); ?>" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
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
                                Belum ada catatan transaksi dana desa. Klik tombol <strong>Tambah Transaksi</strong> untuk mencatat data baru.
                            </td>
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
        const ctx = document.getElementById('adminDanaIndexChart');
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\sistem-informasi-desa-wisata-herbal\resources\views\admin\dana\index.blade.php ENDPATH**/ ?>