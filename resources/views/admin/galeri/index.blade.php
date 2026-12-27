@extends('layouts.app')

@section('title', 'Kelola Galeri Desa')
@section('page-title', 'Kelola Galeri Desa')
@section('page-subtitle', 'Kelola dokumentasi dan foto kegiatan Desa Wisata Herbal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/andoherb-admin.css') }}">
@endpush

@section('content')
{{-- Header menampilkan batas jumlah foto dan ukuran unggahan yang diizinkan. --}}
<div class="ad-page-head">
    <div>
        <h2>Galeri Desa Wisata</h2>
        <p>Maksimal {{ $maksFoto }} foto, ukuran maksimal {{ $maksKb / 1024 }} MB per foto (JPG, PNG, atau WebP).</p>
    </div>
</div>

@if (session('success'))
    <div class="ad-alert ad-alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="ad-alert ad-alert-error">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- Form ini dipakai untuk menambah foto baru maupun mengubah foto terpilih. --}}
<section class="ad-card" id="formGaleri">
    <div class="ad-card-head">
        <h3>{{ $editing ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri' }}</h3>
    </div>

    @if ($penuh && ! $editing)
        <div class="empty-state-card gallery-empty-state">
            <p class="empty-state-title">Galeri sudah penuh ({{ $maksFoto }}/{{ $maksFoto }})</p>
            <p class="empty-state-sub">Hapus salah satu foto di daftar bawah, atau pilih Edit untuk mengganti foto yang ada.</p>
        </div>
    @else
        <form method="POST"
              id="formGaleriInput"
              action="{{ $editing ? route('admin.galeri.update', $editing) : route('admin.galeri.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="ad-form-grid">
                <div class="ad-field">
                    <label for="judul">Judul Foto</label>
                    <input type="text" id="judul" name="judul" maxlength="150" required
                           value="{{ old('judul', $editing?->judul) }}"
                           placeholder="Contoh: Pembibitan Tanaman TOGA">
                </div>

                <div class="ad-field">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" maxlength="255"
                           value="{{ old('keterangan', $editing?->keterangan) }}"
                           placeholder="Contoh: Kebun Pembibitan Blok A">
                </div>

                <div class="ad-field">
                    <label for="urutan">Urutan Tampil</label>
                    <input type="number" id="urutan" name="urutan" min="0" max="255"
                           value="{{ old('urutan', $editing?->urutan ?? 0) }}">
                </div>

                <div class="ad-field">
                    <label for="foto">Foto</label>
                    @if ($editing)
                        <img src="{{ $editing->foto_url }}" alt="{{ $editing->judul }}" class="ad-thumb" style="margin-bottom:10px;">
                        <small>Biarkan kosong jika foto tidak ingin diganti.</small>
                    @endif
                    <img id="fotoPreviewBaru" src="" alt="Preview foto baru" class="ad-thumb" style="display:none; margin-bottom:10px;">
                    <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
                           {{ $editing ? '' : 'required' }}>
                </div>
            </div>

            <div class="ad-form-actions">
                @if ($editing)
                    <a href="{{ route('admin.galeri.index') }}" class="ad-btn ad-btn-light">Batal</a>
                @endif
                <button type="submit" class="ad-btn ad-btn-primary">Simpan Foto</button>
            </div>
        </form>
    @endif
</section>

{{-- Daftar galeri menyediakan aksi edit dan hapus untuk setiap foto. --}}
<section class="ad-card ad-card-table">
    <div class="ad-card-head">
        <h3>Daftar Galeri ({{ $galeris->count() }}/{{ $maksFoto }})</h3>
    </div>

    <div class="gallery-grid">
        @forelse ($galeris as $galeri)
            <article class="gallery-card">
                <img src="{{ $galeri->foto_url }}" alt="{{ $galeri->judul }}">
                <div class="gallery-caption">
                    <h4>{{ $galeri->judul }}</h4>
                    @if ($galeri->keterangan)
                        <span>{{ $galeri->keterangan }}</span>
                    @endif
                    <div style="margin-top:10px; display:flex; gap:8px;">
                        <a href="{{ route('admin.galeri.index', ['edit' => $galeri->id]) }}#formGaleri"
                           class="ad-btn-sm ad-btn-edit">Edit</a>
                        <form method="POST" action="{{ route('admin.galeri.destroy', $galeri) }}"
                              onsubmit="return confirm('Hapus foto ini dari galeri?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="ad-btn-sm ad-btn-delete">Hapus</button>
                        </form>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state-card gallery-empty-state">
                <p class="empty-state-title">Galeri masih kosong</p>
                <p class="empty-state-sub">Tambahkan foto pertama melalui formulir di atas. Format yang didukung JPG, PNG, atau WebP, maksimal {{ $maksKb / 1024 }} MB per foto.</p>
            </div>
        @endforelse
    </div>
</section>
@endsection

@push('scripts')
<script>
    // Periksa ukuran foto di browser agar admin tidak menunggu upload yang pasti ditolak server.
    const inputFoto = document.getElementById('foto');
    const batasByte = {{ $maksKb }} * 1024;

    if (inputFoto) {
        inputFoto.addEventListener('change', () => {
            const file = inputFoto.files[0];
            if (file && file.size > batasByte) {
                alert('Ukuran foto maksimal {{ $maksKb / 1024 }} MB.');
                inputFoto.value = '';
                return;
            }

            if (file) {
                const reader = new FileReader();
                reader.onload = (event) => {
                    const preview = document.getElementById('fotoPreviewBaru');
                    preview.src = event.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }
</script>
@endpush