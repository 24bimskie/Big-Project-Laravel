
@extends('layouts.app')

@section('title', 'Tambah Tanaman Herbal - andoherb')
@section('page-title', 'Tambah Tanaman Herbal')
@section('page-subtitle', 'Tambahkan data tanaman biofarmaka baru ke dalam katalog desa wisata')

@section('content')
    <link rel="stylesheet" href="{{ asset('css/tanaman.css') }}">

    <div class="tanaman-page">
        <div class="panel-card form-card-max">

            <div class="panel-card-header-simple mb-6">
                <div>
                    <h2 class="panel-card-title">Formulir Tanaman Herbal Baru</h2>
                    <p class="panel-card-sub">
                        Isi informasi tanaman secara lengkap dan jelas
                    </p>
                </div>

                <a href="{{ route('admin.tanaman.index') }}" class="btn-outline-cream">
                    <i data-lucide="arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>

            <form action="{{ route('admin.tanaman.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="app-form">

                @csrf

                <div class="form-grid-3">
                    <div class="form-group">
                        <label for="nama_tanaman" class="form-label">
                            Nama Tanaman <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="nama_tanaman"
                               name="nama_tanaman"
                               value="{{ old('nama_tanaman') }}"
                               class="form-control @error('nama_tanaman') is-invalid @enderror"
                               placeholder="Contoh: Temulawak"
                               required>

                        @error('nama_tanaman')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama_ilmiah" class="form-label">
                            Nama Ilmiah <span class="req">*</span>
                        </label>
                        <input type="text"
                               id="nama_ilmiah"
                               name="nama_ilmiah"
                               value="{{ old('nama_ilmiah') }}"
                               class="form-control @error('nama_ilmiah') is-invalid @enderror"
                               placeholder="Contoh: Curcuma xanthorrhiza"
                               required>

                        @error('nama_ilmiah')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kategori" class="form-label">
                            Kategori <span class="req">*</span>
                        </label>
                        <select id="kategori"
                                name="kategori"
                                class="form-control @error('kategori') is-invalid @enderror"
                                required>
                            @foreach (['Rimpang', 'Daun', 'Buah', 'Bunga', 'Batang', 'Lainnya'] as $kat)
                                <option value="{{ $kat }}"
                                    {{ old('kategori', 'Rimpang') === $kat ? 'selected' : '' }}>
                                    {{ $kat }}
                                </option>
                            @endforeach
                        </select>

                        @error('kategori')
                            <span class="form-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="deskripsi" class="form-label">
                        Deskripsi Tanaman <span class="req">*</span>
                    </label>
                    <textarea id="deskripsi"
                              name="deskripsi"
                              rows="3"
                              class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="Jelaskan ciri fisik tanaman, habitat tumbuh, atau asal-usulnya..."
                              required>{{ old('deskripsi') }}</textarea>

                    @error('deskripsi')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="manfaat" class="form-label">
                        Manfaat &amp; Khasiat Tradisional <span class="req">*</span>
                    </label>
                    <textarea id="manfaat"
                              name="manfaat"
                              rows="3"
                              class="form-control @error('manfaat') is-invalid @enderror"
                              placeholder="Tuliskan manfaat atau kegunaan tradisional tanaman herbal..."
                              required>{{ old('manfaat') }}</textarea>

                    @error('manfaat')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cara_penggunaan" class="form-label">
                        Cara Penggunaan
                    </label>
                    <textarea id="cara_penggunaan"
                              name="cara_penggunaan"
                              rows="3"
                              class="form-control @error('cara_penggunaan') is-invalid @enderror"
                              placeholder="Contoh: Iris rimpang bersih, rebus dengan 2 gelas air selama 15 menit, saring dan minum hangat...">{{ old('cara_penggunaan') }}</textarea>

                    @error('cara_penggunaan')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="foto" class="form-label">Foto Tanaman</label>
                    <input type="file"
                           id="foto"
                           name="foto"
                           accept="image/jpeg,image/png,image/webp"
                           class="form-control @error('foto') is-invalid @enderror"
                           onchange="previewImage(this, 'createTanamanPreview')">

                    <span class="form-hint">
                        Format: JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </span>

                    @error('foto')
                        <span class="form-error">{{ $message }}</span>
                    @enderror

                    <div class="mt-3">
                        <img id="createTanamanPreview"
                             src="#"
                             alt="Pratinjau Foto Tanaman"
                             class="upload-preview hidden">
                    </div>
                </div>

                <div class="form-actions">
                    <a href="{{ route('admin.tanaman.index') }}"
                       class="btn-outline-cream">
                        Batal
                    </a>

                    <button type="submit" class="btn-forest-solid">
                        <i data-lucide="save"></i>
                        <span>Simpan Tanaman</span>
                    </button>
                </div>

            </form>
        </div>
    </div>
@endsection