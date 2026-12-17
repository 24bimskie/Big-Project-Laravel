@extends('layouts.app')

@section('title', 'Edit Profil Desa - andoherb')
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

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jam_operasional" class="form-label">Jam Operasional</label>
                    <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="maps_url" class="form-label">Link Google Maps</label>
                    <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url', $profil->maps_url) }}" class="form-control">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                    <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $profil->nomor_telepon) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Desa</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $profil->email) }}" class="form-control">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="luas_wilayah" class="form-label">Luas Wilayah</label>
                    <input type="text" id="luas_wilayah" name="luas_wilayah" value="{{ old('luas_wilayah', $profil->luas_wilayah) }}" class="form-control">
                </div>
                <div class="form-group">
                    <label for="jumlah_penduduk" class="form-label">Jumlah Penduduk</label>
                    <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" value="{{ old('jumlah_penduduk', $profil->jumlah_penduduk) }}" class="form-control" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="visi_misi" class="form-label">Visi &amp; Misi</label>
                <textarea id="visi_misi" name="visi_misi" rows="3" class="form-control">{{ old('visi_misi', $profil->visi_misi) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="is_utama" value="1" {{ old('is_utama', $profil->is_utama) ? 'checked' : '' }}>
                    Jadikan profil utama
                </label>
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
