@extends('layouts.app')

@section('title', 'Tambah Resep Herbal - Admin Desa Wisata Herbal')
@section('page-title', 'Tambah Resep Herbal')
@section('page-subtitle', 'Tambahkan resep racikan herbal dan hubungkan dengan tanaman obat')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Formulir Resep Herbal Baru</h2>
                <p class="panel-card-sub">Lengkapi bahan, cara pembuatan, dan catatan manfaat atau keamanan</p>
            </div>
            <a href="{{ route('admin.resep.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.resep.store') }}" method="POST" enctype="multipart/form-data" class="app-form">
            @csrf

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nama_resep" class="form-label">Nama Resep <span class="req">*</span></label>
                    <input type="text" id="nama_resep" name="nama_resep" value="{{ old('nama_resep') }}" class="form-control @error('nama_resep') is-invalid @enderror" placeholder="Contoh: Wedang Jahe Merah & Temulawak" required>
                    @error('nama_resep')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanaman_id" class="form-label">Tanaman Herbal yang Digunakan</label>
                    <select id="tanaman_id" name="tanaman_id" class="form-control @error('tanaman_id') is-invalid @enderror">
                        <option value="">-- Pilih Tanaman Herbal (Opsional) --</option>
                        @foreach ($tanamans as $tanaman)
                            <option value="{{ $tanaman->id }}" {{ (string) old('tanaman_id') === (string) $tanaman->id ? 'selected' : '' }}>
                                {{ $tanaman->nama_tanaman }} ({{ $tanaman->nama_ilmiah }})
                            </option>
                        @endforeach
                    </select>
                    @error('tanaman_id')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi Resep</label>
                <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Gambaran singkat cita rasa atau tradisi penyajian resep...">{{ old('deskripsi') }}</textarea>
                @error('deskripsi')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="bahan" class="form-label">Daftar Bahan <span class="req">*</span></label>
                <textarea id="bahan" name="bahan" rows="4" class="form-control @error('bahan') is-invalid @enderror" placeholder="Tuliskan daftar bahan dan takaran per baris..." required>{{ old('bahan') }}</textarea>
                @error('bahan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="cara_pembuatan" class="form-label">Cara Pembuatan <span class="req">*</span></label>
                <textarea id="cara_pembuatan" name="cara_pembuatan" rows="4" class="form-control @error('cara_pembuatan') is-invalid @enderror" placeholder="Jelaskan langkah-langkah pembuatan secara berurutan..." required>{{ old('cara_pembuatan') }}</textarea>
                @error('cara_pembuatan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="manfaat_keamanan" class="form-label">Informasi Manfaat atau Penggunaan Tradisional &amp; Keamanan <span class="req">*</span></label>
                <textarea id="manfaat_keamanan" name="manfaat_keamanan" rows="3" class="form-control @error('manfaat_keamanan') is-invalid @enderror" placeholder="Tuliskan manfaat tradisional serta catatan keamanan atau anjuran penggunaan..." required>{{ old('manfaat_keamanan') }}</textarea>
                @error('manfaat_keamanan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Foto Resep</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" onchange="previewImage(this, 'createResepPreview')">
                <span class="form-hint">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
                @error('foto')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                <div class="mt-3">
                    <img id="createResepPreview" src="#" alt="Pratinjau Foto Resep" class="upload-preview hidden">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.resep.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Resep</span>
                </button>
            </div>
        </form>
    </div>
@endsection
