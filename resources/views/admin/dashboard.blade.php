@extends('layouts.app')

@section('title', 'Dashboard Admin - Sistem Informasi Desa Wisata Herbal')
@section('page-title', 'Dashboard Utama')
@section('page-subtitle', 'Ringkasan data wisata herbal, katalog biofarmaka, dan transparansi anggaran desa')

@section('content')
    <!-- Kartu Statistik Utama -->
    <div class="dashboard-metrics-grid">
        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Informasi Profil Desa</span>
                <span class="metric-icon sage"><i data-lucide="map-pinned"></i></span>
            </div>
            <div class="metric-value">{{ $jumlahProfil }} Data</div>
            <a href="{{ route('admin.profil.index') }}" class="metric-link">Kelola Profil Desa &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Tanaman Herbal</span>
                <span class="metric-icon sage"><i data-lucide="leaf"></i></span>
            </div>
            <div class="metric-value">{{ $jumlahTanaman }} Spesies</div>
            <a href="{{ route('admin.tanaman.index') }}" class="metric-link">Kelola Tanaman &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Resep Herbal</span>
                <span class="metric-icon sage"><i data-lucide="book-open"></i></span>
            </div>
            <div class="metric-value">{{ $jumlahResep }} Resep</div>
            <a href="{{ route('admin.resep.index') }}" class="metric-link">Kelola Resep &rarr;</a>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pemasukan</span>
                <span class="metric-icon emerald"><i data-lucide="arrow-down-left"></i></span>
            </div>
            <div class="metric-value text-emerald">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
            <span class="metric-sub emerald">Akumulasi Dana Masuk</span>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pengeluaran</span>
                <span class="metric-icon amber"><i data-lucide="arrow-up-right"></i></span>
            </div>
            <div class="metric-value text-amber">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
            <span class="metric-sub amber">Akumulasi Belanja Desa</span>
        </div>

        <div class="metric-card forest-solid">
            <div class="metric-card-top">
                <span class="metric-label">Saldo Akhir Kas</span>
                <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
            </div>
            <div class="metric-value">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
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
                <a href="{{ route('admin.dana.create') }}" class="btn-forest-sm">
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
                    <a href="{{ route('admin.profil.create') }}" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="plus-circle"></i></span>
                        <div>
                            <div class="qa-title">Tambah Profil &amp; Lokasi Desa</div>
                            <div class="qa-sub">Perbarui sejarah, alamat, jarak tempuh, dan foto</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.tanaman.create') }}" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="sprout"></i></span>
                        <div>
                            <div class="qa-title">Tambah Tanaman Herbal Baru</div>
                            <div class="qa-sub">Input nama ilmiah, manfaat, dan cara penggunaan</div>
                        </div>
                    </a>
                    <a href="{{ route('admin.resep.create') }}" class="quick-action-item">
                        <span class="qa-icon"><i data-lucide="file-plus-2"></i></span>
                        <div>
                            <div class="qa-title">Tambah Resep Olahan Herbal</div>
                            <div class="qa-sub">Hubungkan resep dengan tanaman obat terkait</div>
                        </div>
                    </a>
                </div>
            </div>

            <a href="{{ route('home') }}" class="btn-outline-forest w-full mt-4">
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
            <a href="{{ route('admin.dana.index') }}" class="btn-outline-cream">Lihat Semua Transaksi</a>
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
                    @forelse ($transaksiTerbaru as $trx)
                        <tr>
                            <td class="whitespace-nowrap">{{ $trx->tanggal_transaksi->format('d M Y') }}</td>
                            <td>
                                @if ($trx->jenis_transaksi === 'pemasukan')
                                    <span class="pill-emerald">Pemasukan</span>
                                @else
                                    <span class="pill-amber">Pengeluaran</span>
                                @endif
                            </td>
                            <td class="font-medium">{{ $trx->keterangan }}</td>
                            <td class="text-right whitespace-nowrap font-bold {{ $trx->jenis_transaksi === 'pemasukan' ? 'text-emerald' : 'text-amber' }}">
                                {{ $trx->jenis_transaksi === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($trx->jumlah_dana, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-8 text-muted">Belum ada data transaksi dana desa di database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('adminDashboardDanaChart');
        if (ctx && typeof Chart !== 'undefined') {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: 'Pemasukan (Juta Rp)',
                            data: @json($chartData['pemasukan']),
                            backgroundColor: '#1E4631',
                            borderRadius: 6
                        },
                        {
                            label: 'Pengeluaran (Juta Rp)',
                            data: @json($chartData['pengeluaran']),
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
@endpush
