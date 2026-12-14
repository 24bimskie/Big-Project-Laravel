@extends('layouts.app')

@section('title', 'Edit Profil Desa - Admin Desa Wisata Herbal')
@section('page-title', 'Edit Profil Desa')
@section('page-subtitle', 'Perbarui informasi desa wisata, lokasi, jarak tempuh, dan foto')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Data: {{ $profil->nama_desa }}</h2>
                <p class="panel-card-sub">Perubahan akan langsung tampil pada halaman pengunjung</p>
            </div>
            <a href="{{ route('admin.profil.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.profil.update', $profil) }}" method="POST" enctype="multipart/form-data" class="app-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nama_desa" class="form-label">Nama Desa Wisata <span class="req">*</span></label>
                <input type="text" id="nama_desa" name="nama_desa" value="{{ old('nama_desa', $profil->nama_desa) }}" class="form-control @error('nama_desa') is-invalid @enderror" required>
                @error('nama_desa')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat / Lokasi <span class="req">*</span></label>
                    <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $profil->alamat) }}" class="form-control @error('alamat') is-invalid @enderror" required>
                    @error('alamat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jarak_tempuh" class="form-label">Jarak Tempuh <span class="req">*</span></label>
                    <input type="text" id="jarak_tempuh" name="jarak_tempuh" value="{{ old('jarak_tempuh', $profil->jarak_tempuh) }}" class="form-control @error('jarak_tempuh') is-invalid @enderror" required>
                    @error('jarak_tempuh')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi_desa" class="form-label">Deskripsi Desa <span class="req">*</span></label>
                <textarea id="deskripsi_desa" name="deskripsi_desa" rows="4" class="form-control @error('deskripsi_desa') is-invalid @enderror" required>{{ old('deskripsi_desa', $profil->deskripsi_desa) }}</textarea>
                @error('deskripsi_desa')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="informasi_wisata" class="form-label">Informasi Wisata &amp; Fasilitas</label>
                <textarea id="informasi_wisata" name="informasi_wisata" rows="3" class="form-control @error('informasi_wisata') is-invalid @enderror">{{ old('informasi_wisata', $profil->informasi_wisata) }}</textarea>
                @error('informasi_wisata')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Ganti Foto Desa Wisata</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" onchange="previewImage(this, 'editProfilPreview')">
                <span class="form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 2 MB.</span>
                @error('foto')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                <div class="mt-3 flex-gap-md">
                    <div>
                        <span class="form-hint block mb-1">Foto Saat Ini:</span>
                        <img src="{{ $profil->foto_url }}" alt="{{ $profil->nama_desa }}" class="upload-preview">
                    </div>
                    <div>
                        <span class="form-hint block mb-1">Pratinjau Foto Baru:</span>
                        <img id="editProfilPreview" src="#" alt="Pratinjau Foto Baru" class="upload-preview hidden">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.profil.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
