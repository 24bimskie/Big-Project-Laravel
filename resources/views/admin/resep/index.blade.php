@extends('layouts.app')

@section('title', 'Kelola Resep Herbal - Admin Desa Wisata Herbal')
@section('page-title', 'Kelola Resep Herbal')
@section('page-subtitle', 'Kelola resep olahan tradisional, bahan, cara pembuatan, keamanan, dan foto')

@section('content')
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Resep Herbal</h2>
                <p class="panel-card-sub">Total {{ $reseps->count() }} resep olahan herbal tercatat di database</p>
            </div>
            <a href="{{ route('admin.resep.create') }}" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Resep</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Resep</th>
                        <th>Tanaman Herbal Utama</th>
                        <th>Manfaat / Keamanan</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reseps as $resep)
                        <tr>
                            <td>
                                <img src="{{ $resep->foto_url }}" alt="{{ $resep->nama_resep }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="font-bold text-forest">{{ $resep->nama_resep }}</div>
                                @if ($resep->deskripsi)
                                    <p class="cell-clamp-2 text-sm text-muted mt-1">{{ $resep->deskripsi }}</p>
                                @endif
                            </td>
                            <td>
                                @if ($resep->tanaman)
                                    <span class="badge-sage">{{ $resep->tanaman->nama_tanaman }}</span>
                                @else
                                    <span class="pill-neutral">Tanaman Terhapus / Umum</span>
                                @endif
                            </td>
                            <td class="cell-wide">
                                <p class="cell-clamp-2">{{ $resep->manfaat_keamanan }}</p>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.resep.show', $resep) }}" class="btn-outline-sm" title="Detail">
                                        <i data-lucide="eye"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('admin.resep.edit', $resep) }}" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.resep.destroy', $resep) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus resep {{ $resep->nama_resep }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-danger-sm" title="Hapus">
                                            <i data-lucide="trash-2"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-8 text-muted">
                                Belum ada data resep herbal. Klik tombol <strong>Tambah Resep</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
