@extends('layouts.app')

@section('title', 'Detail Tanaman - ' . $tanaman->nama_tanaman)
@section('page-title', 'Detail Tanaman Herbal')
@section('page-subtitle', 'Informasi lengkap tanaman obat dan daftar resep herbal terkait')

@section('content')
    <div class="panel-card">
        <div class="panel-card-header-simple mb-6">
            <div class="flex-gap-sm align-center">
                <span class="badge-sage">{{ $tanaman->kategori }}</span>
                <h2 class="panel-card-title">{{ $tanaman->nama_tanaman }}</h2>
                <span class="italic text-muted">({{ $tanaman->nama_ilmiah }})</span>
            </div>
            <div class="action-btn-group">
                <a href="{{ route('admin.tanaman.edit', $tanaman) }}" class="btn-outline-sm">
                    <i data-lucide="pencil"></i>
                    <span>Edit</span>
                </a>
                <a href="{{ route('admin.tanaman.index') }}" class="btn-outline-cream">
                    <i data-lucide="arrow-left"></i>
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="detail-split-grid">
            <div>
                <img src="{{ $tanaman->foto_url }}" alt="{{ $tanaman->nama_tanaman }}" class="detail-photo">
            </div>
            <div class="stack-md">
                <div>
                    <span class="info-tile-label">Deskripsi Tanaman</span>
                    <p class="catalog-card-desc mt-1">{!! nl2br(e($tanaman->deskripsi)) !!}</p>
                </div>

                <div class="highlight-box-sage">
                    <span class="info-tile-label">Manfaat &amp; Khasiat Tradisional</span>
                    <p class="catalog-card-benefit mt-1">{!! nl2br(e($tanaman->manfaat)) !!}</p>
                </div>

                <div>
                    <span class="info-tile-label">Cara Penggunaan</span>
                    <p class="catalog-card-desc mt-1">{!! nl2br(e($tanaman->cara_penggunaan ?? 'Belum dicantumkan petunjuk penggunaan khusus.')) !!}</p>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-top-cream">
            <h3 class="panel-card-title mb-3">Resep Herbal Terkait ({{ $tanaman->reseps->count() }})</h3>
            @if ($tanaman->reseps->isEmpty())
                <p class="text-muted text-sm">Belum ada resep herbal yang dihubungkan dengan tanaman ini.</p>
            @else
                <div class="related-list">
                    @foreach ($tanaman->reseps as $resepItem)
                        <a href="{{ route('admin.resep.show', $resepItem) }}" class="related-chip-link">
                            <i data-lucide="book-open"></i>
                            <span>{{ $resepItem->nama_resep }}</span>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
