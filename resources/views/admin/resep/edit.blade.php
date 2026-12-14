@extends('layouts.app')

@section('title', 'Edit Resep Herbal - Admin Desa Wisata Herbal')
@section('page-title', 'Edit Resep Herbal')
@section('page-subtitle', 'Perbarui komposisi bahan, langkah pembuatan, tanaman terkait, dan foto resep')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Resep: {{ $resep->nama_resep }}</h2>
                <p class="panel-card-sub">Perbarui informasi resep olahan herbal</p>
            </div>
            <a href="{{ route('admin.resep.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.resep.update', $resep) }}" method="POST" enctype="multipart/form-data" class="app-form">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="form-group">
                    <label for="nama_resep" class="form-label">Nama Resep <span class="req">*</span></label>
                    <input type="text" id="nama_resep" name="nama_resep" value="{{ old('nama_resep', $resep->nama_resep) }}" class="form-control @error('nama_resep') is-invalid @enderror" required>
                    @error('nama_resep')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tanaman_id" class="form-label">Tanaman Herbal yang Digunakan</label>
                    <select id="tanaman_id" name="tanaman_id" class="form-control @error('tanaman_id') is-invalid @enderror">
                        <option value="">-- Pilih Tanaman Herbal (Opsional) --</option>
                        @foreach ($tanamans as $tanaman)
                            <option value="{{ $tanaman->id }}" {{ (string) old('tanaman_id', $resep->tanaman_id) === (string) $tanaman->id ? 'selected' : '' }}>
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
                <textarea id="deskripsi" name="deskripsi" rows="2" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $resep->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="bahan" class="form-label">Daftar Bahan <span class="req">*</span></label>
                <textarea id="bahan" name="bahan" rows="4" class="form-control @error('bahan') is-invalid @enderror" required>{{ old('bahan', $resep->bahan) }}</textarea>
                @error('bahan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="cara_pembuatan" class="form-label">Cara Pembuatan <span class="req">*</span></label>
                <textarea id="cara_pembuatan" name="cara_pembuatan" rows="4" class="form-control @error('cara_pembuatan') is-invalid @enderror" required>{{ old('cara_pembuatan', $resep->cara_pembuatan) }}</textarea>
                @error('cara_pembuatan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="manfaat_keamanan" class="form-label">Informasi Manfaat atau Penggunaan Tradisional &amp; Keamanan <span class="req">*</span></label>
                <textarea id="manfaat_keamanan" name="manfaat_keamanan" rows="3" class="form-control @error('manfaat_keamanan') is-invalid @enderror" required>{{ old('manfaat_keamanan', $resep->manfaat_keamanan) }}</textarea>
                @error('manfaat_keamanan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Ganti Foto Resep</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" onchange="previewImage(this, 'editResepPreview')">
                <span class="form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 2 MB.</span>
                @error('foto')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                <div class="mt-3 flex-gap-md">
                    <div>
                        <span class="form-hint block mb-1">Foto Saat Ini:</span>
                        <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama_resep }}" class="upload-preview">
                    </div>
                    <div>
                        <span class="form-hint block mb-1">Pratinjau Foto Baru:</span>
                        <img id="editResepPreview" src="#" alt="Pratinjau Foto Baru" class="upload-preview hidden">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.resep.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
