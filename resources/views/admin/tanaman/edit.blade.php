@extends('layouts.app')

@section('title', 'Edit Tanaman Herbal - Admin Desa Wisata Herbal')
@section('page-title', 'Edit Tanaman Herbal')
@section('page-subtitle', 'Perbarui informasi, manfaat, cara penggunaan, dan foto tanaman obat')

@section('content')
    <div class="panel-card form-card-max">
        <div class="panel-card-header-simple mb-6">
            <div>
                <h2 class="panel-card-title">Edit Tanaman: {{ $tanaman->nama_tanaman }}</h2>
                <p class="panel-card-sub italic">{{ $tanaman->nama_ilmiah }}</p>
            </div>
            <a href="{{ route('admin.tanaman.index') }}" class="btn-outline-cream">
                <i data-lucide="arrow-left"></i>
                <span>Kembali</span>
            </a>
        </div>

        <form action="{{ route('admin.tanaman.update', $tanaman) }}" method="POST" enctype="multipart/form-data" class="app-form">
            @csrf
            @method('PUT')

            <div class="form-grid-3">
                <div class="form-group">
                    <label for="nama_tanaman" class="form-label">Nama Tanaman <span class="req">*</span></label>
                    <input type="text" id="nama_tanaman" name="nama_tanaman" value="{{ old('nama_tanaman', $tanaman->nama_tanaman) }}" class="form-control @error('nama_tanaman') is-invalid @enderror" required>
                    @error('nama_tanaman')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nama_ilmiah" class="form-label">Nama Ilmiah <span class="req">*</span></label>
                    <input type="text" id="nama_ilmiah" name="nama_ilmiah" value="{{ old('nama_ilmiah', $tanaman->nama_ilmiah) }}" class="form-control @error('nama_ilmiah') is-invalid @enderror" required>
                    @error('nama_ilmiah')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori" class="form-label">Kategori <span class="req">*</span></label>
                    <select id="kategori" name="kategori" class="form-control @error('kategori') is-invalid @enderror" required>
                        @foreach (['Rimpang', 'Daun', 'Buah', 'Bunga', 'Lainnya'] as $kat)
                            <option value="{{ $kat }}" {{ old('kategori', $tanaman->kategori) === $kat ? 'selected' : '' }}>{{ $kat }}</option>
                        @endforeach
                    </select>
                    @error('kategori')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi" class="form-label">Deskripsi Tanaman <span class="req">*</span></label>
                <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" required>{{ old('deskripsi', $tanaman->deskripsi) }}</textarea>
                @error('deskripsi')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="manfaat" class="form-label">Manfaat &amp; Khasiat Tradisional <span class="req">*</span></label>
                <textarea id="manfaat" name="manfaat" rows="3" class="form-control @error('manfaat') is-invalid @enderror" required>{{ old('manfaat', $tanaman->manfaat) }}</textarea>
                @error('manfaat')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="cara_penggunaan" class="form-label">Cara Penggunaan</label>
                <textarea id="cara_penggunaan" name="cara_penggunaan" rows="3" class="form-control @error('cara_penggunaan') is-invalid @enderror">{{ old('cara_penggunaan', $tanaman->cara_penggunaan) }}</textarea>
                @error('cara_penggunaan')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="foto" class="form-label">Ganti Foto Tanaman</label>
                <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" onchange="previewImage(this, 'editTanamanPreview')">
                <span class="form-hint">Biarkan kosong jika tidak ingin mengganti foto saat ini. Maksimal 2 MB.</span>
                @error('foto')
                    <span class="form-error">{{ $message }}</span>
                @enderror
                <div class="mt-3 flex-gap-md">
                    <div>
                        <span class="form-hint block mb-1">Foto Saat Ini:</span>
                        <img src="{{ $tanaman->foto_url }}" alt="{{ $tanaman->nama_tanaman }}" class="upload-preview">
                    </div>
                    <div>
                        <span class="form-hint block mb-1">Pratinjau Foto Baru:</span>
                        <img id="editTanamanPreview" src="#" alt="Pratinjau Foto Baru" class="upload-preview hidden">
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.tanaman.index') }}" class="btn-outline-cream">Batal</a>
                <button type="submit" class="btn-forest-solid">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
@endsection
