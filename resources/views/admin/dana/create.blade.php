@extends('layouts.app')

@section('title', 'Tambah Transaksi Dana Desa - Admin Desa Wisata Herbal')
@section('page-title', 'Tambah Transaksi Dana Desa')
@section('page-subtitle', 'Catat transaksi pemasukan atau pengeluaran anggaran desa wisata')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Formulir Transaksi Dana Desa</h2>
                <p class="panel-card-sub">Total pemasukan, pengeluaran, dan saldo akhir akan diperbarui otomatis</p>
            </div>
            <a href="{{ route('admin.dana.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.dana.store') }}" method="POST" class="app-form">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', date('Y-m-d')) }}" class="form-control @error('tanggal_transaksi') is-invalid @enderror" required>
                    @error('tanggal_transaksi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_transaksi" class="form-label">Jenis Transaksi <span class="req">*</span></label>
                    <select id="jenis_transaksi" name="jenis_transaksi" class="form-control @error('jenis_transaksi') is-invalid @enderror" required>
                        <option value="pemasukan" {{ old('jenis_transaksi') === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="pengeluaran" {{ old('jenis_transaksi') === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis_transaksi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="keterangan" class="form-label">Keterangan Transaksi <span class="req">*</span></label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" class="form-control @error('keterangan') is-invalid @enderror" placeholder="Contoh: Alokasi Dana Desa Tahap I atau Pembelian Bibit Temulawak & Jahe" required>
                @error('keterangan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="jumlah_dana" class="form-label">Jumlah Dana (Rp) <span class="req">*</span></label>
                <input type="number" id="jumlah_dana" name="jumlah_dana" value="{{ old('jumlah_dana') }}" min="1" step="0.01" class="form-control @error('jumlah_dana') is-invalid @enderror" placeholder="Contoh: 15000000" required>
                <span class="form-hint">Masukkan nominal angka rupiah tanpa titik atau koma pemisah ribuan.</span>
                @error('jumlah_dana')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.dana.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Transaksi</span>
                </button>
            </div>
        </form>
    </div>
@endsection
