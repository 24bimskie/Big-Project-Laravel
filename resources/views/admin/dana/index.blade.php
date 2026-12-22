
@extends('layouts.app')

@section('title', 'Kelola Dana Desa - andoherb')
@section('page-title', 'Pengelolaan Dana Desa')
@section('page-subtitle', 'Kelola pemasukan, pengeluaran, dan pantau kondisi keuangan desa secara transparan.')

@section('content')

    {{-- Ringkasan Keuangan --}}
    <div class="grid-3-col mb-6">
        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pemasukan</span>
                <span class="metric-icon emerald">
                    <i data-lucide="trending-up"></i>
                </span>
            </div>
            <div class="metric-value text-emerald">
                Rp {{ number_format($totalPemasukan, 0, ',', '.') }}
            </div>
            <span class="metric-sub emerald">Total dana yang diterima</span>
        </div>

        <div class="metric-card">
            <div class="metric-card-top">
                <span class="metric-label">Total Pengeluaran</span>
                <span class="metric-icon amber">
                    <i data-lucide="trending-down"></i>
                </span>
            </div>
            <div class="metric-value text-amber">
                Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}
            </div>
            <span class="metric-sub amber">Total dana yang digunakan</span>
        </div>

        <div class="metric-card forest-solid">
            <div class="metric-card-top">
                <span class="metric-label">Saldo Akhir</span>
                <span class="metric-icon dark">
                    <i data-lucide="wallet"></i>
                </span>
            </div>
            <div class="metric-value">
                Rp {{ number_format($saldoAkhir, 0, ',', '.') }}
            </div>
            <span class="metric-sub">Pemasukan dikurangi pengeluaran</span>
        </div>
    </div>

    {{-- Grafik Keuangan --}}
    <div class="panel-card mb-6">
        <div class="panel-card-header">
            <div>
                <h3 class="panel-card-title">Grafik Pemasukan dan Pengeluaran</h3>
                <p class="panel-card-sub">
                    Perbandingan transaksi bulanan tahun {{ $chartYear }}
                    (dalam juta rupiah)
                </p>
            </div>
            <span class="pill-emerald">{{ $chartYear }}</span>
        </div>

        <div class="chart-canvas-wrap">
            <canvas id="adminDanaIndexChart"></canvas>
        </div>
    </div>

    {{-- Daftar Transaksi --}}
    <div class="panel-card no-pad">

        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Transaksi Dana Desa</h2>
                <p class="panel-card-sub">
                    Menampilkan {{ $transaksis->count() }} transaksi
                    @if(request()->filled('bulan') || request()->filled('tahun'))
                        berdasarkan filter yang dipilih.
                    @else
                        dari seluruh periode.
                    @endif
                </p>
            </div>

            <a href="{{ route('admin.dana.create') }}" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Transaksi</span>
            </a>
        </div>

        {{-- Filter --}}
        <div class="p-4">
            <form method="GET"
                  action="{{ route('admin.dana.index') }}"
                  class="inline-filter-form">

                <select name="bulan" class="filter-select-sm">
                    <option value="">Semua Bulan</option>

                    @foreach([
                        1 => 'Januari',
                        2 => 'Februari',
                        3 => 'Maret',
                        4 => 'April',
                        5 => 'Mei',
                        6 => 'Juni',
                        7 => 'Juli',
                        8 => 'Agustus',
                        9 => 'September',
                        10 => 'Oktober',
                        11 => 'November',
                        12 => 'Desember'
                    ] as $num => $namaBln)

                        <option value="{{ $num }}"
                            {{ (string) request('bulan') === (string) $num ? 'selected' : '' }}>
                            {{ $namaBln }}
                        </option>

                    @endforeach
                </select>

                <select name="tahun" class="filter-select-sm">
                    <option value="">Semua Tahun</option>

                    @foreach($availableYears as $year)
                        <option value="{{ $year }}"
                            {{ (string) request('tahun') === (string) $year ? 'selected' : '' }}>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>

                <button type="submit" class="btn-outline-sm">
                    <i data-lucide="filter"></i>
                    Filter
                </button>

                @if(request()->filled('bulan') || request()->filled('tahun'))
                    <a href="{{ route('admin.dana.index') }}" class="btn-outline-sm">
                        <i data-lucide="refresh-ccw"></i>
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Tanggal Transaksi</th>
                        <th>Jenis Transaksi</th>
                        <th>Keterangan</th>
                        <th class="text-right">Jumlah Dana</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transaksis as $trx)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="whitespace-nowrap">
                                {{ $trx->tanggal_transaksi->format('d M Y') }}
                            </td>

                            <td>
                                @if($trx->jenis_transaksi === 'pemasukan')
                                    <span class="pill-emerald">
                                        <i data-lucide="arrow-down-left"></i>
                                        Pemasukan
                                    </span>
                                @else
                                    <span class="pill-amber">
                                        <i data-lucide="arrow-up-right"></i>
                                        Pengeluaran
                                    </span>
                                @endif
                            </td>

                            <td class="font-medium">
                                {{ $trx->keterangan }}
                            </td>

                            <td class="text-right whitespace-nowrap font-bold
                                {{ $trx->jenis_transaksi === 'pemasukan' ? 'text-emerald' : 'text-amber' }}">

                                {{ $trx->jenis_transaksi === 'pemasukan' ? '+' : '-' }}
                                Rp {{ number_format($trx->jumlah_dana, 0, ',', '.') }}
                            </td>

                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">

                                    <a href="{{ route('admin.dana.edit', $trx) }}"
                                       class="btn-outline-sm"
                                       title="Edit transaksi">

                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>

                                    <form action="{{ route('admin.dana.destroy', $trx) }}"
                                          method="POST"
                                          class="inline-form"
                                          onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn-danger-sm"
                                                title="Hapus transaksi">

                                            <i data-lucide="trash-2"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-8 text-muted">
                                <i data-lucide="inbox"></i>
                                <p>Belum ada transaksi untuk periode ini.</p>
                                <p>Silakan tambahkan transaksi baru.</p>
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

    const canvas = document.getElementById('adminDanaIndexChart');

    if (canvas && typeof Chart !== 'undefined') {

        new Chart(canvas, {
            type: 'bar',

            data: {
                labels: @json($chartData['labels']),

                datasets: [
                    {
                        label: 'Pemasukan (Juta Rp)',
                        data: @json($chartData['pemasukan']),
                        backgroundColor: '#1E4631',
                        borderRadius: 6,
                        barPercentage: 0.65
                    },
                    {
                        label: 'Pengeluaran (Juta Rp)',
                        data: @json($chartData['pengeluaran']),
                        backgroundColor: '#D9A441',
                        borderRadius: 6,
                        barPercentage: 0.65
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'top'
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' +
                                    context.parsed.y.toLocaleString('id-ID') +
                                    ' juta';
                            }
                        }
                    }
                },

                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#EFE9DC'
                        },
                        title: {
                            display: true,
                            text: 'Jumlah (Juta Rupiah)'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }
});
</script>
@endpush
