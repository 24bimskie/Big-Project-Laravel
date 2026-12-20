@extends('layouts.app')

@section('title', 'Kelola Resep Herbal - andoherb')
@section('page-title', 'Kelola Resep Herbal')
@section('page-subtitle', 'Kelola resep olahan tradisional, bahan, cara pembuatan, keamanan, dan foto')

@section('content')
    <div class="resep-index-page">
        <div class="resep-card resep-no-pad">
            <div class="resep-card-header">
                <div>
                    <h2 class="resep-card-title">Daftar Resep Herbal</h2>
                    <p class="resep-card-sub">
                        Total {{ $reseps->count() }} resep olahan herbal tercatat di database
                    </p>
                </div>

                <a href="{{ route('admin.resep.create') }}" class="resep-btn-primary">
                    <i data-lucide="plus"></i>
                    <span>Tambah Resep</span>
                </a>
            </div>

            <form action="{{ route('admin.resep.index') }}" method="GET" class="resep-search-form">
                <div class="resep-search-input">
                    <i data-lucide="search"></i>
                    <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama resep atau tanaman utama...">
                </div>

                <button type="submit" class="resep-search-button">Cari</button>

                @if (!empty($search))
                    <a href="{{ route('admin.resep.index') }}" class="resep-search-reset">Reset</a>
                @endif
            </form>

            <div class="resep-table-responsive">
                <table class="resep-table">
                    <thead>
                        <tr>
                            <th>Foto</th>
                            <th>Nama Resep</th>
                            <th>Tanaman Utama</th>
                            <th>Manfaat & Keamanan</th>
                            <th class="resep-text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($reseps as $resep)
                            <tr>
                                <td>
                                    <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama_resep }}" class="resep-thumbnail">
                                </td>

                                <td>
                                    <div class="resep-font-bold resep-text-forest">
                                        {{ $resep->nama_resep }}
                                    </div>

                                    @if ($resep->deskripsi)
                                        <p class="resep-cell-clamp resep-text-sm resep-text-muted resep-mt-1">
                                            {{ $resep->deskripsi }}
                                        </p>
                                    @endif
                                </td>

                                <td>
                                    @if ($resep->tanaman)
                                        <span class="resep-badge-sage">
                                            {{ $resep->tanaman->nama_tanaman }}
                                        </span>
                                    @else
                                        <span class="resep-pill-neutral">
                                            Tanaman Terhapus / Umum
                                        </span>
                                    @endif
                                </td>

                                <td class="resep-cell-wide">
                                    <p class="resep-cell-clamp">
                                        {{ $resep->manfaat_keamanan }}
                                    </p>
                                </td>

                                <td class="resep-text-center resep-nowrap">
                                    <div class="resep-action-group">
                                        <a href="{{ route('admin.resep.show', $resep) }}" class="resep-btn-outline" title="Detail">
                                            <i data-lucide="eye"></i>
                                            <span>Detail</span>
                                        </a>

                                        <a href="{{ route('admin.resep.edit', $resep) }}" class="resep-btn-outline" title="Edit">
                                            <i data-lucide="pencil"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form
                                            action="{{ route('admin.resep.destroy', $resep) }}"
                                            method="POST"
                                            class="resep-inline-form"
                                            onsubmit="return confirm('Yakin ingin menghapus resep {{ $resep->nama_resep }}?')"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="resep-btn-danger" title="Hapus">
                                                <i data-lucide="trash-2"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="resep-text-center resep-py-8 resep-text-muted">
                                    Belum ada data resep herbal. Klik tombol
                                    <strong>Tambah Resep</strong> untuk menambahkan data baru.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
