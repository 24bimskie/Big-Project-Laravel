@extends('layouts.app')

@section('title', 'Kelola Dana Desa - Admin Desa Wisata Herbal')
@section('page-title', 'Kelola Pengelolaan Dana Desa')
@section('page-subtitle', 'Catat pemasukan dan pengeluaran dana desa wisata serta pantau saldo akhir secara otomatis')

@section('content')
    <!-- Ringkasan Otomatis dari Database -->
    <div class="grid-3-col mb-6">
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
                <span class="metric-label">Saldo Akhir</span>
                <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
            </div>
            <div class="metric-value">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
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
                <p class="panel-card-sub">Menampilkan {{ $transaksis->count() }} catatan transaksi</p>
            </div>
            <div class="action-btn-group">
                <form method="GET" action="{{ route('admin.dana.index') }}" class="inline-filter-form">
                    <select name="bulan" class="filter-select-sm">
                        <option value="">Semua Bulan</option>
                        @foreach ([1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'] as $num => $namaBln)
                            <option value="{{ $num }}" {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>{{ $namaBln }}</option>
                        @endforeach
                    </select>
                    <select name="tahun" class="filter-select-sm">
                        <option value="">Semua Tahun</option>
                        @for ($yr = date('Y'); $yr >= 2024; $yr--)
                            <option value="{{ $yr }}" {{ (string) request('tahun') === (string) $yr ? 'selected' : '' }}>{{ $yr }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn-outline-sm">Filter</button>
                    @if (request()->filled('bulan') || request()->filled('tahun'))
                        <a href="{{ route('admin.dana.index') }}" class="btn-outline-sm">Reset</a>
                    @endif
                </form>

                <a href="{{ route('admin.dana.create') }}" class="btn-forest-solid">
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
                    @forelse ($transaksis as $trx)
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
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.dana.edit', $trx) }}" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.dana.destroy', $trx) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-sm" title="Hapus">
                                            <i data-lucide="trash-2"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Belum ada catatan transaksi dana desa. Klik tombol <strong>Tambah Transaksi</strong> untuk mencatat data baru.
                            </td>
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
        const ctx = document.getElementById('adminDanaIndexChart');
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
