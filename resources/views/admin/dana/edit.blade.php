@extends('layouts.app')

@section('title', 'Edit Transaksi Dana Desa - Admin Desa Wisata Herbal')
@section('page-title', 'Edit Transaksi Dana Desa')
@section('page-subtitle', 'Perbarui catatan tanggal, jenis, keterangan, atau nominal transaksi')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Transaksi #{{ $dana->id }}</h2>
                <p class="panel-card-sub">Perubahan akan langsung memperbarui perhitungan saldo akhir</p>
            </div>
            <a href="{{ route('admin.dana.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.dana.update', $dana) }}" method="POST" class="app-form">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="tanggal_transaksi" class="form-label">Tanggal Transaksi <span class="req">*</span></label>
                    <input type="date" id="tanggal_transaksi" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', $dana->tanggal_transaksi->format('Y-m-d')) }}" class="form-control @error('tanggal_transaksi') is-invalid @enderror" required>
                    @error('tanggal_transaksi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jenis_transaksi" class="form-label">Jenis Transaksi <span class="req">*</span></label>
                    <select id="jenis_transaksi" name="jenis_transaksi" class="form-control @error('jenis_transaksi') is-invalid @enderror" required>
                        <option value="pemasukan" {{ old('jenis_transaksi', $dana->jenis_transaksi) === 'pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="pengeluaran" {{ old('jenis_transaksi', $dana->jenis_transaksi) === 'pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                    @error('jenis_transaksi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="keterangan" class="form-label">Keterangan Transaksi <span class="req">*</span></label>
                <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $dana->keterangan) }}" class="form-control @error('keterangan') is-invalid @enderror" required>
                @error('keterangan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="jumlah_dana" class="form-label">Jumlah Dana (Rp) <span class="req">*</span></label>
                <input type="number" id="jumlah_dana" name="jumlah_dana" value="{{ old('jumlah_dana', (float) $dana->jumlah_dana) }}" min="1" step="0.01" class="form-control @error('jumlah_dana') is-invalid @enderror" required>
                @error('jumlah_dana')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.dana.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
