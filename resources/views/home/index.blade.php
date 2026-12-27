@extends('layouts.app')

@section('title', 'andoherb')

@section('content')

@php
    $namaDesaPublik = $profilUtama?->nama_desa ?? 'Desa Wisata Herbal';
@endphp

@if (($activeTab ?? 'home') === 'home')
    <!-- HERO SECTION -->
    <section class="hero-section">
        <div class="hero-bg">
            <img src="{{ asset('images/default/HeroBg.jpeg') }}" alt="Kebun Edukasi Tanaman Obat {{ $namaDesaPublik }}">
            <div class="hero-overlay"></div>
        </div>

        <div class="container-app hero-content-wrap">
            <div class="hero-text-box">
                <span class="hero-badge">
                    <i data-lucide="leaf"></i>
                    Agrowisata &amp; Konservasi Biofarmaka
                </span>
                <h1 class="hero-title">Jelajahi {{ $namaDesaPublik }}</h1>
                <p class="hero-subtitle">
                    Wisata edukasi tanaman herbal, pelestarian tanaman obat, dan pengembangan jamu tradisional berbasis potensi lokal.
                </p>
                <div class="hero-actions">
                    <a href="{{ route('pengunjung.tanaman') }}" class="btn-sage-solid">
                        <i data-lucide="search"></i>
                        <span>Jelajahi Tanaman Obat</span>
                    </a>
                    <a href="{{ route('pengunjung.profil') }}" class="btn-glass-light">
                        <span>Kenali Desa Kami</span>
                        <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Statistik Ringkas dari Database -->
            <div class="hero-stats-grid">
                <div class="hero-stat-card">
                    <span class="hero-stat-value">{{ $totalTanaman }} Jenis</span>
                    <span class="hero-stat-label">Koleksi Tanaman Obat Terdata</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value">{{ $totalResep }} Resep</span>
                    <span class="hero-stat-label">Ramuan Herbal Terstandar</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value">{{ $profilUtama->luas_wilayah ?? '4,5 Ha' }}</span>
                    <span class="hero-stat-label">Luas Kebun Edukasi Organik</span>
                </div>
                <div class="hero-stat-card">
                    <span class="hero-stat-value">100%</span>
                    <span class="hero-stat-label">Transparansi Dana Desa</span>
                </div>
            </div>
        </div>
    </section>

    <!-- BAGIAN PROFIL & SEJARAH DESA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="section-header-row">
                <div>
                    <span class="section-eyebrow">Tentang Kami</span>
                    <h2 class="section-heading">Profil &amp; Sejarah {{ $namaDesaPublik }}</h2>
                </div>
                <a href="{{ route('pengunjung.profil') }}" class="link-arrow-forest">
                    <span>Lihat Profil Selengkapnya</span>
                    <i data-lucide="arrow-up-right"></i>
                </a>
            </div>

            @if ($profils->isEmpty())
                <div class="empty-state-card">
                    <p class="empty-state-title">Profil desa sedang disiapkan</p>
                    <p class="empty-state-sub">Informasi profil dan sejarah akan ditampilkan di sini setelah tersedia.</p>
                </div>
            @else
                <div class="grid-2-col">
                    @foreach ($profils->take(2) as $profil)
                        <article class="card-editorial">
                            <div class="card-editorial-img">
                                <img src="{{ $profil->foto_url }}" alt="{{ $profil->nama_desa }}">
                            </div>
                            <div class="card-editorial-body">
                                <div>
                                    <h3 class="card-editorial-title">{{ $profil->nama_desa }}</h3>
                                    <p class="card-editorial-text">{{ \Illuminate\Support\Str::limit($profil->deskripsi_desa, 220) }}</p>
                                </div>
                                <div class="card-editorial-meta">
                                    <div class="meta-line">
                                        <i data-lucide="map-pin"></i>
                                        <span>{{ $profil->alamat }}</span>
                                    </div>
                                    <div class="meta-line meta-strong">
                                        <i data-lucide="navigation"></i>
                                        <span>Jarak Tempuh: {{ $profil->jarak_tempuh }}</span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <!-- INFORMASI LOKASI, ALAMAT & JARAK TEMPUH -->
    @php $utama = $profils->first(); @endphp
    <section class="section-sage-tinted">
        <div class="container-app">
            <div class="location-highlight-box">
                <div class="location-info-col">
                    <span class="badge-sage">
                        <i data-lucide="compass"></i> Akses &amp; Lokasi Kunjungan
                    </span>
                    <h2 class="section-heading">Kunjungi Kebun Edukasi Kami</h2>
                    <p class="section-desc">
                        {{ $utama->informasi_wisata ?? 'Kawasan agrowisata tanaman biofarmaka berhawa sejuk yang dilengkapi kebun percontohan, laboratorium simplisia, dan pendopo edukasi masyarakat.' }}
                    </p>
                    <div class="location-detail-cards">
                        <div class="info-tile">
                            <i data-lucide="map-pin"></i>
                            <div>
                                <span class="info-tile-label">Alamat Lengkap</span>
                                <p class="info-tile-value">{{ $utama->alamat ?? 'Alamat desa belum dilengkapi' }}</p>
                                @if ($utama && $utama->maps_url)
                                    <a href="{{ $utama->maps_url }}" target="_blank" rel="noopener" class="link-arrow-forest">
                                        <span>Buka di Google Maps</span>
                                        <i data-lucide="external-link"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                        <div class="grid-2-col-tight">
                            <div class="info-tile">
                                <i data-lucide="car"></i>
                                <div>
                                    <span class="info-tile-label">Jarak Tempuh</span>
                                    <p class="info-tile-value">{{ $utama->jarak_tempuh ?? '± 45 Menit dari Pusat Kota' }}</p>
                                </div>
                            </div>
                            <div class="info-tile">
                                <i data-lucide="clock"></i>
                                <div>
                                    <span class="info-tile-label">Jam Operasional</span>
                                    <p class="info-tile-value">{{ $utama->jam_operasional ?? 'Setiap Hari, 07.30 – 16.30 WIB' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="location-visual-col">
                    <div class="location-banner-card" style="background-image: linear-gradient(to top, rgba(15,36,25,0.88), rgba(22,51,36,0.35)), url('{{ $utama ? $utama->foto_url : asset('images/default/KebunHerbal.jpeg') }}');">
                        <span class="coord-pill">
                            <i data-lucide="navigation-2"></i>
                            {{ $namaDesaPublik }}
                        </span>
                        <div>
                            <h3 class="location-banner-title">Rute Wisatawan &amp; Rombongan</h3>
                            <p class="location-banner-sub">Tersedia area parkir luas, pendopo pertemuan edukasi, kebun pembibitan organik, dan pemandu lokal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- GALERI FOTO DESA WISATA -->
    {{-- Tampilkan dokumentasi galeri dari tabel galeris pada halaman beranda. --}}
    <section class="section-cream">
        <div class="container-app">
            <div class="section-header-center">
                <span class="section-eyebrow">Dokumentasi Kegiatan</span>
                <h2 class="section-heading">Galeri {{ $namaDesaPublik }}</h2>
                <p class="section-desc">Suasana kebun biofarmaka, praktik panen rimpang, dan lokakarya pengolahan jamu tradisional bersama warga desa.</p>
            </div>

            <div class="gallery-carousel-toolbar">
                <span><i data-lucide="move-horizontal"></i> Geser untuk melihat foto lainnya</span>
                <div class="gallery-carousel-controls">
                    <button type="button" data-gallery-scroll="prev" aria-label="Foto sebelumnya"><i data-lucide="arrow-left"></i></button>
                    <button type="button" data-gallery-scroll="next" aria-label="Foto berikutnya"><i data-lucide="arrow-right"></i></button>
                </div>
            </div>
            <div class="gallery-grid gallery-carousel" tabindex="0" aria-label="Galeri foto desa">
                @forelse ($galeris as $galeri)
                    <div class="gallery-card">
                        <button type="button" class="gallery-image-button"
                                onclick="openGalleryImage(this)"
                                data-image="{{ $galeri->foto_url }}"
                                data-title="{{ $galeri->judul }}"
                                data-caption="{{ $galeri->keterangan }}"
                                aria-label="Perbesar foto: {{ $galeri->judul }}">
                            <img src="{{ $galeri->foto_url }}" alt="{{ $galeri->judul }}">
                        </button>
                        <div class="gallery-caption">
                            <h4>{{ $galeri->judul }}</h4>
                            @if ($galeri->keterangan)
                                <span>{{ $galeri->keterangan }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state-card gallery-empty-state">
                        <p class="empty-state-title">Galeri desa sedang disiapkan</p>
                        <p class="empty-state-sub">Foto suasana dan kegiatan desa akan ditampilkan di sini setelah tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@elseif ($activeTab === 'profil')
    <!-- HALAMAN PROFIL DESA -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Profil Wilayah &amp; Sejarah</span>
                <h1 class="page-main-title">{{ $namaDesaPublik }}</h1>
                <p class="section-desc">Kenali potensi {{ $namaDesaPublik }}, termasuk informasi wilayah, akses, fasilitas, dan jam kunjungan.</p>
            </div>

            @if ($profils->isEmpty())
                <div class="empty-state-card">
                    <p class="empty-state-title">Profil desa sedang disiapkan</p>
                    <p class="empty-state-sub">Informasi profil dan sejarah akan ditampilkan di sini setelah tersedia.</p>
                </div>
            @else
                <div class="stack-lg">
                    @foreach ($profils as $profil)
                        <article class="profile-horizontal-card">
                            <div class="profile-horizontal-img">
                                <img src="{{ $profil->foto_url }}" alt="{{ $profil->nama_desa }}">
                            </div>
                            <div class="profile-horizontal-body">
                                <div>
                                    <span class="badge-sage">Profil Utama</span>
                                    <h2 class="card-editorial-title mt-2">{{ $profil->nama_desa }}</h2>
                                    <p class="card-editorial-text">{!! nl2br(e($profil->deskripsi_desa)) !!}</p>

                                    @if ($profil->informasi_wisata)
                                        <div class="highlight-box-sage mt-4">
                                            <span class="info-tile-label">Informasi Wisata &amp; Fasilitas</span>
                                            <p class="info-tile-value">{!! nl2br(e($profil->informasi_wisata)) !!}</p>
                                        </div>
                                    @endif
                                </div>

                                <div class="grid-2-col-tight pt-4 border-top-cream">
                                    <div class="info-tile">
                                        <i data-lucide="map-pin"></i>
                                        <div>
                                            <span class="info-tile-label">Alamat / Lokasi</span>
                                            <p class="info-tile-value">{{ $profil->alamat }}</p>
                                            @if ($profil->maps_url)
                                                <a href="{{ $profil->maps_url }}" target="_blank" rel="noopener noreferrer" class="link-arrow-forest">
                                                    <span>Lihat peta dan rute</span>
                                                    <i data-lucide="external-link"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="info-tile">
                                        <i data-lucide="navigation"></i>
                                        <div>
                                            <span class="info-tile-label">Jarak Tempuh</span>
                                            <p class="info-tile-value">{{ $profil->jarak_tempuh }}</p>
                                        </div>
                                    </div>
                                </div>

                                @if ($profil->jam_operasional || $profil->luas_wilayah || $profil->jumlah_penduduk || $profil->nomor_telepon || $profil->email)
                                    <div class="grid-2-col-tight">
                                        @if ($profil->jam_operasional)
                                            <div class="info-tile">
                                                <i data-lucide="clock"></i>
                                                <div>
                                                    <span class="info-tile-label">Jam Operasional</span>
                                                    <p class="info-tile-value">{{ $profil->jam_operasional }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($profil->luas_wilayah)
                                            <div class="info-tile">
                                                <i data-lucide="map"></i>
                                                <div>
                                                    <span class="info-tile-label">Luas Wilayah</span>
                                                    <p class="info-tile-value">{{ $profil->luas_wilayah }}</p>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($profil->jumlah_penduduk !== null)
                                            <div class="info-tile">
                                                <i data-lucide="users"></i>
                                                <div>
                                                    <span class="info-tile-label">Jumlah Penduduk</span>
                                                    <p class="info-tile-value">{{ number_format($profil->jumlah_penduduk, 0, ',', '.') }} jiwa</p>
                                                </div>
                                            </div>
                                        @endif

                                        @if ($profil->nomor_telepon || $profil->email)
                                            <div class="info-tile">
                                                <i data-lucide="contact"></i>
                                                <div>
                                                    <span class="info-tile-label">Kontak Pengelola</span>
                                                    @if ($profil->nomor_telepon)
                                                        <p class="info-tile-value">
                                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $profil->nomor_telepon) }}">{{ $profil->nomor_telepon }}</a>
                                                        </p>
                                                    @endif
                                                    @if ($profil->email)
                                                        <p class="info-tile-value">
                                                            <a href="mailto:{{ $profil->email }}">{{ $profil->email }}</a>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if ($profil->visi_misi)
                                    <div class="highlight-box-sage">
                                        <span class="info-tile-label">Visi &amp; Misi</span>
                                        <p class="info-tile-value">{!! nl2br(e($profil->visi_misi)) !!}</p>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section-sage-tinted">
        <div class="container-app">
            <div class="section-header-center">
                <span class="section-eyebrow">Dokumentasi Desa</span>
                <h2 class="section-heading">Galeri {{ $namaDesaPublik }}</h2>
                <p class="section-desc">Suasana kebun biofarmaka, kegiatan edukasi, dan pengelolaan tanaman obat.</p>
            </div>

            <div class="gallery-carousel-toolbar">
                <span><i data-lucide="move-horizontal"></i> Geser untuk melihat foto lainnya</span>
                <div class="gallery-carousel-controls">
                    <button type="button" data-gallery-scroll="prev" aria-label="Foto sebelumnya"><i data-lucide="arrow-left"></i></button>
                    <button type="button" data-gallery-scroll="next" aria-label="Foto berikutnya"><i data-lucide="arrow-right"></i></button>
                </div>
            </div>
            <div class="gallery-grid gallery-carousel" tabindex="0" aria-label="Galeri foto desa">
                @forelse ($galeris as $galeri)
                    <div class="gallery-card">
                        <button type="button" class="gallery-image-button"
                                onclick="openGalleryImage(this)"
                                data-image="{{ $galeri->foto_url }}"
                                data-title="{{ $galeri->judul }}"
                                data-caption="{{ $galeri->keterangan }}"
                                aria-label="Perbesar foto: {{ $galeri->judul }}">
                            <img src="{{ $galeri->foto_url }}" alt="{{ $galeri->judul }}">
                        </button>
                        <div class="gallery-caption">
                            <h4>{{ $galeri->judul }}</h4>
                            @if ($galeri->keterangan)
                                <span>{{ $galeri->keterangan }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state-card gallery-empty-state">
                        <p class="empty-state-title">Galeri desa sedang disiapkan</p>
                        <p class="empty-state-sub">Foto suasana dan kegiatan desa akan ditampilkan di sini setelah tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@elseif ($activeTab === 'galeri')
    <!-- HALAMAN GALERI DESA -->
    <section class="section-sage-tinted">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Dokumentasi Desa</span>
                <h1 class="page-main-title">Galeri {{ $namaDesaPublik }}</h1>
                <p class="section-desc">Lihat suasana kebun, kegiatan edukasi, dan dokumentasi pengelolaan tanaman obat.</p>
            </div>

            <div class="gallery-carousel-toolbar">
                <span><i data-lucide="move-horizontal"></i> Geser untuk melihat foto lainnya</span>
                <div class="gallery-carousel-controls">
                    <button type="button" data-gallery-scroll="prev" aria-label="Foto sebelumnya"><i data-lucide="arrow-left"></i></button>
                    <button type="button" data-gallery-scroll="next" aria-label="Foto berikutnya"><i data-lucide="arrow-right"></i></button>
                </div>
            </div>
            <div class="gallery-grid gallery-carousel" tabindex="0" aria-label="Galeri foto desa">
                @forelse ($galeris as $galeri)
                    <div class="gallery-card">
                        <button type="button" class="gallery-image-button"
                                onclick="openGalleryImage(this)"
                                data-image="{{ $galeri->foto_url }}"
                                data-title="{{ $galeri->judul }}"
                                data-caption="{{ $galeri->keterangan }}"
                                aria-label="Perbesar foto: {{ $galeri->judul }}">
                            <img src="{{ $galeri->foto_url }}" alt="{{ $galeri->judul }}">
                        </button>
                        <div class="gallery-caption">
                            <h4>{{ $galeri->judul }}</h4>
                            @if ($galeri->keterangan)
                                <span>{{ $galeri->keterangan }}</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="empty-state-card gallery-empty-state">
                        <p class="empty-state-title">Galeri desa sedang disiapkan</p>
                        <p class="empty-state-sub">Foto suasana dan kegiatan desa akan ditampilkan di sini setelah tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

@elseif ($activeTab === 'tanaman')
    <!-- HALAMAN TANAMAN OBAT -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Katalog Biofarmaka</span>
                <h1 class="page-main-title">Katalog Tanaman Obat Desa</h1>
                <p class="section-desc">Telusuri koleksi tanaman obat berdasarkan nama tanaman, nama ilmiah, maupun kategori bagian yang dimanfaatkan.</p>
            </div>

            <form method="GET" action="{{ route('pengunjung.tanaman') }}" class="filter-bar-card">
                <div class="filter-input-group">
                    <i data-lucide="search"></i>
                    <input type="text" name="q" value="{{ $searchQuery ?? '' }}" placeholder="Cari nama tanaman atau nama ilmiah...">
                </div>
                <select name="kategori" class="filter-select drop-down">
                    <option value="">Semua Kategori</option>
                    @foreach (['Rimpang', 'Daun', 'Buah', 'Bunga', 'Lainnya'] as $kat)
                        <option value="{{ $kat }}" {{ ($filterKategori ?? '') === $kat ? 'selected' : '' }}>Kategori: {{ $kat }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-forest-solid">Terapkan Filter</button>
                @if (!empty($searchQuery) || !empty($filterKategori))
                    <a href="{{ route('pengunjung.tanaman') }}" class="btn-outline-cream">Reset</a>
                @endif
            </form>

            @if ($tanamans->isEmpty())
                <div class="empty-state-card">
                    <p class="empty-state-title">Tanaman obat tidak ditemukan</p>
                    <p class="empty-state-sub">Ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                </div>
            @else
                <div class="grid-3-col">
                    @foreach ($tanamans as $tanaman)
                        <article class="catalog-card">
                            <div class="catalog-card-img">
                                <img src="{{ $tanaman->foto_url }}" alt="{{ $tanaman->nama_tanaman }}">
                                <span class="catalog-badge-dark">{{ $tanaman->kategori }}</span>
                            </div>
                            <div class="catalog-card-body">
                                <div>
                                    <h3 class="catalog-card-title">{{ $tanaman->nama_tanaman }}</h3>
                                    <p class="catalog-card-latin">{{ $tanaman->nama_ilmiah }}</p>
                                    <p class="catalog-card-desc">{{ \Illuminate\Support\Str::limit($tanaman->deskripsi, 120) }}</p>
                                    <div class="highlight-box-sage">
                                        <span class="info-tile-label">Kegunaan Tradisional</span>
                                        <p class="catalog-card-benefit">{{ \Illuminate\Support\Str::limit($tanaman->manfaat, 110) }}</p>
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn-forest-solid w-full mt-4"
                                    data-nama="{{ $tanaman->nama_tanaman }}"
                                    data-ilmiah="{{ $tanaman->nama_ilmiah }}"
                                    data-kategori="{{ $tanaman->kategori }}"
                                    data-deskripsi="{{ $tanaman->deskripsi }}"
                                    data-manfaat="{{ $tanaman->manfaat }}"
                                    data-penggunaan="{{ $tanaman->cara_penggunaan ?? 'Dapat direbus sebagai wedang herbal atau dikeringkan menjadi simplisia sesuai takaran wajar.' }}"
                                    data-foto="{{ $tanaman->foto_url }}"
                                    onclick="openVisitorTanamanModal(this)">
                                    <span>Lihat Detail</span>
                                    <i data-lucide="arrow-right"></i>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@elseif ($activeTab === 'resep')
    <!-- HALAMAN RESEP HERBAL -->
    <section class="section-cream">
        <div class="container-app">
            <div class="page-intro-header">
                <span class="section-eyebrow">Racikan Tradisional</span>
                <h1 class="page-main-title">Katalog Resep &amp; Olahan Herbal</h1>
                <p class="section-desc">Panduan meracik olahan herbal khas {{ $namaDesaPublik }} lengkap dengan bahan utama, langkah pembuatan, dan informasi keamanan penggunaan.</p>
            </div>

            <form action="{{ route('pengunjung.resep') }}" method="GET" class="visitor-resep-search">
                <div class="visitor-resep-search-field">
                    <i data-lucide="search"></i>
                    <input type="text" name="q" value="{{ $searchQuery ?? '' }}" placeholder="Cari nama resep atau tanaman obat...">
                </div>

                <button type="submit" class="visitor-resep-search-button">Cari</button>

                @if (!empty($searchQuery))
                    <a href="{{ route('pengunjung.resep') }}" class="visitor-resep-reset">Reset</a>
                @endif
            </form>

            @if ($reseps->isEmpty())
                <div class="empty-state-card">
                    <p class="empty-state-title">Belum ada data resep herbal</p>
                    <p class="empty-state-sub">Silakan tambahkan resep olahan herbal melalui Panel Admin.</p>
                </div>
            @else
                <div class="grid-3-col">
                    @foreach ($reseps as $resep)
                        <article class="catalog-card">
                            <div class="catalog-card-img">
                                <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama_resep }}">
                                <span class="catalog-badge-cream">
                                    Bahan Utama: {{ $resep->tanaman->nama_tanaman ?? 'Herbal Pilihan' }}
                                </span>
                            </div>
                            <div class="catalog-card-body">
                                <div>
                                    <h3 class="catalog-card-title">{{ $resep->nama_resep }}</h3>
                                    @if ($resep->deskripsi)
                                        <p class="catalog-card-desc">{{ \Illuminate\Support\Str::limit($resep->deskripsi, 100) }}</p>
                                    @endif
                                    <div class="mt-2">
                                        <span class="info-tile-label">Bahan yang Digunakan:</span>
                                        <p class="catalog-card-pre">{{ \Illuminate\Support\Str::limit($resep->bahan, 120) }}</p>
                                    </div>
                                    <div class="highlight-box-amber mt-3">
                                        <span class="amber-label"><i data-lucide="shield-alert"></i> Manfaat &amp; Keamanan</span>
                                        <p class="amber-text">{{ \Illuminate\Support\Str::limit($resep->manfaat_keamanan, 110) }}</p>
                                    </div>
                                </div>

                                <button type="button"
                                    class="btn-forest-solid w-full mt-4"
                                    data-nama="{{ $resep->nama_resep }}"
                                    data-tanaman="{{ $resep->tanaman->nama_tanaman ?? 'Herbal Pilihan' }}"
                                    data-deskripsi="{{ $resep->deskripsi ?? '' }}"
                                    data-bahan="{{ $resep->bahan }}"
                                    data-langkah="{{ $resep->cara_pembuatan }}"
                                    data-keamanan="{{ $resep->manfaat_keamanan }}"
                                    data-foto="{{ $resep->foto_url }}"
                                    onclick="openVisitorResepModal(this)">
                                    <i data-lucide="book-open"></i>
                                    <span>Lihat Resep</span>
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

@elseif ($activeTab === 'dana')
    <!-- HALAMAN DANA DESA -->
    <section class="section-cream">
        <div class="container-app">

            <div class="page-intro-header">
                <span class="section-eyebrow">Akuntabilitas Publik</span>
                <h1 class="page-main-title">Transparansi Pengelolaan Dana Desa Wisata</h1>
                <p class="section-desc">
                    Laporan terbuka mengenai pemasukan, pengeluaran, dan saldo
                    pengelolaan dana desa wisata edukasi tanaman herbal.
                </p>
            </div>

            {{-- Ringkasan Keuangan --}}
            <div class="grid-3-col mb-6">
                <div class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-label">Total Pemasukan</span>
                        <span class="metric-icon emerald"><i data-lucide="trending-up"></i></span>
                    </div>
                    <div class="metric-value text-emerald">Rp {{ number_format($totalPemasukan ?? 0, 0, ',', '.') }}</div>
                    <span class="metric-sub emerald">Total dana yang diterima</span>
                </div>

                <div class="metric-card">
                    <div class="metric-card-top">
                        <span class="metric-label">Total Pengeluaran</span>
                        <span class="metric-icon amber"><i data-lucide="trending-down"></i></span>
                    </div>
                    <div class="metric-value text-amber">Rp {{ number_format($totalPengeluaran ?? 0, 0, ',', '.') }}</div>
                    <span class="metric-sub amber">Total dana yang digunakan</span>
                </div>

                <div class="metric-card forest-solid">
                    <div class="metric-card-top">
                        <span class="metric-label">Saldo Akhir</span>
                        <span class="metric-icon dark"><i data-lucide="wallet"></i></span>
                    </div>
                    <div class="metric-value">Rp {{ number_format($saldoAkhir ?? 0, 0, ',', '.') }}</div>
                    <span class="metric-sub">Pemasukan dikurangi pengeluaran</span>
                </div>
            </div>

            {{-- Grafik Keuangan --}}
            <div class="panel-card mb-6">
                <div class="panel-card-header">
                    <div>
                        <h3 class="panel-card-title">Grafik Pemasukan dan Pengeluaran</h3>
                        <p class="panel-card-sub">
                            Perbandingan transaksi bulanan tahun {{ $chartYear ?? date('Y') }}
                            (dalam juta rupiah)
                        </p>
                    </div>
                    <span class="pill-emerald">{{ $chartYear ?? date('Y') }}</span>
                </div>
                <div class="chart-canvas-wrap">
                    <canvas id="visitorDanaChart"></canvas>
                </div>
            </div>

            {{-- Filter dan Tabel Transaksi --}}
            <div class="panel-card no-pad">
                <div class="panel-card-header">
                    <div>
                        <h3 class="panel-card-title">Laporan Pemasukan dan Pengeluaran</h3>
                        <p class="panel-card-sub">
                            Menampilkan {{ $transaksis->count() }} transaksi
                            @if(request()->filled('bulan') || request()->filled('tahun'))
                                berdasarkan periode yang dipilih.
                            @else
                                dari seluruh periode.
                            @endif
                        </p>
                    </div>
                </div>

                <div class="p-4">
                    <form method="GET" action="{{ route('pengunjung.dana') }}" class="inline-filter-form">
                        <select name="bulan" class="filter-select-sm drop-down">
                            <option value="">Semua Bulan</option>
                            @foreach([
                                1 => 'Januari', 2 => 'Februari', 3 => 'Maret',
                                4 => 'April', 5 => 'Mei', 6 => 'Juni',
                                7 => 'Juli', 8 => 'Agustus', 9 => 'September',
                                10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                            ] as $num => $namaBln)
                                <option value="{{ $num }}" {{ (string)($filterBulan ?? '') === (string)$num ? 'selected' : '' }}>
                                    {{ $namaBln }}
                                </option>
                            @endforeach
                        </select>
                        <select name="tahun" class="filter-select-sm drop-down">
                            <option value="">Semua Tahun</option>
                            @foreach($availableYears ?? [] as $year)
                                <option value="{{ $year }}" {{ (string)($filterTahun ?? '') === (string)$year ? 'selected' : '' }}>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit" class="btn-forest-sm">
                            <i data-lucide="filter"></i> Filter
                        </button>

                        @if(request()->filled('bulan') || request()->filled('tahun'))
                            <a href="{{ route('pengunjung.dana') }}" class="btn-outline-sm">
                                <i data-lucide="refresh-ccw"></i> Reset
                            </a>
                        @endif
                    </form>
                </div>

                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Tanggal Transaksi</th>
                                <th>Jenis Transaksi</th>
                                <th>Keterangan</th>
                                <th class="text-right">Jumlah Dana</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transaksis as $trx)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="whitespace-nowrap">{{ $trx->tanggal_transaksi->format('d M Y') }}</td>
                                    <td>
                                        @if($trx->jenis_transaksi === 'pemasukan')
                                            <span class="pill-emerald">Pemasukan</span>
                                        @else
                                            <span class="pill-amber">Pengeluaran</span>
                                        @endif
                                    </td>
                                    <td class="font-medium">{{ $trx->keterangan }}</td>
                                    <td class="text-right whitespace-nowrap font-bold {{ $trx->jenis_transaksi === 'pemasukan' ? 'text-emerald' : 'text-amber' }}">
                                        {{ $trx->jenis_transaksi === 'pemasukan' ? '+' : '-' }}
                                        Rp {{ number_format($trx->jumlah_dana, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-8 text-muted">
                                        Belum ada transaksi pada periode yang dipilih.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endif

<!-- MODAL DETAIL TANAMAN OBAT -->
<div class="modal-backdrop hidden" id="visitorTanamanModal">
    <div class="modal-dialog">
        <div class="modal-hero">
            <img id="vtmFoto" src="" alt="">
            <button type="button" class="modal-close-btn" onclick="closeModal('visitorTanamanModal')">
                <i data-lucide="x"></i>
            </button>
            <span class="catalog-badge-dark bottom-left" id="vtmKategori"></span>
        </div>
        <div class="modal-body">
            <h3 class="catalog-card-title" id="vtmNama"></h3>
            <p class="catalog-card-latin" id="vtmIlmiah"></p>

            <div class="modal-section">
                <span class="info-tile-label">Deskripsi Tanaman</span>
                <p class="catalog-card-desc" id="vtmDeskripsi"></p>
            </div>
            <div class="highlight-box-sage">
                <span class="info-tile-label">Kegunaan &amp; Manfaat Tradisional</span>
                <p class="catalog-card-benefit" id="vtmManfaat"></p>
            </div>
            <div class="modal-section mt-3">
                <span class="info-tile-label">Informasi Penggunaan</span>
                <p class="catalog-card-desc" id="vtmPenggunaan"></p>
            </div>
        </div>
    </div>
</div>

<!-- MODAL DETAIL RESEP HERBAL -->
<div class="modal-backdrop hidden" id="visitorResepModal">
    <div class="modal-dialog">
        <div class="modal-hero">
            <img id="vrmFoto" src="" alt="">
            <button type="button" class="modal-close-btn" onclick="closeModal('visitorResepModal')">
                <i data-lucide="x"></i>
            </button>
            <span class="catalog-badge-cream bottom-left" id="vrmTanaman"></span>
        </div>
        <div class="modal-body">
            <h3 class="catalog-card-title" id="vrmNama"></h3>
            <p class="catalog-card-desc" id="vrmDeskripsi"></p>

            <div class="highlight-box-sage mt-3">
                <span class="info-tile-label">Bahan yang Digunakan</span>
                <p class="catalog-card-pre detail-resep-pelanggan" id="vrmBahan"></p>
            </div>

            <div class="modal-section mt-3">
                <span class="info-tile-label">Langkah-Langkah Pembuatan</span>
                <p class="catalog-card-pre detail-resep-pelanggan" id="vrmLangkah"></p>
            </div>

            <div class="highlight-box-amber mt-3">
                <span class="amber-label"><i data-lucide="shield-alert"></i> Manfaat &amp; Keamanan</span>
                <p class="amber-text detail-resep-pelanggan-manfaat" id="vrmKeamanan"></p>
            </div>
        </div>
    </div>
</div>

<div class="modal-backdrop hidden" id="galleryImageModal" role="dialog" aria-modal="true" aria-labelledby="galleryLightboxTitle">
    <div class="gallery-lightbox-dialog">
        <div class="gallery-lightbox-image-wrap">
            <img id="galleryLightboxImage" src="" alt="">
            <button type="button" class="gallery-lightbox-nav gallery-lightbox-prev" id="galleryLightboxPrev" aria-label="Foto sebelumnya">
                <i data-lucide="chevron-left"></i>
            </button>
            <button type="button" class="gallery-lightbox-nav gallery-lightbox-next" id="galleryLightboxNext" aria-label="Foto berikutnya">
                <i data-lucide="chevron-right"></i>
            </button>
            <button type="button" class="modal-close-btn" id="galleryLightboxClose" onclick="closeModal('galleryImageModal')" aria-label="Tutup foto">
                <i data-lucide="x"></i>
            </button>
        </div>
        <div class="gallery-lightbox-caption">
            <div>
                <h2 id="galleryLightboxTitle"></h2>
                <p id="galleryLightboxDescription"></p>
            </div>
            <span id="galleryLightboxCount" class="gallery-lightbox-count" aria-live="polite"></span>
        </div>
    </div>
</div>

@endsection

@push('scripts')
@if (($activeTab ?? '') === 'dana' && isset($chartData))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('visitorDanaChart');

    if (canvas && typeof Chart !== 'undefined') {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: @json($chartData['labels']),
                datasets: [
                    {
                        label: 'Pemasukan (Juta Rp)',
                        data: @json($chartData['pemasukan']),
                        backgroundColor: '#1E4631',
                        borderRadius: 6,
                        barPercentage: 0.65
                    },
                    {
                        label: 'Pengeluaran (Juta Rp)',
                        data: @json($chartData['pengeluaran']),
                        backgroundColor: '#D9A441',
                        borderRadius: 6,
                        barPercentage: 0.65
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top' },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' +
                                    context.parsed.y.toLocaleString('id-ID') + ' juta';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#EFE9DC' },
                        title: {
                            display: true,
                            text: 'Jumlah (Juta Rupiah)'
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
});
</script>
@endif
@endpush
