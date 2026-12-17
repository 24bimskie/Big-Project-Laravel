@extends('layouts.app')

@section('title', 'Tambah Profil Desa - andoherb')
@section('page-title', 'Tambah Profil Desa')
@section('page-subtitle', 'Lengkapi informasi desa wisata, akses lokasi, jarak tempuh, dan foto')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Formulir Profil Desa Baru</h2>
                <p class="panel-card-sub">Pastikan seluruh kolom wajib terisi dengan benar</p>
            </div>
            <a href="{{ route('admin.profil.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.profil.store') }}" method="POST" enctype="multipart/form-data" class="app-form">
            @csrf

            <div class="form-group">
                <label for="nama_desa" class="form-label">Nama Desa Wisata <span class="req">*</span></label>
                <input type="text" id="nama_desa" name="nama_desa" value="{{ old('nama_desa') }}" class="form-control @error('nama_desa') is-invalid @enderror" placeholder="Contoh: Desa Wisata Edukasi Herbal Tawangmangu" required>
                @error('nama_desa')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="alamat" class="form-label">Alamat / Lokasi <span class="req">*</span></label>
                    <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" class="form-control @error('alamat') is-invalid @enderror" placeholder="Contoh: Jl. Raya Herbal Km. 12, Kec. Karanganyar" required>
                    @error('alamat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="jarak_tempuh" class="form-label">Jarak Tempuh <span class="req">*</span></label>
                    <input type="text" id="jarak_tempuh" name="jarak_tempuh" value="{{ old('jarak_tempuh') }}" class="form-control @error('jarak_tempuh') is-invalid @enderror" placeholder="Contoh: 24 km (± 45 menit dari pusat kota)" required>
                    @error('jarak_tempuh')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="jam_operasional" class="form-label">Jam Operasional</label>
                    <input type="text" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional') }}" class="form-control" placeholder="Contoh: Setiap hari, 07.30–16.30 WIB">
                </div>
                <div class="form-group">
                    <label for="maps_url" class="form-label">Link Google Maps</label>
                    <input type="url" id="maps_url" name="maps_url" value="{{ old('maps_url') }}" class="form-control" placeholder="https://maps.google.com/...">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nomor_telepon" class="form-label">Nomor Telepon</label>
                    <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" class="form-control" placeholder="+62 ...">
                </div>
                <div class="form-group">
                    <label for="email" class="form-label">Email Desa</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="sekretariat@desa.id">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="luas_wilayah" class="form-label">Luas Wilayah</label>
                    <input type="text" id="luas_wilayah" name="luas_wilayah" value="{{ old('luas_wilayah') }}" class="form-control" placeholder="Contoh: 4,5 Ha">
                </div>
                <div class="form-group">
                    <label for="jumlah_penduduk" class="form-label">Jumlah Penduduk</label>
                    <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" value="{{ old('jumlah_penduduk') }}" class="form-control" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="visi_misi" class="form-label">Visi &amp; Misi</label>
                <textarea id="visi_misi" name="visi_misi" rows="3" class="form-control" placeholder="Tuliskan visi dan misi desa wisata">{{ old('visi_misi') }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <input type="checkbox" name="is_utama" value="1" {{ old('is_utama') ? 'checked' : '' }}>
                    Jadikan profil utama
                </label>
            </div>

            <div class="form-group">
                <label for="deskripsi_desa" class="form-label">Deskripsi Desa <span class="req">*</span></label>
                <textarea id="deskripsi_desa" name="deskripsi_desa" rows="4" class="form-control @error('deskripsi_desa') is-invalid @enderror" placeholder="Tuliskan sejarah singkat, potensi alam, dan karakter desa wisata herbal..." required>{{ old('deskripsi_desa') }}</textarea>
                @error('deskripsi_desa')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="informasi_wisata" class="form-label">Informasi Wisata &amp; Fasilitas</label>
                <textarea id="informasi_wisata" name="informasi_wisata" rows="3" class="form-control @error('informasi_wisata') is-invalid @enderror" placeholder="Contoh: Paket tur kebun TOGA, workshop pembuatan jamu, jam buka, dan fasilitas pendopo...">{{ old('informasi_wisata') }}</textarea>
                @error('informasi_wisata')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Foto Desa Wisata</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" onchange="previewImage(this, 'createProfilPreview')">
                <span class="form-hint">Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</span>
                @error('foto')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                <div class="mt-3">
                    <img id="createProfilPreview" src="#" alt="Pratinjau Foto" class="upload-preview hidden">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.profil.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Profil Desa</span>
                </button>
            </div>
        </form>
    </div>
@endsection
