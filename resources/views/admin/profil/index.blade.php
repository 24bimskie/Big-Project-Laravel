@extends('layouts.app')

@section('title', 'Kelola Profil Desa')
@section('page-title', 'Kelola Profil Desa')
@section('page-subtitle', 'Kelola sejarah, deskripsi, lokasi, dan informasi penting Desa Wisata Herbal')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/andoherb-admin.css') }}">
@endpush

@section('content')

<!-- ======== HEADER HALAMAN ======== -->
<div class="ad-page-head">
    <div>
        <h2>Data Informasi Profil Desa - Ando Herb</h2>
        <p>Kelola sejarah, deskripsi, lokasi, dan informasi penting Desa Wisata Herbal</p>
    </div>
    <a href="{{ route('admin.profil.index', request()->except('edit')) }}#formProfil" class="ad-btn ad-btn-primary">
        <i data-lucide="plus"></i> Tambah Informasi
    </a>
</div>

<!-- ======== NOTIFIKASI ======== -->
@if (session('success'))
    <div class="ad-alert ad-alert-success">
        <i data-lucide="circle-check"></i> {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="ad-alert ad-alert-error">
        <i data-lucide="circle-alert"></i>
        <div>
            <strong>Data belum bisa disimpan:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- ======== FORM ======== -->
<section class="ad-card" id="formProfil">
    <div class="ad-card-head">
        <h3>{{ $editing ? 'Ubah Informasi Profil Desa' : 'Form Informasi Profil Desa' }}</h3>
        <div class="ad-card-icons">
            <i data-lucide="square-pen"></i>
            <i data-lucide="plus"></i>
        </div>
    </div>

    <form method="POST"
          action="{{ $editing ? route('admin.profil.update', $editing) : route('admin.profil.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="ad-form-grid">
            <div class="ad-field ad-area-nama">
                <label for="nama_desa">Nama Informasi</label>
                <input type="text" id="nama_desa" name="nama_desa" maxlength="150" required
                       placeholder="Contoh: Sejarah &amp; Asal-Usul Desa"
                       value="{{ old('nama_desa', $editing?->nama_desa) }}">
            </div>

            <div class="ad-field ad-area-desk">
                <label for="deskripsi_desa">Deskripsi</label>
                <textarea id="deskripsi_desa" name="deskripsi_desa" rows="1" required
                          placeholder="Tulis deskripsi singkat...">{{ old('deskripsi_desa', $editing?->deskripsi_desa) }}</textarea>
            </div>

            <div class="ad-field ad-area-informasi">
                <label for="informasi_wisata">Informasi Wisata &amp; Fasilitas</label>
                <textarea id="informasi_wisata" name="informasi_wisata" rows="2"
                          placeholder="Tur kebun, workshop jamu, fasilitas, tiket, dan paket wisata...">{{ old('informasi_wisata', $editing?->informasi_wisata) }}</textarea>
            </div>

            <div class="ad-field ad-area-foto">
                <label>Upload Foto Informasi</label>
                <label class="ad-upload" id="uploadZone" for="fotoInput">
                    <span class="ad-upload-preview" id="fotoPreview">
                        @if ($editing && $editing->foto)
                            <img src="{{ $editing->foto_url }}" alt="Foto saat ini">
                        @else
                            <i data-lucide="image-plus"></i>
                        @endif
                    </span>
                    <span class="ad-upload-text">
                        <strong>Upload Foto Informasi</strong>
                        <small>Klik atau seret foto di sini<br>(JPG/PNG, maks 2MB)</small>
                    </span>
                </label>
                <input type="file" id="fotoInput" name="foto" accept="image/png,image/jpeg,image/webp" hidden>
            </div>

            <div class="ad-field ad-area-alamat">
                <label for="alamat">Lokasi / Alamat</label>
                <input type="text" id="alamat" name="alamat" maxlength="255" required
                       placeholder="Contoh: Dusun Krajan, RT 02 / RW 04"
                       value="{{ old('alamat', $editing?->alamat) }}">
            </div>

            <div class="ad-field ad-area-jarak">
                <label for="jarak_tempuh">Jarak Tempuh</label>
                <input type="text" id="jarak_tempuh" name="jarak_tempuh" maxlength="150" required
                       placeholder="Contoh: 45 Menit dari Pusat Kota / 22 km"
                       value="{{ old('jarak_tempuh', $editing?->jarak_tempuh) }}">
            </div>

            <div class="ad-field ad-area-jam">
                <label for="jam_operasional">Jam Operasional</label>
                <input type="text" id="jam_operasional" name="jam_operasional" maxlength="150"
                       placeholder="Contoh: Setiap hari, 07.30–16.30 WIB"
                       value="{{ old('jam_operasional', $editing?->jam_operasional) }}">
            </div>

            <div class="ad-field ad-area-maps">
                <label for="maps_url">Link Google Maps</label>
                <input type="url" id="maps_url" name="maps_url" maxlength="2048"
                       placeholder="https://maps.google.com/..."
                       value="{{ old('maps_url', $editing?->maps_url) }}">
            </div>

            <div class="ad-field ad-area-telepon">
                <label for="nomor_telepon">Nomor Telepon</label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" maxlength="30"
                       value="{{ old('nomor_telepon', $editing?->nomor_telepon) }}">
            </div>

            <div class="ad-field ad-area-email">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" maxlength="150"
                       value="{{ old('email', $editing?->email) }}">
            </div>

            <div class="ad-field ad-area-luas">
                <label for="luas_wilayah">Luas Wilayah</label>
                <input type="text" id="luas_wilayah" name="luas_wilayah" maxlength="100"
                       placeholder="Contoh: 4,5 Ha"
                       value="{{ old('luas_wilayah', $editing?->luas_wilayah) }}">
            </div>

            <div class="ad-field ad-area-penduduk">
                <label for="jumlah_penduduk">Jumlah Penduduk</label>
                <input type="number" id="jumlah_penduduk" name="jumlah_penduduk" min="0"
                       value="{{ old('jumlah_penduduk', $editing?->jumlah_penduduk) }}">
            </div>

            <div class="ad-field ad-area-visi">
                <label for="visi_misi">Visi &amp; Misi</label>
                <textarea id="visi_misi" name="visi_misi" rows="2"
                          placeholder="Tuliskan visi dan misi pengelolaan desa wisata">{{ old('visi_misi', $editing?->visi_misi) }}</textarea>
            </div>

            <div class="ad-field ad-area-utama">
                <label>
                    <input type="checkbox" name="is_utama" value="1"
                           {{ old('is_utama', $editing?->is_utama) ? 'checked' : '' }}>
                    Jadikan profil utama
                </label>
            </div>
        </div>

        <div class="ad-form-actions">
            <a href="{{ route('admin.profil.index', request()->except('edit')) }}" class="ad-btn ad-btn-light">Batal</a>
            <button type="submit" class="ad-btn ad-btn-primary">Simpan Data</button>
        </div>
    </form>
</section>

<!-- ======== TABEL ======== -->
<section class="ad-card ad-card-table">
    <div class="ad-card-head">
        <h3>Tabel Informasi Desa</h3>
    </div>

    <div class="ad-table-wrap">
        <table class="ad-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Informasi</th>
                    <th>Deskripsi</th>
                    <th>Lokasi</th>
                    <th>Jarak Tempuh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profils as $p)
                    <tr class="{{ $editing && $editing->id === $p->id ? 'is-editing' : '' }}">
                        <td>{{ $profils->firstItem() + $loop->index }}</td>
                        <td><img src="{{ $p->foto_url }}" alt="{{ $p->nama_desa }}" class="ad-thumb"></td>
                        <td>
                            <div class="ad-ellipsis ad-w-name">{{ $p->nama_desa }}</div>
                            @if ($p->is_utama)
                                <span class="badge-sage" style="display:inline-block; margin-top:6px;">Profil Utama</span>
                            @endif
                        </td>
                        <td><div class="ad-ellipsis ad-w-desc">{{ $p->deskripsi_desa }}</div></td>
                        <td><div class="ad-ellipsis ad-w-loc">{{ $p->alamat }}</div></td>
                        <td><div class="ad-ellipsis ad-w-dist">{{ $p->jarak_tempuh ?: '-' }}</div></td>
                        <td>
                            <div class="ad-actions">
                                <a href="{{ route('admin.profil.index', array_merge(request()->except('edit'), ['edit' => $p->id])) }}#formProfil"
                                   class="ad-btn-sm ad-btn-edit">
                                    <i data-lucide="pencil"></i> Edit
                                </a>

                                <form method="POST" action="{{ route('admin.profil.destroy', $p) }}"
                                      onsubmit="return confirm('Hapus data &quot;{{ addslashes($p->nama_desa) }}&quot;?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="ad-btn-sm ad-btn-delete"
                                            @disabled($p->is_utama)
                                            title="{{ $p->is_utama ? 'Profil utama tidak dapat dihapus' : 'Hapus data' }}">
                                        <i data-lucide="trash-2"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="ad-empty">Belum ada data informasi desa.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="ad-table-foot">
        <span>Menampilkan {{ $profils->firstItem() ?? 0 }}-{{ $profils->lastItem() ?? 0 }} dari {{ $profils->total() }} data</span>

        <div class="ad-pagination">
            @if ($profils->onFirstPage())
                <span class="ad-page ad-page-disabled"><i data-lucide="chevron-left"></i></span>
            @else
                <a href="{{ $profils->previousPageUrl() }}" class="ad-page"><i data-lucide="chevron-left"></i></a>
            @endif

            @foreach ($profils->getUrlRange(1, $profils->lastPage()) as $page => $url)
                <a href="{{ $url }}" class="ad-page {{ $page == $profils->currentPage() ? 'active' : '' }}">{{ $page }}</a>
            @endforeach

            @if ($profils->hasMorePages())
                <a href="{{ $profils->nextPageUrl() }}" class="ad-page ad-page-next">Next <i data-lucide="chevron-right"></i></a>
            @else
                <span class="ad-page ad-page-next ad-page-disabled">Next <i data-lucide="chevron-right"></i></span>
            @endif
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
    const fotoInput = document.getElementById('fotoInput');
    const fotoPreview = document.getElementById('fotoPreview');
    const uploadZone = document.getElementById('uploadZone');

    function tampilkanPreview() {
        const file = fotoInput.files[0];
        if (!file) return;

        if (file.size > 2 * 1024 * 1024) {
            alert('Ukuran foto maksimal 2MB.');
            fotoInput.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = (e) => {
            fotoPreview.innerHTML = '<img src="' + e.target.result + '" alt="Preview foto">';
        };
        reader.readAsDataURL(file);
    }

    fotoInput.addEventListener('change', tampilkanPreview);

    ['dragenter', 'dragover'].forEach(evt =>
        uploadZone.addEventListener(evt, (e) => { e.preventDefault(); uploadZone.classList.add('dragover'); })
    );
    ['dragleave', 'drop'].forEach(evt =>
        uploadZone.addEventListener(evt, (e) => { e.preventDefault(); uploadZone.classList.remove('dragover'); })
    );
    uploadZone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files.length) {
            fotoInput.files = e.dataTransfer.files;
            tampilkanPreview();
        }
    });
</script>
@endpush