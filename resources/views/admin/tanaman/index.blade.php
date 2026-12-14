@extends('layouts.app')

@section('title', 'Kelola Tanaman Herbal - Admin Desa Wisata Herbal')
@section('page-title', 'Kelola Tanaman Herbal')
@section('page-subtitle', 'Kelola katalog tanaman obat, nama ilmiah, kategori, manfaat, dan foto')

@section('content')
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Tanaman Herbal</h2>
                <p class="panel-card-sub">Total {{ $tanamans->count() }} tanaman obat tercatat di database</p>
            </div>
            <a href="{{ route('admin.tanaman.create') }}" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Tanaman</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama &amp; Nama Ilmiah</th>
                        <th>Kategori</th>
                        <th>Manfaat &amp; Penggunaan</th>
                        <th>Resep Terkait</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tanamans as $tanaman)
                        <tr>
                            <td>
                                <img src="{{ $tanaman->foto_url }}" alt="{{ $tanaman->nama_tanaman }}" class="table-thumb">
                            </td>
                            <td>
                                <div class="font-bold text-forest">{{ $tanaman->nama_tanaman }}</div>
                                <div class="italic text-muted text-sm">{{ $tanaman->nama_ilmiah }}</div>
                            </td>
                            <td>
                                <span class="badge-sage">{{ $tanaman->kategori }}</span>
                            </td>
                            <td class="cell-wide">
                                <p class="cell-clamp-2">{{ $tanaman->manfaat }}</p>
                            </td>
                            <td class="whitespace-nowrap">
                                <span class="pill-neutral">{{ $tanaman->reseps_count }} Resep</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.tanaman.show', $tanaman) }}" class="btn-outline-sm" title="Detail">
                                        <i data-lucide="eye"></i>
                                        <span>Detail</span>
                                    </a>
                                    <a href="{{ route('admin.tanaman.edit', $tanaman) }}" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.tanaman.destroy', $tanaman) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus tanaman {{ $tanaman->nama_tanaman }}? Resep terkait akan tetap aman.')">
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
                            <td colspan="6" class="text-center py-8 text-muted">
                                Belum ada data tanaman herbal. Klik tombol <strong>Tambah Tanaman</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
