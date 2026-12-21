@extends('layouts.app')

@section('title', 'Detail Resep - ' . $resep->nama_resep)
@section('page-title', 'Detail Resep Herbal')
@section('page-subtitle', 'Panduan lengkap bahan, cara pembuatan, dan keamanan penggunaan resep')

@section('content')
    <div class="panel-card">
        <div class="panel-card-header-simple mb-6">
            <div>
                <span class="badge-sage">
                    Tanaman Terkait: {{ $resep->tanaman->nama_tanaman ?? 'Herbal Pilihan / Umum' }}
                </span>
                <h2 class="panel-card-title mt-2">{{ $resep->nama_resep }}</h2>
            </div>
            <div class="action-btn-group detail-resep-actions">
                <a href="{{ route('admin.resep.edit', $resep) }}" class="btn-outline-sm">
                    <i data-lucide="pencil"></i>
                    <span>Edit</span>
                </a>
                <a href="{{ route('admin.resep.index') }}" class="btn-outline-cream">
                    <i data-lucide="arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="detail-split-grid">
            <div>
                <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama_resep }}" class="detail-photo">
            </div>
            <div class="stack-md">
                @if ($resep->deskripsi)
                    <div>
                        <span class="info-tile-label">Deskripsi Resep</span>
                        <p class="catalog-card-desc mt-1">{!! nl2br(e($resep->deskripsi)) !!}</p>
                    </div>
                @endif

                <div class="highlight-box-sage">
                    <span class="info-tile-label">Bahan yang Digunakan</span>
                    <p class="catalog-card-pre detail-resep-content">{!! nl2br(e($resep->bahan)) !!}</p>
                </div>

                <div>
                    <span class="info-tile-label">Langkah-Langkah Pembuatan</span>
                    <p class="catalog-card-pre detail-resep-content">{!! nl2br(e($resep->cara_pembuatan)) !!}</p>
                </div>

                <div class="highlight-box-amber">
                    <span class="amber-label"><i data-lucide="shield-alert"></i> Manfaat &amp; Keamanan</span>
                    <p class="amber-text mt-1">{!! nl2br(e($resep->manfaat_keamanan)) !!}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
