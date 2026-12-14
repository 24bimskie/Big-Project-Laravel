@extends('layouts.app')

@section('title', 'Kelola Profil Desa - Admin Desa Wisata Herbal')
@section('page-title', 'Kelola Profil Desa')
@section('page-subtitle', 'Tambah, perbarui, atau hapus informasi profil, lokasi, jarak tempuh, dan foto desa wisata')

@section('content')
    <div class="panel-card no-pad">
        <div class="panel-card-header">
            <div>
                <h2 class="panel-card-title">Daftar Profil Desa Wisata</h2>
                <p class="panel-card-sub">Data ini ditampilkan pada halaman beranda dan profil pengunjung</p>
            </div>
            <a href="{{ route('admin.profil.create') }}" class="btn-forest-solid">
                <i data-lucide="plus"></i>
                <span>Tambah Profil Desa</span>
            </a>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Desa &amp; Deskripsi</th>
                        <th>Lokasi &amp; Jarak Tempuh</th>
                        <th>Informasi Wisata</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($profils as $profil)
                        <tr>
                            <td>
                                <img src="{{ $profil->foto_url }}" alt="{{ $profil->nama_desa }}" class="table-thumb">
                            </td>
                            <td class="cell-wide">
                                <div class="font-bold text-forest">{{ $profil->nama_desa }}</div>
                                <p class="cell-clamp-2 mt-1">{{ $profil->deskripsi_desa }}</p>
                            </td>
                            <td>
                                <div class="font-medium">{{ $profil->alamat }}</div>
                                <div class="text-muted text-sm mt-1">
                                    <i data-lucide="navigation" class="inline-icon"></i>
                                    {{ $profil->jarak_tempuh }}
                                </div>
                            </td>
                            <td class="cell-mid">
                                <p class="cell-clamp-2">{{ $profil->informasi_wisata ?? '-' }}</p>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <div class="action-btn-group">
                                    <a href="{{ route('admin.profil.edit', $profil) }}" class="btn-outline-sm" title="Edit">
                                        <i data-lucide="pencil"></i>
                                        <span>Edit</span>
                                    </a>
                                    <form action="{{ route('admin.profil.destroy', $profil) }}" method="POST" class="inline-form" onsubmit="return confirm('Yakin ingin menghapus data profil desa ini?')">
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
                                Belum ada data profil desa. Klik tombol <strong>Tambah Profil Desa</strong> untuk menambahkan data baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
